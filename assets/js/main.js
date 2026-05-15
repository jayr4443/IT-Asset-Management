$(function () {
  // Types requiring full hardware specs
  window.requireBrandTypes = [1, 2, 4]; // Laptop, Desktop, AIO
  window.hideAssigned = [25, 27]; // types that hide Assigned To

  window.updateBrandVisibility = function () {
    const selectedDBType = parseInt($("#typeDropdown").val(), 10) || 0;
    const isRequireBrand = requireBrandTypes.includes(selectedDBType);
    const shouldHideAssigned = hideAssigned.includes(selectedDBType);

    const selectedCategoryId = $("#categoryDropdown").val();
    const selectedCategoryText = $("#categoryDropdown option:selected")
      .text()
      .trim();

    const isSoftwareCategory =
      selectedCategoryId == 2 || selectedCategoryText === "Software";

    // ===============================
    // HARD RESET — HIDE ALL FIELDS
    // ===============================
    $(
      "#brandTypeSection, #containerHostname, #processorContainer, #GPUContainer, " +
        "#RAMContainer, #OSVersionContainer, #OSLicenseKeyContainer, #SSDContainer, " +
        "#HDDContainer, #softwareAppContainer, #brandItem, #assignedToContainer, " +
        "#locationContainer, #vendorContainer",
    ).addClass("hidden");

    $(
      "#brandDropdown, #assetTypeDropdown, #hostname, #brand, #model, #processor, " +
        "#GPU, #RAM, #SSD, #HDD, #osVersion, #osLicensekey, #assignedTo, " +
        "#vendor",
    )
      .removeAttr("required")
      .val("");

    // ===============================
    // SOFTWARE CATEGORY
    // ===============================
    if (isSoftwareCategory) {
      $("#notesContainer").removeClass("hidden");
      // Assigned To hidden for software
      $("#assignedToContainer").addClass("hidden");
      $("#receiveDateContainer").addClass("hidden");
      $("#deploymentDateContainer").addClass("hidden");
      $("#assignedTo").val("");
      return; // no hardware required
    }

    // ===============================
    // HARDWARE REQUIRING BRAND / SPEC
    // ===============================
    if (isRequireBrand) {
      $("#brandTypeSection").removeClass("hidden");
      $("#brandDropdown, #assetTypeDropdown").attr("required", true);

      $("#containerHostname").removeClass("hidden");
      $("#hostname").attr("required", true);

      $(
        "#processorContainer, #GPUContainer, #RAMContainer, #SSDContainer, #HDDContainer",
      ).removeClass("hidden");
      $("#processor, #GPU, #RAM, #SSD, #HDD").attr("required", true);

      // ? FIX: softwareAppContainer behaves like HDD / SSD
      $(
        "#softwareAppContainer, #OSVersionContainer, #OSLicenseKeyContainer",
      ).removeClass("hidden");

      $(
        "#locationContainer, #statusContainer, #vendorContainer, " +
          "#deploymentDateContainer, #receiveDateContainer",
      ).removeClass("hidden");
      $("#status, #vendor, #deploymentDate, #receiveDate").attr(
        "required",
        true,
      );
    }

    // ===============================
    // DEFAULT HARDWARE (non-brand types)
    // ===============================
    else {
      $("#brandItem").removeClass("hidden");

      $(
        "#locationContainer, #statusContainer, #vendorContainer, " +
          "#deploymentDateContainer, #receiveDateContainer",
      ).removeClass("hidden");
      $("#status, #vendor, #deploymentDate, #receiveDate").attr(
        "required",
        true,
      );
    }

    // ===============================
    // ASSIGNED TO FINAL PASS
    // ===============================
    if (shouldHideAssigned) {
      $("#assignedToContainer").addClass("hidden");
      $("#assignedTo").val("").removeAttr("required");
    } else if (!isSoftwareCategory) {
      $("#assignedToContainer").removeClass("hidden");
      $("#assignedTo").attr("required", true);
    }
  };

  window.ajax.post(
    "get_notification.php",
    { action: "getUnreadExpiredNotifications" },
    function (response) {
      if (response.status_code === 200) {
        const alerts = response.data;

        if (!alerts || alerts.length === 0) return; // nothing to show

        // Build detailed list with styled individual buttons
        let html =
          '<div style="text-align:left; max-height:400px; overflow-y:auto;">';

        alerts.forEach((a) => {
          let icon = "?"; // all expired
          html += `
          <div id="notif-${a.notification_id}" style="border-bottom:1px solid #ddd; padding:10px 10px 15px 10px;">
            <div style="font-size:14px; font-weight:bold; color:#d32f2f;">${icon} ${a.notification_type}</div>
            <div style="margin:5px 0; font-size:13px;">${a.message}</div>
            <div style="font-size:12px; color:#555; margin-bottom:5px;">
              Status: <b>${a.alert_status}</b> | Days remaining: <b>${a.days_remaining}</b>
            </div>
            <button class="swal-ok-btn" data-id="${a.notification_id}" 
              style="
                background-color: #1976d2;
                color: white;
                border: none;
                border-radius: 5px;
                padding: 5px 12px;
                cursor: pointer;
                font-size: 13px;
                transition: background-color 0.2s;
              "
              onmouseover="this.style.backgroundColor='#115293'" 
              onmouseout="this.style.backgroundColor='#1976d2'">
              OK
            </button>
          </div>
        `;
        });

        html += "</div>";

        // Show SweetAlert
        Swal.fire({
          title: "?? Expired Licenses & Warranties",
          html: html,
          icon: "info",
          width: "600px",
          showConfirmButton: false, // hide main OK
          customClass: {
            popup: "swal-wide",
          },
        });

        // Add click handlers for each button
        document.querySelectorAll(".swal-ok-btn").forEach((btn) => {
          btn.addEventListener("click", function () {
            const notifId = this.dataset.id;

            window.ajax.post(
              "get_notification.php",
              { action: "markNotificationsRead", ids: [notifId] },
              function (res) {
                if (res.status_code === 200) {
                  console.log(`Notification ${notifId} marked as read`);
                  // Remove this notification from the SweetAlert popup
                  const elem = document.getElementById(`notif-${notifId}`);
                  if (elem) elem.remove();
                } else {
                  console.warn(
                    "Failed to mark notification as read:",
                    res.status_msg,
                  );
                }
              },
              function (xhr, status, error) {
                console.error("Error marking notification as read:", error);
              },
            );
          });
        });
      } else {
        console.warn("No expired notifications or error:", response.status_msg);
      }
    },
    function (xhr, status, error) {
      console.error("Failed to fetch expired notifications:", error);
    },
  );

  // Retrieve user data from localStorage
  let userData = JSON.parse(localStorage.getItem("userData") || "{}");
  let role = userData.role || "unknown";
  console.log("User role:", role);

  if (role === "viewer") {
    // 1?? Hide global Add New button
    $("#btnAddNew").hide();

    // 2?? Hide any edit buttons outside tables
    $(
      ".btn_edit, .btn-edit-other, .btn-row-edit, .deleteSoftwareBtn, .btn_delete",
    ).hide();

    // 3?? Function to hide edit/delete buttons inside tables
    const hideTableButtons = (parent = document) => {
      $(parent)
        .find(
          ".btnEdit, .btnDelete, .btn_edit, .btn-edit-other, .btn-row-edit, .deleteSoftwareBtn, .btn_delete",
        )
        .hide();
    };

    // 4?? Hide buttons on initial page load
    hideTableButtons();

    // 5?? Hide buttons in dynamically added rows using MutationObserver
    const tables = document.querySelectorAll("table");
    tables.forEach((table) => {
      const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
          mutation.addedNodes.forEach((node) => {
            if (node.nodeType === 1 && node.tagName === "TR") {
              hideTableButtons(node);
            }
          });
        });
      });
      observer.observe(table.querySelector("tbody"), { childList: true });
    });

    // 6?? Hide buttons after DataTable redraw
    $(document).on("draw.dt", "table", function () {
      hideTableButtons();
    });
  }
});
