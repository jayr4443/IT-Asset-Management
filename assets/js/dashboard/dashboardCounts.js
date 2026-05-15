$(function () {
  function dashboardRetrieve() {
    window.ajax.post(
      "dashboard/dashboardCount.php",
      { action: "getDashboardCounts" },
      function (response) {
        if (response.status_code !== 200) return;

        const data = response.data || {};

        // Main numbers
        $("#totalSoftware").text(data.total_software ?? 0);
        $("#activeLicenses").text(data.active_licenses ?? 0);
        $("#warrantyAlerts").text(data.warranty_alerts ?? 0);
        $("#totalVendors").text(data.total_vendors ?? 0);
        $("#registeredWarranties").text(data.registered_warranties ?? 0);
        $("#totalBorrowed").text(data.borrowed_devices ?? 0);

        // Borrowed Overdue text
        $("#borrowedOverdueText").text(
          data.overdue_devices > 0
            ? `${data.overdue_devices} overdue`
            : "All returned",
        );

        // Dynamic increase badges
        $("#softwareChange").text(
          data.software_this_month > 0
            ? `+${data.software_this_month} this month`
            : "No change",
        );
        $("#licensesChange").text(
          data.licenses_this_month > 0
            ? `+${data.licenses_this_month} this month`
            : "No change",
        );
        $("#warrantyChange").text(
          data.warranties_this_month > 0
            ? `+${data.warranties_this_month} this month`
            : "No change",
        );
        $("#warrantyAlertsChange").text(
          data.warranty_alerts > 0
            ? `${data.warranty_alerts} expiring soon`
            : "None expiring",
        );
        $("#vendorsChange").text("No change");
      },
    );
  }

  dashboardRetrieve();

let currentPage = 1;
  const perPage = 5;
  let allActivities = [];

  function recentActivityRetrieve() {
    window.ajax.post(
      "dashboard/dashboardCount.php",
      { action: "retrieveActivity" },
      function (response) {
        if (response.status_code === 200) {
          allActivities = response.data || [];
          currentPage = 1; // reset to first page
          renderActivityPage();
        }
      },
    );
  }

  function renderActivityPage() {
    const start = (currentPage - 1) * perPage;
    const end = start + perPage;
    const activities = allActivities.slice(start, end);

    if (!activities.length) {
      $("#recentActivity").html(
        '<p class="text-gray-500 text-center py-4">No activity for today.</p>',
      );
      return;
    }

    let html = "";

    activities.forEach((act) => {
      let color = "gray";
      if (act.activity_type === "added") color = "green";
      else if (act.activity_type === "updated") color = "blue";
      else if (act.activity_type === "deleted") color = "red";
      else if (act.activity_type === "warning") color = "yellow";

      html += `
      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
        
        <div class="w-10 h-10 sm:w-8 sm:h-8 bg-${color}-100 rounded-full flex items-center justify-center flex-shrink-0">
          <i class="bi bi-${act.icon || "info-circle"} text-${color}-600 text-base sm:text-sm"></i>
        </div>

        <div class="flex-1 min-w-0">
          <p class="text-sm">
            <span class="font-semibold text-red-800">Asset tag:</span>
            <span class="text-gray-600">${act.asset_tag}</span>
          </p>
          <p class="text-sm">
            <span class="font-semibold text-red-800">Item:</span>
            <span class="text-gray-600">${act.type_name}</span>
          </p>
          <p class="text-sm">
            <span class="font-semibold text-red-800">Logs:</span>
            <span class="text-gray-600">${act.activity_logs}</span>
          </p>
          <p class="text-xs text-blue-400 truncate">
            <span class="font-semibold">${act.changed_by}</span> - ${act.changed_at}
          </p>
        </div>

      </div>
    `;
    });

    // ? PAGINATION CONTROLS
    const totalPages = Math.ceil(allActivities.length / perPage);

    html += `
    <div class="flex justify-between items-center mt-4">
      <button id="prevBtn"
        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 disabled:opacity-50"
        ${currentPage === 1 ? "disabled" : ""}>
        Prev
      </button>

      <span class="text-sm text-gray-600">
        Page ${currentPage} of ${totalPages}
      </span>

      <button id="nextBtn"
        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 disabled:opacity-50"
        ${currentPage === totalPages ? "disabled" : ""}>
        Next
      </button>
    </div>
  `;

    $("#recentActivity").html(html);

    // ? BUTTON EVENTS
    $("#prevBtn").on("click", function () {
      if (currentPage > 1) {
        currentPage--;
        renderActivityPage();
      }
    });

    $("#nextBtn").on("click", function () {
      if (currentPage < totalPages) {
        currentPage++;
        renderActivityPage();
      }
    });
  }

  recentActivityRetrieve();

  function systemHealth() {
    window.ajax.post(
      "dashboard/dashboardCount.php",
      { action: "retrieveSystemHealth" },
      function (response) {
        const container = document.querySelector("#systemHealthMetrics");

        // 🚨 SAFETY CHECK
        if (!container) {
          console.warn("System Health container not found.");
          return;
        }

        if (
          response.status_code === 200 &&
          Array.isArray(response.data) &&
          response.data.length
        ) {
          container.innerHTML = "";

          response.data.forEach((metric) => {
            let barColor = "from-red-500 to-red-6000";
            if (metric.percentage < 50)
              barColor = "from-green-500 to-green-600";
            else if (metric.percentage < 80)
              barColor = "from-yellow-400 to-yellow-500";

            container.innerHTML += `
            <div class="mb-4">
              <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">${metric.name}</span>
                <span class="text-sm font-bold text-gray-900">${metric.percentage}%</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r ${barColor} h-2 rounded-full transition-all duration-1000" 
                     style="width: ${metric.percentage}%"></div>
              </div>
            </div>
          `;
          });
        } else {
          container.innerHTML = `<p class="text-gray-500 text-center py-2">No system health metrics available.</p>`;
        }
      },
      function (xhr, status, error) {
        console.error(
          "AJAX Error (System Health):",
          status,
          error,
          xhr.responseText,
        );
      },
    );
  }

  systemHealth();

  // ---------------- MODAL DATA TABLE ----------------
  let lastSoftwareData = null; // store last Software Installed rows
  function loadCardData(action, title, columns, extraParams = {}) {
    $("#dataModalTitle").text(title);

    if ($.fn.DataTable.isDataTable("#dataModalTable")) {
      $("#dataModalTable").DataTable().destroy();
    }

    let headerHtml = "<tr>";
    columns.forEach((col) => {
      headerHtml += `<th class="px-6 py-3 text-left text-sm font-medium text-gray-600 uppercase">${col}</th>`;
    });
    headerHtml += "</tr>";
    $("#dataModalHeader").html(headerHtml);

    window.ajax.post(
      "dashboard/dashboardCount.php",
      { action: action, ...extraParams },
      function (response) {
        if (response.status_code === 200) {
          const items = response.data;
          let bodyHtml = "";

          if (items.length > 0) {
            items.forEach((item) => {
              bodyHtml += "<tr>";
              columns.forEach((col) => {
                let key =
                  {
                    "Software Name": "software_name",
                    "Installed Count": "installed_count",
                    "Asset Tag": "asset_tag",
                    Hostname: "hostname",
                    "Assigned To": "assigned_to",
                    Location: "location",
                    "Device Type": "device_type",
                    "Software Installed": "software_installed",
                  }[col] ?? col.toLowerCase().replace(/\s/g, "_");
                bodyHtml += `<td class="px-4 py-2 text-sm text-gray-700">${
                  item[key] ?? "-"
                }</td>`;
              });
              bodyHtml += "</tr>";
            });
          } else {
            bodyHtml = `<tr><td colspan="${columns.length}" class="px-4 py-2 text-gray-500 text-center">No data found.</td></tr>`;
          }

          $("#dataModalBody").html(bodyHtml);

          // Save original Software Installed table if action === "retrieveSoftware"
          if (action === "retrieveSoftware") {
            lastSoftwareData = { title, columns, extraParams, items };
          }

          if (items.length > 0) {
            $("#dataModalTable").DataTable({
              paging: true,
              searching: true,
              ordering: true,
              lengthChange: true,
              pageLength: 10,
              info: true,
              autoWidth: false,
              destroy: true,
              language: {
                emptyTable: "No data found.",
                zeroRecords: "No matching records found",
              },
              createdRow: function (row, data, dataIndex) {
                if (action === "retrieveSoftware") {
                  $(row)
                    .css("cursor", "pointer")
                    .click(() => {
                      const softwareName = data[1];
                      loadCardData(
                        "retrieveSoftwareByAsset",
                        `Devices with ${softwareName}`,
                        [
                          "Asset Tag",
                          "Hostname",
                          "Assigned To",
                          "Location",
                          "Device Type",
                          "Software Installed",
                        ],
                        { software_name: softwareName },
                      );

                      addBackButton();
                    });
                }
              },
              stripeClasses: ["", ""], // remove default DataTables striping (we use CSS)
            });
          }

          $("#dataModal").removeClass("hidden").addClass("flex");
        }
      },
    );
  }

  function addBackButton() {
    // Check if button exists, if not, create it
    if (!document.getElementById("jsBackButton")) {
      const btn = document.createElement("button");
      btn.id = "jsBackButton";
      btn.innerText = "Back";
      btn.className = "px-3 py-1 text-sm text-white bg-gray-600 rounded ml-2";
      btn.addEventListener("click", () => {
        if (lastSoftwareData) {
          loadCardData(
            lastSoftwareData.extraParams.action || "retrieveSoftware",
            lastSoftwareData.title,
            lastSoftwareData.columns,
            lastSoftwareData.extraParams,
          );

          // remove button after going back
          btn.remove();
        }
      });

      // append to modal header
      const modalHeader = document.querySelector("#dataModalTitle").parentNode;
      modalHeader.insertBefore(btn, modalHeader.children[1]); // insert before close button
    }
  }

  // ---------------- BUTTON EVENTS ----------------
  // ---------------- BUTTON EVENTS ----------------
  $("#btn_software_click").click(() => {
    // Solid CPU icon
    $("#iconTitle").attr(
      "class",
      "bi-cpu-fill text-red-600 text-3xl animate-pulse",
    );
    loadCardData("retrieveSoftware", "Software Installed", [
      "",
      "Software Name",
      "Installed Count",
    ]);
  });

  $("#btn_licenses_click").click(() => {
    // Solid key icon
    $("#iconTitle").attr(
      "class",
      "bi-key-fill text-green-600 text-3xl animate-pulse",
    );
    loadCardData("retrieveLicenses", "Active Licenses", [
      "",
      "Software Name",
      "Software Version",
      "Expiration Date",
    ]);
  });

  $("#btn_warranty_alerts_click").click(() => {
    // Solid exclamation-triangle icon
    $("#iconTitle").attr(
      "class",
      "bi-exclamation-triangle-fill text-yellow-500 text-3xl animate-pulse",
    );
    loadCardData("retrieveWarrantyAlerts", "Warranty Alerts", [
      "",
      "Asset Tag",
      "Asset Name",
      "Warranty Date",
      "Status",
    ]);
  });

  $("#btn_vendors_click").click(() => {
    // Solid building icon
    $("#iconTitle").attr(
      "class",
      "bi-building-fill text-blue-500 text-3xl animate-pulse",
    );
    loadCardData("retrieveVendors", "Vendors", [
      "",
      "Vendor Name",
      "Vendor Location",
      "Contact Person",
      "Contact Number",
      "Contact Email",
      "Telephone",
    ]);
  });

  $("#btn_registered_warranties_click").click(() => {
    // Solid shield-check icon
    $("#iconTitle").attr(
      "class",
      "bi-shield-fill-check text-green-600 text-3xl animate-pulse",
    );
    loadCardData("retrieveRegisteredWarranties", "Registered Warranties", [
      "",
      "Asset Tag",
      "Assigned To",
      "Warranty Date",
      "Status",
    ]);
  });

  $("#btn_borrowed_click").click(() => {
    // Solid box-arrow-down icon
    $("#iconTitle").attr(
      "class",
      "bi-box-arrow-down text-orange-500 text-3xl animate-pulse",
    );
    loadCardData("retrieveBorrowedDevice", "Borrowed Items", [
      "",
      "Asset Tag",
      "Hostname",
      "Category",
      "Device Type",
      "Borrowed By",
      "Borrowed Date",
      "Expected Return",
      "Status",
    ]);
  });

  $("#closeDataModal").click(() => {
    $("#dataModal").removeClass("flex").addClass("hidden");
  });
});
