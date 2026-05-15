$(function () {
  window.formatDateTime = function (dateString) {
    if (!dateString) return "-";

    // Safari-safe datetime
    const date = new Date(dateString.replace(" ", "T"));

    if (isNaN(date.getTime())) return "-";

    return date.toLocaleString("en-US", {
      year: "numeric",
      month: "long",
      day: "numeric",
      hour: "numeric",
      minute: "2-digit",
      hour12: true,
    });
  };

  window.renderStatusBadge = function (status) {
    const map = {
      Reserved: "bg-blue-500",
      Deployed: "bg-green-500",
      Spare: "bg-yellow-400 text-dark",
      Borrowed: "bg-purple-500",
      Retired: "bg-red-500",
    };
    return `<span class="badge ${
      map[status] || "bg-secondary"
    }">${status}</span>`;
  };

  // window.renderConditionBadge = function (condition) {
  //   const map = {
  //     "Brand new": "bg-green-500",
  //     Operational: "bg-blue-500",
  //     Existing: "bg-yellow-400 text-dark",
  //     Unused: "bg-red-500",
  //   };
  //   return `<span class="badge ${
  //     map[condition] || "bg-secondary"
  //   }">${condition}</span>`;
  // };

  // window.conditionBtnClass = function (condition) {
  //   const map = {
  //     "Brand new": "btn-outline-success",
  //     Operational: "btn-outline-primary",
  //     Existing: "btn-outline-warning",
  //     Unused: "btn-outline-danger",
  //   };
  //   return map[condition] || "btn-outline-secondary";
  // };

  const userData = JSON.parse(localStorage.getItem("userData") || "{}");

  window.userChangedBy =
    userData.fullname && userData.fullname.trim() !== ""
      ? userData.fullname.trim()
      : "Unknown";

  // $("#assetsTable tbody").on(
  //   "change",
  //   ".col-category select, .col-assetType select",
  //   function () {
  //     const row = $(this).closest("tr");

  //     const categoryId = row.find(".col-category select").val();
  //     const typeId = row.find(".col-assetType select").val();

  //     if (!categoryId || !typeId) return;

  //     // Save new values in data-value
  //     row.find(".col-category").data("value", categoryId);
  //     row.find(".col-assetType").data("value", typeId);

  //     // AJAX call to generate new asset tag
  //     window.ajax.post(
  //       "maintenance/maintenance.php",
  //       {
  //         action: "getNextITDSeries",
  //         category_id: categoryId,
  //         type: typeId,
  //       },
  //       function (resp) {
  //         if (!resp || resp.status_code !== 200) return;

  //         // ? Update asset tag
  //         row
  //           .find(".col-asset-tag")
  //           .text(resp.data.asset_tag)
  //           .data("value", resp.data.asset_tag);
  //       },
  //       function () {
  //         NotificationManager.error("Failed to generate asset tag");
  //       },
  //     );
  //   },
  // );

  $("#assetsTable tbody").on(
    "change",
    ".col-category select, .col-assetType select",
    function () {
      const row = $(this).closest("tr");

      const categoryId = row.find(".col-category select").val();
      const typeId = row.find(".col-assetType select").val();

      if (!categoryId || !typeId) return;

      // Save new values in data-value
      row.find(".col-category").data("value", categoryId);
      row.find(".col-assetType").data("value", typeId);

      // AJAX call to generate new asset tag
      window.ajax.post(
        "maintenance/maintenance.php",
        {
          action: "getNextITDSeries",
          category_id: categoryId,
          type: typeId,
        },
        function (resp) {
          if (!resp || resp.status_code !== 200) return;

          const newAssetTag = resp.data.asset_tag;

          // ? Update asset tag visually in the table
          row.find(".col-asset-tag").data("value", newAssetTag);

          // --- Replace static text with input for inline editing ---
          row.find(".col-asset-tag").html(`
          <input type="text" class="asset-tag-input form-control form-control-sm" value="${newAssetTag}">
        `);

          // Optional: focus the input immediately
          row.find(".asset-tag-input").focus();
        },
        function () {
          NotificationManager.error("Failed to generate asset tag");
        },
      );
    },
  );

  // =========================
  // EDIT ROW
  // =========================
  $("#assetsTable tbody").on("click", ".btn_edit", function () {
    const row = $(this).closest("tr");
    if (row.hasClass("editing")) return;

    row.addClass("editing");

    // Ensure row has a unique ID for radios
    const rowId = row.data("id") || Date.now();
    // console.log("Assigning row ID:", rowId);

    // return false;
    row.data("id", rowId);

    // Save original values
    row.data("original", {
      asset_tag: row.find(".col-asset-tag").text().trim(),
      hostname: row.find(".col-hostname").text().trim(),
      assigned: row.find(".col-assigned").text().trim(),
      assigned_empid: row.find(".col-assigned").attr("data-value") || null,
      department: row.find(".col-department").text().trim(),
      category_name: row.find(".col-category").text().trim(),
      category_id: row.find(".col-category").data("value"),
      type_name: row.find(".col-assetType").text().trim(),
      type_id: row.find(".col-assetType").data("value"),
      location: row.find(".col-location").text().trim(),
      status: row.find(".col-status").data("value"),
      // condition: row.find(".col-condition").data("value"),
      vendor: row.find(".col-vendor").text().trim(),
      vendorId: row.find(".col-vendor").data("data-value") || null,
      vendor_name: row.find(".col-vendor").text().trim(),
      asset_tag: row.find(".col-asset-tag").text().trim(),
    });

    /* ========= ASSET TAG ========= */
    row.find(".col-asset-tag").html(`
  <input type="text"
    class="form-control form-control-sm asset-tag-input"
    value="${row.data("original").asset_tag}">
`);

    /* ========= HOSTNAME ========= */
    row.find(".col-hostname").html(`
  <input type="text"
    class="form-control form-control-sm hostname-input"
    value="${row.data("original").hostname}">
`);

    /* ========================
     ASSIGNED (EMPLOYEE MODAL)
     ======================== */
    row.find(".col-assigned").html(`
  <button type="button"
    class="btn btn-sm btn-outline-primary w-100 btn-open-employee text-truncate"
    data-id="${row.data("original").assigned_empid == null ? "" : row.data("original").assigned_empid}">
    ${row.data("original").assigned === null ? "" : row.data("original").assigned}
  </button>
`);

    // Populate Category cell as plain select
    row.find(".col-category").html(function () {
      const currentCategoryName = $(this).text().trim();
      const options = window.categoriesList
        ? window.categoriesList
            .map(
              (cat) =>
                `<option value="${cat.category_id}" ${
                  cat.category_name === currentCategoryName ? "selected" : ""
                }>${cat.category_name}</option>`,
            )
            .join("")
        : "";
      return `<select class="form-select form-select-sm asset-category-select">${options}</select>`;
    });

    // Populate Type dropdown based on Category
    function populateTypeDropdown(categoryId, selectedTypeName = "") {
      const filteredTypes = window.types
        ? window.types.filter(
            (t) => t.id_category.toString() === categoryId.toString(),
          )
        : [];

      const options = filteredTypes
        .map(
          (type) =>
            `<option value="${type.type_id}" ${
              type.type_name === selectedTypeName ? "selected" : ""
            }>${type.type_name}</option>`,
        )
        .join("");

      row
        .find(".col-assetType")
        .html(
          `<select class="form-select form-select-sm asset-type-select">${options}</select>`,
        );
    }

    // Initial population
    const initialCategoryId = row.find(".asset-category-select").val();
    const initialTypeName = row.find(".col-assetType").text().trim();
    populateTypeDropdown(initialCategoryId, initialTypeName);

    // Update Type dropdown when Category changes
    row.find(".asset-category-select").on("change", function () {
      const newCategoryId = $(this).val();
      populateTypeDropdown(newCategoryId);
      // Reset asset tag whenever Category changes
      row
        .find(".col-asset-tag")
        .text(row.data("original").asset_tag)
        .data("value", row.data("original").asset_tag);
    });

    /* =========
     LOCATION
     ========= */
    row.find(".col-location").html(`
    <select class="form-select form-select-sm">
      ${["Binondo", "Tambo", "Mayapa", "Cebu"]
        .map(
          (l) => `
          <option value="${l}" ${
            row.data("original").location === l ? "selected" : ""
          }>
            ${l}
          </option>
        `,
        )
        .join("")}
    </select>
  `);

    /* =======
     STATUS
     ======= */
    row.find(".col-status").html(`
    <select class="form-select form-select-sm">
      ${["Reserved", "Deployed", "Spare", "Borrowed", "Retired"]
        .map(
          (s) => `
          <option value="${s}" ${
            row.data("original").status === s ? "selected" : ""
          }>
            ${s}
          </option>
        `,
        )
        .join("")}
    </select>
  `);

    /* =========
     CONDITION
     ========= */
    //     row.find(".col-condition").html(`
    //   <div class="d-flex flex-wrap gap-1">
    //     ${["Brand new", "Operational", "Existing", "Unused"]
    //       .map((c, i) => {
    //         const inputId = `cond_${rowId}_${i}`;
    //         const btnClass = conditionBtnClass(c);

    //         return `
    //           <div class="flex-fill" style="min-width: 70px;">
    //             <input type="radio"
    //               id="${inputId}"
    //               name="condition_${rowId}"
    //               value="${c}"
    //               class="btn-check"
    //               ${row.data("original").condition === c ? "checked" : ""}>
    //             <label class="btn ${btnClass} btn-sm w-100 text-nowrap"
    //               for="${inputId}"
    //               style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
    //               ${c}
    //             </label>
    //           </div>
    //         `;
    //       })
    //       .join("")}
    //   </div>
    // `);

    /* ========================
   VENDOR (VENDOR MODAL)
======================== */
    row.find(".col-vendor").html(`
  <button type="button"
    class="btn btn-sm btn-outline-primary w-100 btn-open-vendor text-truncate"
    data-id="${row.data("original").vendorId || ""}">
    ${row.data("original").vendor || "-"}
  </button>
`);

    /* ========
     ACTIONS
     ======== */
    row.find(".edit-actions").html(`
    <div class="d-flex gap-1 justify-content-end">
      <button class="btn btn-sm btn-success btn_save">
        <i class="fa fa-check"></i>
      </button>
      <button class="btn btn-sm btn-danger btn_cancel">
        <i class="fa fa-times"></i>
      </button>
    </div>
  `);

    // Hide the view button when editing
    row.find(".btn_view").hide();
    row.find(".btn_delete").hide();
  });

  // $("#assetsTable tbody").on("click", ".btn_save", function () {
  //   let row = $(this).closest("tr");

  //   // --- Collect row data as before ---

  //   let assignedId = row.find(".col-assigned").data("value");
  //   let assignedEmpId = row.find(".col-assigned").data("empid");
  //   // console.log("Assigned ID:", assignedId, "Assigned EmpID:", assignedEmpId);
  //   // return false;
  //   let assignedName = row.find(".col-assigned").text().trim();

  //   let vendorId =
  //     row.find(".col-vendor button").data("id") ||
  //     row.data("original").vendorId;
  //   let vendorName =
  //     row.find(".col-vendor button").text().trim() ||
  //     row.data("original").vendorName; // fallback

  //   let categoryId =
  //     row.find(".col-category select").val() ||
  //     row.find(".col-category").data("value");
  //   let categoryName =
  //     row.find(".col-category select option:selected").text() ||
  //     row.find(".col-category").text();

  //   let typeId =
  //     row.find(".col-assetType select").val() ||
  //     row.find(".col-assetType").data("value");
  //   let typeName =
  //     row.find(".col-assetType select option:selected").text() ||
  //     row.find(".col-assetType").text();

  //   let location = row.find(".col-location select").val();
  //   let status = row.find(".col-status select").val();
  //   let condition = row.find(".col-condition input:checked").val();

  //   let isBorrowed = status === "Borrowed";

  //   // --- SweetAlert for notes & borrow dates ---
  //   Swal.fire({
  //     title: isBorrowed ? "Borrow Details" : "Required Reasons!",
  //     html: `
  //     <div class="borrow-form">
  //     <div class="form-group full">
  //       <label for="swal-notes">Kindly provide remarks:</label>
  //       <textarea id="swal-notes" class="swal2-textarea" placeholder="Remarks..." rows="3"></textarea>
  //     </div>
  //     ${
  //       isBorrowed
  //         ? `<div class="form-group">
  //             <label for="swal-date-borrow">Date Borrowed</label>
  //             <input type="date" id="swal-date-borrow" class="swal2-input">
  //           </div>
  //           <div class="form-group">
  //             <label for="swal-date-return">Date Return</label>
  //             <input type="date" id="swal-date-return" class="swal2-input">
  //           </div>`
  //         : ""
  //     }
  //     </div>`,
  //     showCancelButton: true,
  //     confirmButtonText: "Save",
  //     cancelButtonText: "Cancel",
  //     didOpen: () => {
  //       // Force uppercase on remarks
  //       const notesInput = document.getElementById("swal-notes");
  //       if (notesInput) {
  //         notesInput.addEventListener("input", function () {
  //           this.value = this.value.toUpperCase();
  //         });
  //       }
  //     },
  //     preConfirm: () => {
  //       let notes = $("#swal-notes").val().trim();
  //       let dateBorrow = $("#swal-date-borrow").val();
  //       let dateReturn = $("#swal-date-return").val();

  //       if (!notes) {
  //         NotificationManager.warning("Notes cannot be empty");
  //         return false;
  //       }

  //       if (isBorrowed && (!dateBorrow || !dateReturn)) {
  //         NotificationManager.warning(
  //           "Both Date Borrowed and Date Return are required",
  //         );
  //         return false;
  //       }

  //       if (isBorrowed && dateReturn < dateBorrow) {
  //         NotificationManager.error(
  //           "Return date cannot be earlier than borrow date",
  //         );
  //         return false;
  //       }

  //       return { notes, dateBorrow, dateReturn };
  //     },
  //   }).then((result) => {
  //     if (!result.isConfirmed) return;

  //     let { notes, dateBorrow, dateReturn } = result.value;

  //     // let assetTag =
  //     //   row.find(".col-asset-tag").data("value") ||
  //     //   row.data("original").asset_tag;
  //     // let hostname =
  //     //   row.find(".col-hostname").data("value") ||
  //     //   row.data("original").hostname;

  //     let assetTag =
  //       row.find(".asset-tag-input").val().trim() ||
  //       row.data("original").asset_tag;

  //     let hostname =
  //       row.find(".hostname-input").val().trim() ||
  //       row.data("original").hostname;

  //     // --- Update the row UI inline (no full table reload) ---
  //     row.removeClass("editing");

  //     row
  //       .find(".col-assigned")
  //       .data("value", assignedId)
  //       .data("empid", assignedEmpId) // ? ADD THIS
  //       .text(assignedName);
  //     row.find(".col-assetType").data("value", typeId).text(typeName);
  //     row.find(".col-category").data("value", categoryId).text(categoryName);
  //     row.find(".col-location").data("value", location).text(location);
  //     row.find(".col-vendor").data("value", vendorId).text(vendorName);
  //     row
  //       .find(".col-status")
  //       .data("value", status)
  //       .html(renderStatusBadge(status));
  //     row
  //       .find(".col-condition")
  //       .data("value", condition)
  //       .html(renderConditionBadge(condition));
  //     row.find(".col-notes").text(notes);
  //     row.find(".col-asset-tag").text(assetTag);
  //     row.find(".col-hostname").text(hostname);

  //     row.find(".edit-actions").html(`
  //     <button class="btn btn-sm btn-warning btn_edit">
  //       <i class="fa fa-edit"></i>
  //     </button>
  //   `);

  //     // --- AJAX SAVE ---
  //     window.ajax.post(
  //       "inventory/reAllocation.php",
  //       {
  //         action: "reAllocate",
  //         data: {
  //           id: row.data("id"),
  //           asset_tag: assetTag,
  //           hostname: hostname,
  //           category_id: categoryId,
  //           type_id: typeId,
  //           assignedEmpId,
  //           assignedName,
  //           assignedId,
  //           vendorId,
  //           location,
  //           status,
  //           condition,
  //           notes,
  //           date_borrow: isBorrowed ? dateBorrow : null,
  //           date_return: isBorrowed ? dateReturn : null,
  //           changed_by: window.userChangedBy,
  //         },
  //       },
  //       function (resp) {
  //         console.log("Re-allocation response:", resp);
  //         if (!resp || !resp.status_code) {
  //           NotificationManager.error("Unexpected server response");
  //           return;
  //         }

  //         if (resp.status === "info" || resp.status_code === 100) {
  //           NotificationManager.warning(
  //             resp.status_msg || "No changes detected",
  //           );
  //           return;
  //         }

  //         if (resp.status_code === 200) {
  //           NotificationManager.success(
  //             resp.status_msg || "Asset updated successfully",
  //           );
  //           // ? Removed full table reload
  //           // window.loadInventoryTable(); <-- don't call this
  //           row.find(".btn_view").show();
  //         }
  //       },
  //       function (xhr) {
  //         NotificationManager.error("Failed to update asset");
  //       },
  //     );
  //   });
  // });

  $("#assetsTable").on("change", ".col-status select", function () {
    let row = $(this).closest("tr");
    let status = $(this).val().toLowerCase();

    if (status === "spare" || status === "retired") {
      // Clear assigned fields
      row.find(".col-assigned").data("value", "").data("empid", "").text("-");

      row.find(".col-department").text("-");
    }
  });

  $("#assetsTable tbody").on("click", ".btn_save", function () {
    let row = $(this).closest("tr");

    // --- Collect row data as before ---

    let assignedId = row.find(".col-assigned").data("value");
    let assignedEmpId = row.find(".col-assigned").data("empid");
    let assignedName = row.find(".col-assigned").text().trim();

    let vendorId =
      row.find(".col-vendor button").data("id") ||
      row.data("original").vendorId;
    let vendorName =
      row.find(".col-vendor button").text().trim() ||
      row.data("original").vendorName; // fallback

    let categoryId =
      row.find(".col-category select").val() ||
      row.find(".col-category").data("value");
    let categoryName =
      row.find(".col-category select option:selected").text() ||
      row.find(".col-category").text();

    let typeId =
      row.find(".col-assetType select").val() ||
      row.find(".col-assetType").data("value");
    let typeName =
      row.find(".col-assetType select option:selected").text() ||
      row.find(".col-assetType").text();

    let location = row.find(".col-location select").val();
    let status = row.find(".col-status select").val();
    // let condition = row.find(".col-condition input:checked").val();

    let isBorrowed = status === "Borrowed";

    // let assetTag =
    //   row.find(".asset-tag-input").val().trim() ||
    //   row.data("original").asset_tag;

    // let hostname =
    //   row.find(".hostname-input").val().trim() || row.data("original").hostname;

    let assetTag =
      (row.find(".asset-tag-input").val() || "").trim() ||
      row.data("original")?.asset_tag ||
      "";

    let hostnameInput = row.find(".hostname-input");

    let hostname = hostnameInput.length
      ? hostnameInput.val().trim()
      : row.data("original")?.hostname || "";

    // prevent blank overwrite
    if (!hostname) {
      hostname = row.data("original")?.hostname || "";
    }

    // --- SweetAlert for borrow notes & dates ---
    if (isBorrowed) {
      Swal.fire({
        title: "Borrow Details",
        html: `
          <div class="borrow-form">
            <div class="form-group full">
              <label for="swal-notes">Kindly provide remarks:</label>
              <textarea id="swal-notes" class="swal2-textarea" placeholder="Remarks..." rows="3"></textarea>
            </div>
            <div class="form-group">
              <label for="swal-date-borrow">Date Borrowed</label>
              <input type="date" id="swal-date-borrow" class="swal2-input">
            </div>
            <div class="form-group">
              <label for="swal-date-return">Date Return</label>
              <input type="date" id="swal-date-return" class="swal2-input">
            </div>
          </div>
        `,
        showCancelButton: true,
        confirmButtonText: "Save",
        cancelButtonText: "Cancel",
        didOpen: () => {
          // Force uppercase on remarks
          const notesInput = document.getElementById("swal-notes");
          if (notesInput) {
            notesInput.addEventListener("input", function () {
              this.value = this.value.toUpperCase();
            });
          }
        },
        preConfirm: () => {
          let notes = $("#swal-notes").val().trim();
          let dateBorrow = $("#swal-date-borrow").val();
          let dateReturn = $("#swal-date-return").val();

          if (!notes) {
            NotificationManager.warning("Notes cannot be empty");
            return false;
          }

          if (!dateBorrow || !dateReturn) {
            NotificationManager.warning(
              "Both Date Borrowed and Date Return are required",
            );
            return false;
          }

          if (dateReturn < dateBorrow) {
            NotificationManager.error(
              "Return date cannot be earlier than borrow date",
            );
            return false;
          }

          return { notes, dateBorrow, dateReturn };
        },
      }).then((result) => {
        if (!result.isConfirmed) return;

        let { notes, dateBorrow, dateReturn } = result.value;

        saveAsset(notes, dateBorrow, dateReturn);
      });
    } else {
      // --- If NOT Borrowed, skip modal and save directly ---
      saveAsset(null, null, null);
    }

    // --- Save Function ---
    function saveAsset(notes, dateBorrow, dateReturn) {
      row.removeClass("editing");

      // Determine display values
      if (
        status.toLowerCase() === "spare" ||
        status.toLowerCase() === "retired"
      ) {
        assignedName = "";
        assignedEmpId = "";
      }

      let displayAssigned = assignedName && assignedEmpId ? assignedName : "-";
      let displayDepartment =
        assignedName && assignedEmpId
          ? row.find(".col-department").text()
          : "-";
      let dataValue = assignedEmpId || "";
      // Update Assigned and Department cells
      row
        .find(".col-assigned")
        .data("value", dataValue)
        .data("empid", dataValue)
        .text(displayAssigned);

      row.find(".col-department").text(displayDepartment);

      row.find(".col-assetType").data("value", typeId).text(typeName);
      row.find(".col-category").data("value", categoryId).text(categoryName);
      row.find(".col-location").data("value", location).text(location);
      row.find(".col-vendor").data("value", vendorId).text(vendorName);
      row
        .find(".col-status")
        .data("value", status)
        .html(renderStatusBadge(status));
      // row
      //   .find(".col-condition")
      //   .data("value", condition)
      //   .html(renderConditionBadge(condition));
      row.find(".col-notes").text(notes || "");
      row.find(".col-asset-tag").text(assetTag);
      row.find(".col-hostname").text(hostname);

      // Reset actions to edit button
      row.find(".edit-actions").html(`
    <button class="btn btn-sm btn-warning btn_edit">
      <i class="fa fa-edit"></i>
    </button>
  `);

      // --- AJAX SAVE ---
      window.ajax.post(
        "inventory/reAllocation.php",
        {
          action: "reAllocate",
          data: {
            id: row.data("id"),
            asset_tag: assetTag,
            hostname: hostname,
            category_id: categoryId,
            type_id: typeId,
            assignedEmpId,
            assignedName,
            assignedId,
            vendorId,
            location,
            status,
            notes,
            date_borrow: dateBorrow,
            date_return: dateReturn,
            changed_by: window.userChangedBy,
          },
        },
        function (resp) {
          console.log("Re-allocation response:", resp);
          if (!resp || !resp.status_code) {
            NotificationManager.error("Unexpected server response");
            return;
          }

          if (resp.status === "info" || resp.status_code === 100) {
            NotificationManager.warning(
              resp.status_msg || "No changes detected",
            );
            return;
          }

          if (resp.status_code === 200) {
            NotificationManager.success(
              resp.status_msg || "Asset updated successfully",
            );

            // // Optional: Hide view button if unassigned
            // if (!assignedEmpId && !assignedName) {
            //   row.find(".btn_view").show();
            //   row.find(".btn_delete").show();
            // } else {
            //   row.find(".btn_view").hide();
            //   row.find(".btn_delete").hide();
            // }
          }
          row.find(".btn_view").show();
          row.find(".btn_delete").show();
        },
        function () {
          NotificationManager.error("Failed to update asset");
        },
      );
    }
  });

  // =========================
  // CANCEL EDIT
  // =========================
  $("#assetsTable tbody").on("click", ".btn_cancel", function () {
    let row = $(this).closest("tr");
    let o = row.data("original");

    row.removeClass("editing");

    row.find(".col-asset-tag").text(o.asset_tag);
    row.find(".col-hostname").text(o.hostname);

    // Restore Assigned
    row
      .find(".col-assigned")
      .data("value", o.assigned_empid || "")
      .text(o.assigned);

    row.find(".col-department").text(o.department);

    // Restore Location as text (so editing will recreate the select later)
    row.find(".col-location").text(o.location);

    // Restore Status as badge
    row
      .find(".col-status")
      .data("value", o.status)
      .html(renderStatusBadge(o.status));

    // Restore Condition as badge
    // row
    //   .find(".col-condition")
    //   .data("value", o.condition)
    //   .html(renderConditionBadge(o.condition));

    // Restore Notes
    row.find(".col-notes").text(o.notes);

    // Restore Asset Type as plain text
    row.find(".col-assetType").text(o.type_name);
    row.find(".col-category").text(o.category_name);

    // Restore Vendor
    row
      .find(".col-vendor")
      .data("value", o.vendorId || "")
      .text(o.vendor || "");

    // Restore edit actions
    row.find(".edit-actions").html(`
    <button class="btn btn-sm btn-warning btn_edit">
      <i class="fa fa-edit"></i>
    </button>
  `);

    // Show the view button again
    row.find(".btn_view").show();
    row.find(".btn_delete").show();
  });

  // =========================
  // OPEN EMPLOYEE MODAL
  // =========================
  $("#assetsTable tbody").on("click", ".btn-open-employee", function () {
    activeAssignedRow = $(this).closest("tr");

    $("#employeeSelectModal").modal("show");

    window.ajax.post(
      "selectMapping.php",
      { action: "getAssets", tab: "Employee" },
      function (resp) {
        if (resp.status_code !== 200) {
          console.error(resp.status_msg);
          return;
        }

        // Destroy previous DataTable if exists
        if ($.fn.DataTable.isDataTable("#tblEmployeeAppSelect")) {
          $("#tblEmployeeAppSelect").DataTable().clear().destroy();
        }

        const $tbody = $("#tblEmployeeAppSelect tbody");
        $tbody.empty();

        resp.data.forEach((emp) => {
          $tbody.append(`
          <tr>
            <td>${emp.fullname}</td>
            <td>${emp.department}</td>
            <td>${emp.empid}</td>
            <td>
              <button type="button"
                class="btn btn-success btn-sm btnChooseEmployee"
                data-id="${emp.id}"
                data-name="${emp.fullname}"
                data-empid="${emp.empid}"
                data-department="${emp.department}">
                <i class="bi bi-check-circle"></i> Choose
              </button>
            </td>
          </tr>
        `);
        });

        // Initialize DataTable
        employeeTable = $("#tblEmployeeAppSelect").DataTable({
          pageLength: 5,
          lengthChange: false,
          searching: true,
          ordering: true,
          info: false,
          columnDefs: [
            { orderable: false, targets: 2 }, // Disable sort on Select column
            { className: "text-center", targets: [0, 1, 2] }, // Center all columns
          ],
        });
      },
    );
  });

  let activeAssignedRow = null;
  let activeVendorRow = null;

  $("#assetsTable tbody").on("click", ".btn-open-vendor", function () {
    activeVendorRow = $(this).closest("tr");

    // Clear previous DataTable
    if ($.fn.DataTable.isDataTable("#tblVendorSelect")) {
      $("#tblVendorSelect").DataTable().clear().destroy();
    }
    $("#tblVendorSelect tbody").empty();

    window.ajax.post(
      "selectMapping.php",
      { action: "getAssets", tab: "Vendor" },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);
        if (!res || res.status_code !== 200) return;

        res.data.forEach((v) => {
          $("#tblVendorSelect tbody").append(`
          <tr data-vendor-id="${v.vendor_id}" data-name="${v.vendor_name}" data-location="${v.vendor_location}">
            <td class="text-center">${v.vendor_name}</td>
            <td class="text-center">${v.vendor_location}</td>
            <td class="text-center">
              <button class="btn btn-sm btn-primary btn-select-vendor">Select</button>
            </td>
          </tr>
        `);
        });

        $("#tblVendorSelect").DataTable({
          pageLength: 5,
          lengthChange: false,
          searching: true,
          ordering: true,
          info: false,
          destroy: true,
          columnDefs: [
            { orderable: false, targets: 2 },
            { className: "text-center", targets: [0, 1, 2] },
          ],
        });

        $("#vendorSelectModal").modal("show");
      },
    );
  });

  // =========================
  // CHOOSE EMPLOYEE
  // =========================
  $(document).on("click", ".btnChooseEmployee", function () {
    if (!activeAssignedRow) return;

    const id = $(this).data("id");
    const empName = $(this).data("name");
    const empid = $(this).data("empid");
    const empDepartment = $(this).data("department") || "";

    // Update Assigned Column
    activeAssignedRow
      .find(".col-assigned")
      .data("value", id)
      .data("empid", empid) // ? STORE EMPID HERE
      .html(`<span class="fw-semibold text-primary">${empName}</span>`);

    // ? Update Department Column
    activeAssignedRow
      .find(".col-department")
      .data("value", empDepartment)
      .html(`<span class="text-muted">${empDepartment}</span>`);

    $("#employeeSelectModal").modal("hide");
    activeAssignedRow = null;
  });

  // =========================
  // OPEN VENDOR MODAL
  // =========================
  $("#assetsTable tbody").on("click", ".btn-open-vendor", function () {
    activeVendorRow = $(this).closest("tr");

    // Clear previous DataTable if exists
    if ($.fn.DataTable.isDataTable("#tblVendorSelect")) {
      $("#tblVendorSelect").DataTable().clear().destroy();
    }
    $("#tblVendorSelect tbody").empty();

    window.ajax.post(
      "selectMapping.php",
      { action: "getAssets", tab: "Vendor" },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);
        if (!res || res.status_code !== 200) {
          console.error("Failed to fetch vendor data");
          return;
        }

        res.data.forEach((v) => {
          $("#tblVendorSelect tbody").append(`
          <tr data-vendor-id="${v.vendor_id}" data-name="${v.vendor_name}" data-location="${v.vendor_location}">
            <td class="text-center">${v.vendor_name}</td>
            <td class="text-center">${v.vendor_location}</td>
            <td class="text-center">
              <button class="btn btn-sm btn-primary btn-select-vendor">Select</button>
            </td>
          </tr>
        `);
        });

        $("#tblVendorSelect").DataTable({
          pageLength: 5,
          lengthChange: false,
          searching: true,
          ordering: true,
          info: false,
          destroy: true, // ensures multiple clicks work
          columnDefs: [
            { orderable: false, targets: 2 },
            { className: "text-center", targets: [0, 1, 2] },
          ],
        });

        $("#vendorSelectModal").modal("show");
      },
    );
  });

  // =========================
  // SELECT VENDOR
  // =========================
  $("#tblVendorSelect tbody").on("click", ".btn-select-vendor", function () {
    if (!activeVendorRow) return;

    const tr = $(this).closest("tr");
    const vendorID = tr.data("vendor-id");
    const vendorName = tr.data("name");

    // Update button
    activeVendorRow
      .find(".col-vendor button")
      .data("id", vendorID) // store ID
      .text(vendorName); // update display

    $("#vendorSelectModal").modal("hide");
    activeVendorRow = null;
  });

  // =========================
  // View Asset Modal
  // =========================
  // $("#assetsTable tbody").on("click", ".btn_view", function () {
  //   const $row = $(this).closest("tr");
  //   const selectedID = $row.find("td:eq(0)").text().trim();
  //   const noSpecs = $(this).data("no-specs");

  //   window.currentNoSpecs = String(noSpecs) === "1";
  //   window.assetID = selectedID;

  //   // loadAttachment(selectedID);

  //   // Clear previous data
  //   $(
  //     "#modalAssetDetailsOthers, #modalAssetDetails, #modalSoftwareDetails, #modalHistoryDetails",
  //     "modalAuditDetails",
  //   ).empty();

  //   // Reset all tabs first
  //   $("#assetTabs button").removeClass("disabled").prop("disabled", false);

  //   // ?? Load Others immediately
  //   loadOthersDetails(selectedID);
  //   loadAuditTrail(selectedID);
  //   if (noSpecs == 1) {
  //     // ?? Disable all tabs EXCEPT Others and Trail
  //     $("#assetTabs button").each(function () {
  //       const target = $(this).data("bs-target");

  //       if (target !== "#others" && target !== "#trail") {
  //         $(this)
  //           .addClass("disabled bg-info text-white") // Red background + white text
  //           .prop("disabled", true);
  //       } else {
  //         $(this)
  //           .removeClass("disabled bg-info text-white")
  //           .prop("disabled", false);
  //       }
  //     });

  //     // ?? Force Others tab to show
  //     $('#assetTabs button[data-bs-target="#others"]').tab("show");
  //   } else {
  //     // ? Normal behavior (has specs)
  //     loadSpecs(selectedID);
  //     loadSoftware(selectedID);
  //     loadAdditionalSpecs(selectedID);
  //     retrieveSpecsAdditional(selectedID);

  //     // ?? Enable all tabs and remove warning styles
  //     $("#assetTabs button")
  //       .removeClass("disabled bg-danger text-white")
  //       .prop("disabled", false);

  //     // Default tab
  //     $('#assetTabs button[data-bs-target="#others"]').tab("show");
  //   }

  //   // Show modal
  //   new bootstrap.Modal(document.getElementById("viewAssetModal")).show();
  // });
  // CHANGES KO
  $("#assetsTable tbody").on("click", ".btn_view", function () {
    const $row = $(this).closest("tr");
    const selectedID = $row.find("td:eq(0)").text().trim();

    // ?? store globally for use in other functions
    window.assetID = selectedID;

    // --- Clear previous modal data ---
    $(
      "#modalAssetDetailsOthers, #modalAssetDetails, #modalSoftwareDetails, #modalHistoryDetails, #modalAuditDetails",
    ).empty();

    // --- Reset all tabs ---
    $("#assetTabs button")
      .removeClass("disabled bg-info bg-danger text-white")
      .prop("disabled", false);

    // --- Load all details ---
    loadOthersDetails(selectedID);
    loadAuditTrail(selectedID);
    loadSpecs(selectedID);
    loadSoftware(selectedID);
    loadAdditionalSpecs(selectedID);
    retrieveSpecsAdditional(selectedID);

    // Show "Others" tab by default
    $('#assetTabs button[data-bs-target="#others"]').tab("show");

    // --- Show the modal ---
    new bootstrap.Modal(document.getElementById("viewAssetModal")).show();
  });

  function computeStorage(ssd, hdd) {
    if (!ssd || ssd === "-") ssd = null;
    if (!hdd || hdd === "-") hdd = null;

    if (!ssd && !hdd) return "-";
    if (!ssd) return hdd;
    if (!hdd) return ssd;
    return `${ssd} + ${hdd}`;
  }

  // // =========================
  // // Load Asset Specs
  // // =========================
  // function loadSpecs(details_id) {
  //   const $table = $("#modalAssetDetails");

  //   // Clear old data first (VERY IMPORTANT)
  //   $table.html(`
  //   <tr>
  //     <td colspan="10" class="text-center">Loading...</td>
  //   </tr>
  // `);

  //   window.ajax.post(
  //     "inventory/getInventoryCounts.php",
  //     { action: "getSpecsDevice", details_id },
  //     function (response) {
  //       if (response.status_code === 200 && response.data.length > 0) {
  //         let rows = "";

  //         response.data.forEach((item) => {
  //           rows += `
  //           <tr data-asset-id="${item.details_id}">
  //             <td>${details_id}</td>
  //             <td>${item.os_version || "-"}</td>
  //             <td>${item.os_license || "-"}</td>
  //             <td>${item.processor_model || "-"}</td>
  // data-gpu-id="${item.gpu_id}"
  // data-ram-id="${item.ram_id}"
  // data-ssd-id="${item.ssd_id}"
  // data-hdd-id="${item.hdd_id}"
  //             <td>${item.storage || "-"}</td>
  //             <td>
  //               <button class="btn btn-sm btn-warning btn-row-edit"
  //               data-device-id="${item.device_id}">
  //                 <i class="bi bi-pencil-fill"></i>
  //                 Edit
  //               </button>
  //             </td>
  //           </tr>
  //         `;
  //         });

  //         $table.html(rows);
  //       } else {
  //         $table.html(`
  //         <tr>
  //           <td colspan="10" class="text-center">No asset specs found</td>
  //         </tr>
  //       `);
  //       }
  //     },
  //     function () {
  //       $table.html(`
  //       <tr>
  //         <td colspan="10" class="text-danger text-center">
  //           Failed to load asset specs
  //         </td>
  //       </tr>
  //     `);
  //     },
  //   );
  // }

  // =========================
  // Load Additional Specs
  // =========================
  function loadAdditionalSpecs(details_id) {
    // console.log("Loading additional specs for ID:", details_id);

    const $table = $("#modalAdditionalSpecsDetails");

    // Clear old data
    $table.html(`
    <tr>
      <td colspan="6" class="text-center">Loading...</td>
    </tr>
  `);

    window.ajax.post(
      "inventory/getInventoryCounts.php",
      {
        action: "getAdditionalSpecs",
        details_id: details_id,
      },
      function (response) {
        // console.log("Additional Specs Response:", response);

        if (response.status_code === 200 && response.data.length > 0) {
          let rows = "";
          response.data.forEach((additional) => {
            rows += `
    <tr data-id="${additional.id}">
      <td>${additional.hostname || "-"}</td>
      <td>${additional.ram_size || "-"}</td>
      <td>${additional.ssd_capacity || "-"}</td>
      <td>${additional.hdd_capacity || "-"}</td>
      <td>
        <button class="btn btn-sm btn-primary btn-row-edit-additional"
                data-id="${additional.id}">
          <i class="bi bi-pencil-fill"></i> Edit
        </button>
      </td>
    </tr>
  `;
          });

          $table.html(rows);
        } else {
          $table.html(`
          <tr>
            <td colspan="6" class="text-center">No asset specs found</td>
          </tr>
        `);
        }
      },
      function () {
        $table.html(`
        <tr>
          <td colspan="6" class="text-danger text-center">
            Failed to load asset specs
          </td>
        </tr>
      `);
      },
    );
  }

  // Load Installed Software
  // AKIN TO
  function loadSoftware(details_id) {
    window.ajax.post(
      "inventory/getInventoryCounts.php",
      { action: "getSoftwareInstalled", details_id },
      function (response) {
        const $tbody = $("#modalSoftwareDetails");
        $tbody.empty();

        if (response.status_code === 200 && response.data.length > 0) {
          response.data.forEach((item) => {
            $tbody.append(`
            <tr data-installed-id="${item.installed_id}">
              <td>${item.installed_id}</td>
              <td>${item.software_name || "-"}</td>
              <td>${item.software_email || "-"}</td>
              <td>${item.software_subscription || "-"}</td>
              <td>${item.software_contract || "-"}</td>
              <td>${window.formatDateTime(item.expiration_date) || "-"}</td>
              <td>${item.software_reseller || "-"}</td>
              <td>${window.formatDateTime(item.dtc) || "-"}</td>
              <td>
                <button class="btn btn-danger btn-sm deleteSoftwareBtn" data-installed-id="${
                  item.installed_id
                }">
                  <i class="fa fa-trash"></i> Delete
                </button>
              </td>
            </tr>
          `);
          });
        } else {
          $tbody.html(`
          <tr>
            <td colspan="6" class="text-center">No installed software found</td>
          </tr>
        `);
        }
      },
    );
  }

  // Delete Installed Software
  function deleteInstalledSoftware(installedId, $row) {
    window.ajax.post(
      "inventory/deleteSoftware.php",
      { action: "deleteInstalledSoftware", installed_id: installedId },
      function (response) {
        if (response.status_code === 200) {
          NotificationManager.success("Software deleted successfully!");
          $row.remove();
        } else {
          NotificationManager.error(response.status_msg);
        }
      },
    );
  }

  // // Handle Delete Button Click
  // $(document).on("click", ".deleteSoftwareBtn", function () {
  //   const $row = $(this).closest("tr");
  //   const installedId = $row.data("installed-id");

  //   if (!installedId) {
  //     NotificationManager.error("Cannot delete: missing installed ID");
  //     return;
  //   }

  //   Swal.fire({
  //     title: "Are you sure?",
  //     text: "This will permanently delete the software.",
  //     icon: "warning",
  //     showCancelButton: true,
  //     confirmButtonColor: "#d33",
  //     confirmButtonText: "Yes, delete it!",
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       deleteInstalledSoftware(installedId, $row);
  //     }
  //   });
  // });
  // Handle Delete Button Click
  $(document).on("click", ".deleteSoftwareBtn", async function () {
    const $row = $(this).closest("tr");
    const installedId = $row.data("installed-id");

    if (!installedId) {
      NotificationManager.error("Cannot delete: missing installed ID");
      return;
    }

    const confirmed = await NotificationManager.confirm(
      "This will permanently delete the software.",
      {
        type: "warning",
        confirmLabel: "Yes, delete it!",
        cancelLabel: "Cancel",
      },
    );

    if (!confirmed) return;

    deleteInstalledSoftware(installedId, $row);
  });

  let softwareTable;

  $("#addSoftwareBtn").click(function () {
    $("#softwareSelectModal").modal("show");

    window.ajax.post(
      "selectMapping.php",
      { action: "getAssets", tab: "SoftwareApp" },
      function (resp) {
        const $tbody = $("#tblSoftwareAppSelect tbody");
        $tbody.empty();

        if (resp.status_code !== 200) {
          console.error(resp.status_msg);
          return;
        }

        resp.data.forEach((row) => {
          $tbody.append(`
          <tr data-id="${row.softwareapp_id}">
            <td>${row.software_name}</td>
            <td>${row.software_email}</td>
            <td>${row.software_subscription}</td>
            <td>${row.software_contract}</td>
            <td>${row.expiration_date}</td>
            <td>${row.software_reseller}</td>
            <td>
              <button type="button" class="btn btn-primary btn-sm btnChooseSoftware w-100">
                <i class="bi bi-check-circle"></i> Choose
              </button>
            </td>
          </tr>
        `);
        });

        // ? Reinitialize DataTable safely
        if ($.fn.DataTable.isDataTable("#tblSoftwareAppSelect")) {
          $("#tblSoftwareAppSelect").DataTable().destroy();
        }

        softwareTable = $("#tblSoftwareAppSelect").DataTable({
          responsive: true,
          autoWidth: false,
          pageLength: 5,
          lengthChange: false,
          ordering: true,
        });
      },
    );
  });

  function retrieveSpecsAdditional(details_id) {
    // console.log("Retrieving additional specs for ID:", details_id);
    window.ajax.post(
      "inventory/updateAssetSpecs.php",
      { action: "retrieveAdditionalSpecs", details_id },
      function (response) {
        const $tbody = $("#additionalSpecsTable");
        $tbody.empty(); // Clear existing rows

        if (response.status_code === 200 && response.data.length > 0) {
          response.data.forEach((row) => {
            $tbody.append(`
            <tr data-id="${row.id}">
              <td>${row.ram_size || "-"}</td>
              <td>${row.ssd_capacity || "-"}</td>
              <td>${row.hdd_capacity || "-"}</td>
              <td>${row.remarks || "-"}</td>
              <td>${row.handle_by || "-"}</td>
              <td>${window.formatDateTime(row.created_at) || "-"}</td>
              <td>
                <button type="button" class="btn btn-warning btn-sm btnEditAdditional" data-id="${
                  row.id
                }">
                  <i class="bi bi-pencil"></i>
                  Edit
                </button>
                <button type="button" class="btn btn-danger btn-sm btnDeleteAdditional" data-id="${
                  row.id
                }">
                  <i class="bi bi-trash"></i>
                  Delete
                </button>
              </td>
            </tr>
          `);
          });
        } else {
          $tbody.html(`
          <tr>
            <td colspan="7" class="text-center">No additional specs found</td>
          </tr>
        `);
        }
      },
    );
  }

  // =======================
  // Helper: create options with pre-selected label
  // =======================
  function createOptions(list, valueKey, labelKey, selectedLabel) {
    let options = `<option value="">No Select</option>`;
    list?.forEach((item) => {
      const selected = item[labelKey] === selectedLabel ? "selected" : "";
      options += `<option value="${item[valueKey]}" ${selected}>${item[labelKey]}</option>`;
    });
    return options;
  }

  // =======================
  // Add Additional Specs Row
  // =======================
  $("#addAdditionalSpecsBtn").click(function () {
    const $tbody = $("#additionalSpecsTable");

    window.ajax.post(
      "inventory/updateAssetSpecs.php",
      { action: "getSpecsAdditional" },
      function (resp) {
        if (!resp || resp.status_code !== 200 || !resp.data) {
          console.error(resp?.status_msg || "Failed to load specs");
          NotificationManager.error("Failed to load specs");
          return;
        }

        const data = resp.data;
        const handle_by = window.userChangedBy;
        const created_at = new Date().toLocaleString("en-US", {
          year: "numeric",
          month: "long",
          day: "numeric",
          hour: "2-digit",
          minute: "2-digit",
          second: "2-digit",
        });

        const row = `
        <tr data-details-id="${window.assetID}">
          <td>
            <select class="form-select form-select-sm ram">
              ${createOptions(data.ram, "ram_id", "ram_size", "")}
            </select>
          </td>
          <td>
            <select class="form-select form-select-sm ssd">
              ${createOptions(data.ssd, "ssd_id", "ssd_capacity", "")}
            </select>
          </td>
          <td>
            <select class="form-select form-select-sm hdd">
              ${createOptions(data.hdd, "hdd_id", "hdd_capacity", "")}
            </select>
          </td>
          <td>
            <textarea class="form-control form-control-sm remarks" placeholder="Remarks"></textarea>
          </td>
          <td>
            <input type="text" class="form-control form-control-sm handle_by" value="${handle_by}" readonly>
          </td>
          <td>
            <input type="text" class="form-control form-control-sm created_at" value="${created_at}" readonly>
          </td>
          <td class="text-center">
            <button type="button" class="btn btn-sm btn-success saveAdditionalRow">
              <i class="fa fa-save"></i>
            </button>
            <button type="button" class="btn btn-sm btn-danger removeAdditionalRow">
              <i class="fa fa-trash"></i>
            </button>
          </td>
        </tr>
      `;

        $tbody.append(row);
      },
    );
  });

  // =======================
  // Remove row
  // =======================
  $(document).on("click", ".removeAdditionalRow", function () {
    $(this).closest("tr").remove();
    NotificationManager.info("Row removed.");
  });

  // =======================
  // Save additional specs (new row)
  // =======================
  $(document).on("click", ".saveAdditionalRow", function () {
    const $row = $(this).closest("tr");

    const ram_id = $row.find(".ram").val();
    const ssd_id = $row.find(".ssd").val();
    const hdd_id = $row.find(".hdd").val();
    const remarks = $row.find(".remarks").val().trim();
    const handle_by = $row.find(".handle_by").val();

    if (!remarks) {
      NotificationManager.error("Please specify remarks. Thank you!");
      return;
    }

    const payload = [
      {
        details_id: $row.data("details-id"),
        ram_id,
        ssd_id,
        hdd_id,
        remarks,
        handle_by,
      },
    ];

    window.ajax.post(
      "inventory/updateAssetSpecs.php",
      { action: "insertAdditionalSpecs", data: JSON.stringify(payload) },
      function (resp) {
        if (resp.status_code === 200) {
          NotificationManager.success("Row saved successfully!");
          retrieveSpecsAdditional($row.data("details-id"));
        } else {
          NotificationManager.error(resp.status_msg || "Save failed.");
        }
      },
      function (xhr, status, error) {
        console.error("Save failed:", status, error);
        NotificationManager.error("Save failed.");
      },
    );
  });

  // =======================
  // Edit / Save existing row
  // =======================
  $(document).on("click", ".btnEditAdditional", function () {
    const $btn = $(this);
    const $row = $btn.closest("tr");
    const isEditing = $row.data("isEditing") || false;

    if (!isEditing) {
      // ---------- EDIT MODE ----------
      $row.data("isEditing", true);
      $btn.html('<i class="bi bi-check-lg"></i> Save');

      window.ajax.post(
        "inventory/updateAssetSpecs.php",
        { action: "getSpecsAdditional" },
        function (resp) {
          if (!resp || resp.status_code !== 200 || !resp.data) {
            console.error(resp?.status_msg || "Failed to load specs");
            NotificationManager.error("Failed to load specs for edit");
            return;
          }

          const data = resp.data;
          const handle_by = window.userChangedBy;

          $row.find("td").each(function (index) {
            const $cell = $(this);
            const val = $cell.text().trim();

            switch (index) {
              case 0: // RAM
                if (data.ram?.length > 0) {
                  $cell.html(
                    `<select class="form-select form-select-sm ram">
                    ${createOptions(data.ram, "ram_id", "ram_size", val)}
                  </select>`,
                  );
                }
                break;
              case 1: // SSD
                if (data.ssd?.length > 0) {
                  $cell.html(
                    `<select class="form-select form-select-sm ssd">
                    ${createOptions(data.ssd, "ssd_id", "ssd_capacity", val)}
                  </select>`,
                  );
                }
                break;
              case 2: // HDD
                if (data.hdd?.length > 0) {
                  $cell.html(
                    `<select class="form-select form-select-sm hdd">
                    ${createOptions(data.hdd, "hdd_id", "hdd_capacity", val)}
                  </select>`,
                  );
                }
                break;
              case 3: // Remarks
                $cell.html(
                  `<textarea class="form-control form-control-sm remarks">${
                    val !== "-" ? val : ""
                  }</textarea>`,
                );
                break;
              case 4: // Handle by
                $cell.html(
                  `<input type="text" class="form-control form-control-sm handle_by" value="${handle_by}" readonly>`,
                );
                break;
              case 5: // Created At
                $cell.html(
                  `<input type="text" class="form-control form-control-sm created_at" value="${val}" readonly>`,
                );
                break;
            }
          });

          // ---------- STORE ORIGINAL DATA ----------
          $row.data("originalData", {
            ram_id:
              data.ram?.find(
                (r) => r.ram_size === $row.find("td:eq(0)").text().trim(),
              )?.ram_id || null,
            ssd_id:
              data.ssd?.find(
                (s) => s.ssd_capacity === $row.find("td:eq(1)").text().trim(),
              )?.ssd_id || null,
            hdd_id:
              data.hdd?.find(
                (h) => h.hdd_capacity === $row.find("td:eq(2)").text().trim(),
              )?.hdd_id || null,
            remarks:
              $row.find("td:eq(3)").text().trim() !== "-"
                ? $row.find("td:eq(3)").text().trim()
                : "",
          });
        },
      );
    } else {
      // ---------- SAVE MODE ----------
      const updatedData = {
        id: $btn.data("id"), // row ID
        ram_id: $row.find("td:eq(0) select").val() || null,
        ssd_id: $row.find("td:eq(1) select").val() || null,
        hdd_id: $row.find("td:eq(2) select").val() || null,
        remarks: $row.find("td:eq(3) textarea").val().trim(),
        handle_by: window.userChangedBy,
        changed_by: window.userChangedBy,
      };

      // ---------- CHECK IF NOTHING CHANGED ----------
      const original = $row.data("originalData");
      if (
        original &&
        original.ram_id == updatedData.ram_id &&
        original.ssd_id == updatedData.ssd_id &&
        original.hdd_id == updatedData.hdd_id &&
        original.remarks === updatedData.remarks
      ) {
        NotificationManager.info("Nothing changed."); // <<< THIS IS IT
        $row.data("isEditing", false);
        $btn.html('<i class="bi bi-pencil"></i>');
        return; // <<< STOP HERE, NO AJAX SENT
      }

      // ---------- CONTINUE SAVE ----------
      $row.data("isEditing", false);
      $btn.html('<i class="bi bi-pencil"></i>');

      // Update table visually
      $row
        .find("td:eq(0)")
        .text($row.find("td:eq(0) select option:selected").text() || "-");
      $row
        .find("td:eq(1)")
        .text($row.find("td:eq(1) select option:selected").text() || "-");
      $row
        .find("td:eq(2)")
        .text($row.find("td:eq(2) select option:selected").text() || "-");
      $row.find("td:eq(3)").text(updatedData.remarks || "-");
      $row.find("td:eq(4)").text(updatedData.handle_by || "-");
      $row.find("td:eq(5)").text($row.find("td:eq(5) input").val() || "-");

      // AJAX POST
      window.ajax.post(
        "inventory/updateAssetSpecs.php",
        { action: "updateAdditionalSpecs", ...updatedData },
        (response) => {
          if (response.status_code === 200) {
            NotificationManager.success(
              "Additional specs updated successfully",
            );
          } else if (response.status_code === 100) {
            NotificationManager.info("Nothing changed, no update was made.");
          } else {
            NotificationManager.error(response.status_msg || "Update failed");
          }
        },
        (xhr) =>
          console.error("Error updating additional specs:", xhr.responseText),
      );
    }
  });

  // =======================
  // Delete additional specs (from DB and table) using SweetAlert
  // =======================
  $(document).on("click", ".btnDeleteAdditional", function () {
    const $row = $(this).closest("tr");
    const id = $(this).data("id"); // use 'id', not 'details-id'

    if (!id) {
      $row.remove();
      NotificationManager.info("Row removed.");
      return;
    }

    Swal.fire({
      title: "Are you sure?",
      text: "This will permanently delete the additional spec!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Yes, delete it!",
      cancelButtonText: "Cancel",
    }).then((result) => {
      if (result.isConfirmed) {
        window.ajax.post(
          "inventory/updateAssetSpecs.php",
          { action: "deleteAdditionalSpecs", id }, // send 'id' for consistency
          function (response) {
            if (response.status_code === 200) {
              $row.remove();
              NotificationManager.success(
                "Additional spec has been deleted.",
                "success",
              );
            } else {
              NotificationManager.error(
                "Error",
                response.status_msg || "Delete failed.",
                "error",
              );
            }
          },
          function (xhr, status, error) {
            console.error("Delete failed:", status, error);
            NotificationManager.error("Error", "Delete failed.", "error");
          },
        );
      }
    });
  });

  // Choose Software from Modal
  $(document).on("click", ".btnChooseSoftware", function () {
    let $row = $(this).closest("tr");
    let softwareAppId = $row.data("id");
    let name = $row.find("td:eq(0)").text().trim();
    let email = $row.find("td:eq(1)").text().trim();
    let subscription = $row.find("td:eq(2)").text().trim();
    let contract = $row.find("td:eq(3)").text().trim();
    let expiration = $row.find("td:eq(4)").text().trim();
    let reseller = $row.find("td:eq(5)").text().trim();

    let now = new Date();
    let installDate =
      now.getFullYear() +
      "-" +
      String(now.getMonth() + 1).padStart(2, "0") +
      "-" +
      String(now.getDate()).padStart(2, "0") +
      " " +
      String(now.getHours()).padStart(2, "0") +
      ":" +
      String(now.getMinutes()).padStart(2, "0") +
      ":" +
      String(now.getSeconds()).padStart(2, "0");

    // Prevent duplicates
    if (
      $(`#modalSoftwareDetails tr[data-softwareapp-id="${softwareAppId}"]`)
        .length
    ) {
      NotificationManager.warning("This software is already added.");
      return;
    }

    // Append row without delete button (since saved directly)
    let $newRow = $(`
    <tr data-softwareapp-id="${softwareAppId}">
      <td hidden>${softwareAppId}</td>
      <td>${name}</td>
      <td>${email}</td>
      <td>${subscription}</td>
      <td>${contract}</td>
      <td>${expiration}</td>
      <td>${reseller}</td>
      <td>${installDate}</td>
      <td>-</td>
    </tr>
  `);

    $("#modalSoftwareDetails").append($newRow);

    // Save to database
    window.ajax.post(
      "inventory/deleteSoftware.php",
      {
        action: "addSoftwareInstalled",
        details_id: window.assetID,
        software_id: softwareAppId,
        dtc: installDate,
      },
      function (response) {
        if (response.status_code === 200) {
          NotificationManager.success("Software added successfully!");
          // Update row with installed_id returned from backend
          if (response.data && response.data.installed_id) {
            $newRow.attr("data-installed-id", response.data.installed_id);
          }
        } else {
          NotificationManager.info(response.status_msg);
          $newRow.remove();
        }
      },
    );

    $("#softwareSelectModal").modal("hide");
  });

  // =========================
  // Others Details Tab
  // =========================
  $('#assetTabs button[data-bs-target="#others"]').on(
    "shown.bs.tab",
    function () {
      if (window.assetID) loadOthersDetails(window.assetID);
    },
  );

  // ---------------------------
  // BRAND & ASSET TYPE (STATIC)
  // ---------------------------
  const brands = [
    { code: "01", name: "Lenovo" },
    { code: "02", name: "Asus" },
    { code: "03", name: "Mac" },
    { code: "04", name: "Acer" },
    { code: "05", name: "Generic" },
    { code: "06", name: "HP" },
    { code: "07", name: "Dell" },
    { code: "08", name: "Samsung" },
  ];

  const assetTypes = [
    { code: "01", name: "Laptop Device" },
    { code: "02", name: "AIO Device" },
    { code: "03", name: "Desktop Device" },
    { code: "04", name: "Tablet Device" },
  ];

  function loadOthersDetails(details_id) {
    if (!details_id) return;

    const $tbody = $("#modalAssetDetailsOthers");

    $tbody.html(`
    <tr>
      <td colspan="14" class="text-center">Loading...</td>
    </tr>
  `);

    window.ajax.post(
      "inventory/getInventoryCounts.php",
      { action: "getOtherDetails", details_id },
      function (response) {
        if (response.status_code === 200 && response.data?.length > 0) {
          const currencyFormatter = new Intl.NumberFormat("en-PH", {
            style: "currency",
            currency: "PHP",
            minimumFractionDigits: 2,
          });

          let rows = "";

          response.data.forEach((item) => {
            const formattedValue = item.value
              ? currencyFormatter.format(item.value)
              : "-";

            rows += `
            <tr>
              <td data-field="details_id">${details_id}</td>
              <td data-field="brand">${item.brand || ""}</td>
              <td data-field="model">${item.model || ""}</td>
              <td data-field="device_type">${item.asset_type || "-"}</td>
              <td data-field="serial_number">${item.serial_number || ""}</td>
              <td data-field="value" data-type="number" data-value="${item.value || ""}">${item.value ? currencyFormatter.format(item.value) : "-"}</td>
              <td data-field="purchase_date" data-type="date">${item.purchase_date || ""}</td>
              <td data-field="warranty_date" data-type="date">${item.warranty_date || ""}</td>
              <td data-field="date_receive" data-type="date">${item.date_receive || ""}</td>
              <td data-field="replacement_expiration" data-type="date">${item.replacement_expiration || "-"}</td>
              <td data-field="date_deployment" data-type="date">${item.date_deployment || ""}</td>
              <td data-field="device_age">${item.device_age || ""}</td>
              <td data-field="warranty_status">${item.warranty_status || ""}</td>
              <td data-field="notes" data-type="textarea">${item.notes || ""}</td>
              <td>
                <button
                  type="button"
                  class="btn btn-sm btn-warning btn-edit-other"
                  data-id="${item.details_id}"
                  data-no_specs="${item.no_specs}">
                  <i class="bi bi-pencil-fill"></i> Edit
                </button>
              </td>
            </tr>
          `;
          });

          $tbody.html(rows);
        } else {
          $tbody.html(`
          <tr>
            <td colspan="14" class="text-center">No data found</td>
          </tr>
        `);
        }
      },
      function () {
        $tbody.html(`
        <tr>
          <td colspan="14" class="text-danger text-center">
            Failed to load data
          </td>
        </tr>
      `);
      },
    );
  }

  // $(document).on("click", ".btn-edit-other", function () {
  //   const $btn = $(this);
  //   const $row = $btn.closest("tr");
  //   const isEditing = $btn.data("editing") === true;

  //   if (isEditing) {
  //     const updatedData = { details_id: $btn.data("id") };

  //     $row.find("td[data-field]").each(function () {
  //       const field = $(this).data("field");
  //       if (field === "device_age" || field === "warranty_status") return;

  //       const $input = $(this).find("input, textarea, select");

  //       // ? Save text for brand and device_type instead of value
  //       let value = $input.val();
  //       let text = $input.find("option:selected").text() || value;

  //       if (field === "brand" || field === "device_type") {
  //         // Use text (name) instead of code
  //         updatedData[field] = text;
  //         $(this).text(text || "-");
  //         return;
  //       }

  //       if (field === "category_name") {
  //         $(this).attr("data-value", value).text(text);
  //         updatedData.category_id = value;
  //         return;
  //       }

  //       // Other fields: save the value
  //       updatedData[field] = value;
  //       $(this).text(text || "-");
  //     });

  //     // =========================
  //     // CBK HOSTNAME (BACKEND)
  //     // =========================
  //     const brandText = updatedData.brand;
  //     const typeText = updatedData.device_type;

  //     if (brandText && typeText) {
  //       // Map back to codes for hostname if needed
  //       const brandCode = brands.find((b) => b.name === brandText)?.code || "";
  //       const typeCode =
  //         assetTypes.find((t) => t.name === typeText)?.code || "";

  //       if (brandCode && typeCode) {
  //         window.ajax.post(
  //           "maintenance/maintenance.php",
  //           {
  //             action: "getNextCBKSeries",
  //             brand: brandCode,
  //             type: typeCode,
  //           },
  //           function (res) {
  //             if (res.status_code === 200) {
  //               const hostname = res.data.hostname;
  //               $row.find("td[data-field='hostname']").text(hostname);
  //               updatedData.hostname = hostname;
  //               saveOtherDetails(updatedData, $btn);
  //             } else {
  //               NotificationManager.error(res.status_msg || "Hostname failed");
  //             }
  //           },
  //           function (xhr) {
  //             // console.log("RAW:", xhr.responseText);
  //             NotificationManager.error("Hostname generation error");
  //           },
  //         );
  //       } else {
  //         saveOtherDetails(updatedData, $btn);
  //       }
  //     } else {
  //       saveOtherDetails(updatedData, $btn);
  //     }

  //     return;
  //   }

  //   // // EDIT MODE
  //   // $row.find("td[data-field]").each(function () {
  //   //   const field = $(this).data("field");
  //   //   if (field === "device_age" || field === "warranty_status") return;

  //   //   const rawValue = $(this).data("value") || $(this).text().trim();
  //   //   let html = "";

  //   //   if (field === "brand") {
  //   //     if (window.currentNoSpecs) {
  //   //       // ?? Not editable when no_specs = 1
  //   //       $(this).text(rawValue || "-");
  //   //       return;
  //   //     }

  //   //     html = `<select class="form-select form-select-sm">${brands
  //   //       .map(
  //   //         (b) =>
  //   //           `<option value="${b.code}" ${
  //   //             b.name === rawValue ? "selected" : ""
  //   //           }>${b.name}</option>`,
  //   //       )
  //   //       .join("")}</select>`;
  //   //   } else if (field === "device_type") {
  //   //     if (window.currentNoSpecs) {
  //   //       // ?? Not editable when no_specs = 1
  //   //       $(this).text(rawValue || "-");
  //   //       return;
  //   //     }

  //   //     html = `<select class="form-select form-select-sm">${assetTypes
  //   //       .map(
  //   //         (t) =>
  //   //           `<option value="${t.code}" ${
  //   //             t.name === rawValue ? "selected" : ""
  //   //           }>${t.name}</option>`,
  //   //       )
  //   //       .join("")}</select>`;
  //   //   } else if (field === "category_name") {
  //   //     const categoryId = String($(this).attr("data-value") || "");
  //   //     if (!window.categoriesList || window.categoriesList.length === 0) {
  //   //       html = `<input type="text" class="form-control form-control-sm" value="" disabled />`;
  //   //     } else {
  //   //       html = `<select class="form-select form-select-sm" name="category_id">
  //   //       <option disabled ${categoryId === "" ? "selected" : ""}>Select Category</option>
  //   //       ${window.categoriesList
  //   //         .map(
  //   //           (cat) =>
  //   //             `<option value="${cat.category_id}" ${
  //   //               cat.category_id === categoryId ? "selected" : ""
  //   //             }>${cat.category_name}</option>`,
  //   //         )
  //   //         .join("")}
  //   //     </select>`;
  //   //     }
  //   //   } else if ($(this).data("type") === "textarea") {
  //   //     html = `<textarea class="form-control form-control-sm" name="${field}">${rawValue}</textarea>`;
  //   //   } else {
  //   //     const type = $(this).data("type") || "text";
  //   //     html = `<input type="${type}" class="form-control form-control-sm" name="${field}" value="${rawValue}">`;
  //   //   }

  //   //   $(this).html(html);
  //   // });
  //   $row.find("td[data-field]").each(function () {
  //     const field = $(this).data("field");

  //     // ?? Non-editable fields
  //     if (
  //       field === "device_age" ||
  //       field === "warranty_status" ||
  //       field === "replacement_expiration"
  //     ) {
  //       return; // skip editing
  //     }

  //     const rawValue = $(this).data("value") || $(this).text().trim();
  //     let html = "";

  //     if (field === "brand") {
  //       if (window.currentNoSpecs) {
  //         $(this).text(rawValue || "-");
  //         return;
  //       }
  //       html = `<select class="form-select form-select-sm">${brands
  //         .map(
  //           (b) =>
  //             `<option value="${b.code}" ${
  //               b.name === rawValue ? "selected" : ""
  //             }>${b.name}</option>`,
  //         )
  //         .join("")}</select>`;
  //     } else if (field === "device_type") {
  //       if (window.currentNoSpecs) {
  //         $(this).text(rawValue || "-");
  //         return;
  //       }
  //       html = `<select class="form-select form-select-sm">${assetTypes
  //         .map(
  //           (t) =>
  //             `<option value="${t.code}" ${
  //               t.name === rawValue ? "selected" : ""
  //             }>${t.name}</option>`,
  //         )
  //         .join("")}</select>`;
  //     } else if (field === "category_name") {
  //       const categoryId = String($(this).attr("data-value") || "");
  //       if (!window.categoriesList || window.categoriesList.length === 0) {
  //         html = `<input type="text" class="form-control form-control-sm" value="" disabled />`;
  //       } else {
  //         html = `<select class="form-select form-select-sm" name="category_id">
  //       <option disabled ${categoryId === "" ? "selected" : ""}>Select Category</option>
  //       ${window.categoriesList
  //         .map(
  //           (cat) =>
  //             `<option value="${cat.category_id}" ${
  //               cat.category_id === categoryId ? "selected" : ""
  //             }>${cat.category_name}</option>`,
  //         )
  //         .join("")}
  //     </select>`;
  //       }
  //     } else if ($(this).data("type") === "textarea") {
  //       html = `<textarea class="form-control form-control-sm" name="${field}">${rawValue}</textarea>`;
  //     } else {
  //       const type = $(this).data("type") || "text";
  //       html = `<input type="${type}" class="form-control form-control-sm" name="${field}" value="${rawValue}">`;
  //     }

  //     $(this).html(html);
  //   });

  //   $btn
  //     .html('<i class="bi bi-check-lg"></i> Save')
  //     .removeClass("btn-primary")
  //     .addClass("btn-success")
  //     .data("editing", true);
  // });

  // // Separate function to save data
  // function saveOtherDetails(data, $btn) {
  //   window.ajax.post(
  //     "inventory/updateOtherDetails.php",
  //     { action: "otherDetailsUpdate", data, changed_by: window.userChangedBy },
  //     function (response) {
  //       if (response.status_code === 200) {
  //         NotificationManager.success("Asset updated successfully");
  //         window.loadInventoryTable();
  //       } else {
  //         NotificationManager.error(
  //           response.status_msg || "Failed to update asset",
  //         );
  //       }

  //       // Restore edit button
  //       $btn
  //         .html('<i class="bi bi-pencil-fill"></i> Edit')
  //         .removeClass("btn-success")
  //         .addClass("btn-primary")
  //         .data("editing", false);
  //     },
  //     function (xhr) {
  //       //console.log("RAW response:", xhr.responseText);
  //       NotificationManager.error("Failed to update asset");
  //     },
  //   );
  // }

  $(document).on("click", ".btn-edit-other", function () {
    const $btn = $(this);
    const $row = $btn.closest("tr");
    const isEditing = $btn.data("editing") === true;

    /* ==============================
     SAVE MODE
  ============================== */
    if (isEditing) {
      const updatedData = { details_id: $btn.data("id") };

      $row.find("td[data-field]").each(function () {
        const field = $(this).data("field");
        if (
          field === "device_age" ||
          field === "warranty_status" ||
          field === "replacement_expiration"
        )
          return;

        const $input = $(this).find("input, textarea, select");

        let value = $input.val();
        let text = $input.find("option:selected").text() || value;

        if (field === "brand" || field === "device_type") {
          updatedData[field] = text;
          $(this).text(text || "-");
          return;
        }

        if (field === "category_name") {
          $(this).attr("data-value", value).text(text);
          updatedData.category_id = value;
          return;
        }

        updatedData[field] = value;
        $(this).text(text || "-");
      });

      /* ==============================
       CBK HOSTNAME GENERATION
    ============================== */
      const brandText = updatedData.brand;
      const typeText = updatedData.device_type;

      if (brandText && typeText) {
        const brandCode = brands.find((b) => b.name === brandText)?.code || "";
        const typeCode =
          assetTypes.find((t) => t.name === typeText)?.code || "";

        if (brandCode && typeCode) {
          window.ajax.post(
            "maintenance/maintenance.php",
            {
              action: "getNextCBKSeries",
              brand: brandCode,
              type: typeCode,
            },
            function (res) {
              if (res.status_code === 200) {
                const hostname = res.data.hostname;
                $row.find("td[data-field='hostname']").text(hostname);
                updatedData.hostname = hostname;
                saveOtherDetails(updatedData, $btn);
              } else {
                NotificationManager.error(res.status_msg || "Hostname failed");
              }
            },
            function () {
              NotificationManager.error("Hostname generation error");
            },
          );
        } else {
          saveOtherDetails(updatedData, $btn);
        }
      } else {
        saveOtherDetails(updatedData, $btn);
      }

      return;
    }

    /* ==============================
     STORE ORIGINAL VALUES
  ============================== */
    if (!$row.data("originalValues")) {
      const originalValues = {};

      $row.find("td[data-field]").each(function () {
        const field = $(this).data("field");

        originalValues[field] =
          $(this).attr("data-value") !== undefined
            ? $(this).attr("data-value")
            : $(this).text().trim();
      });

      $row.data("originalValues", originalValues);
    }

    const original = $row.data("originalValues");

    /* ==============================
     EDIT MODE
  ============================== */
    $row.find("td[data-field]").each(function () {
      const field = $(this).data("field");

      if (
        field === "device_age" ||
        field === "warranty_status" ||
        field === "replacement_expiration"
      ) {
        return;
      }

      const rawValue = original[field] ?? "";
      let html = "";

      if (field === "brand") {
        if (window.currentNoSpecs) {
          $(this).text(rawValue || "-");
          return;
        }

        html = `<select class="form-select form-select-sm">
        ${brands
          .map(
            (b) =>
              `<option value="${b.code}" ${
                b.name === rawValue ? "selected" : ""
              }>${b.name}</option>`,
          )
          .join("")}
      </select>`;
      } else if (field === "device_type") {
        if (window.currentNoSpecs) {
          $(this).text(rawValue || "-");
          return;
        }

        html = `<select class="form-select form-select-sm">
        ${assetTypes
          .map(
            (t) =>
              `<option value="${t.code}" ${
                t.name === rawValue ? "selected" : ""
              }>${t.name}</option>`,
          )
          .join("")}
      </select>`;
      } else if (field === "category_name") {
        const categoryId = String(original["category_name"] || "");

        if (!window.categoriesList || window.categoriesList.length === 0) {
          html = `<input type="text" class="form-control form-control-sm" disabled />`;
        } else {
          html = `<select class="form-select form-select-sm" name="category_id">
          <option disabled>Select Category</option>
          ${window.categoriesList
            .map(
              (cat) =>
                `<option value="${cat.category_id}" ${
                  cat.category_id == categoryId ? "selected" : ""
                }>${cat.category_name}</option>`,
            )
            .join("")}
        </select>`;
        }
      } else if ($(this).data("type") === "textarea") {
        html = `<textarea class="form-control form-control-sm" name="${field}">${rawValue}</textarea>`;
      } else {
        const type = $(this).data("type") || "text";
        html = `<input type="${type}" class="form-control form-control-sm" name="${field}" value="${rawValue}">`;
      }

      $(this).html(html);
    });

    $btn
      .html('<i class="bi bi-check-lg"></i> Save')
      .removeClass("btn-primary")
      .addClass("btn-success")
      .data("editing", true);
  });

  /* ==============================
   SAVE FUNCTION
============================== */
  function saveOtherDetails(data, $btn) {
    window.ajax.post(
      "inventory/updateOtherDetails.php",
      { action: "otherDetailsUpdate", data, changed_by: window.userChangedBy },
      function (response) {
        if (response.status_code === 200) {
          NotificationManager.success("Asset updated successfully");

          // Clear stored original values so next edit gets fresh DB values
          $btn.closest("tr").removeData("originalValues");

          // window.loadInventoryTable();
        } else {
          NotificationManager.error(
            response.status_msg || "Failed to update asset",
          );
        }

        $btn
          .html('<i class="bi bi-pencil-fill"></i> Edit')
          .removeClass("btn-success")
          .addClass("btn-primary")
          .data("editing", false);
      },
      function () {
        NotificationManager.error("Failed to update asset");
      },
    );
  }

  // =========================
  // Load Specs History on History Tab
  // =========================
  $('#assetTabs button[data-bs-target="#specs"]').on(
    "shown.bs.tab",
    function () {
      if (window.assetID) loadSpecsHistory(window.assetID);
    },
  );

  function loadSpecsHistory(details_id) {
    if (!details_id) return;

    $("#modalHistoryDetails").empty();

    window.ajax.post(
      "inventory/getInventoryCounts.php",
      { action: "getSpecsHistory", details_id },
      function (response) {
        if (response.status_code === 200 && response.data?.length > 0) {
          response.data.forEach((item) => {
            $("#modalHistoryDetails").append(`
                        <tr>
                            <td>${item.asset_id || "-"}</td>
                            <td>${
                              window.formatDateTime(item.change_at) || "-"
                            }</td>
                            <td>${item.changed_by || "-"}</td>
                            <td>${item.os_version || "-"}</td>
                            <td>${item.os_license || "-"}</td>
                            <td>${item.processor_model || "-"}</td>
                            <td>${item.gpu_model || "-"}</td>
                            <td>${item.ram_size || "-"}</td>
                            <td>${item.ssd_capacity || "-"}</td>
                            <td>${item.hdd_capacity || "-"}</td>
                        </tr>
                    `);
          });
        } else {
          $("#modalHistoryDetails").html(`
                    <tr>
                        <td colspan="9" class="text-center">No history found</td>
                    </tr>
                `);
        }
      },
      function () {
        $("#modalHistoryDetails").html(`
                <tr>
                    <td colspan="9" class="text-danger text-center">Failed to load history</td>
                </tr>
            `);
      },
    );
  }

  // =========================
  // Load Audit Trail on Audit Tab
  // =========================
  $('#assetTabs button[data-bs-target="#trail"]').on(
    "shown.bs.tab",
    function () {
      if (window.assetID) loadAuditTrail(window.assetID);
    },
  );

  function loadAuditTrail(details_id) {
    if (!details_id) return;

    $("#modalAuditDetails").empty();

    window.ajax.post(
      "inventory/getInventoryCounts.php",
      { action: "getAuditTrail", details_id: details_id },
      function (response) {
        //console.log(response);
        if (
          response.status_code === 200 &&
          Array.isArray(response.data) &&
          response.data.length > 0
        ) {
          response.data.forEach((item) => {
            $("#modalAuditDetails").append(`
                        <tr>
                            <td>${item.id || "-"}</td>
                            <td>${item.changed_by || "-"}</td>
                            <td>${item.assign_before || "-"}</td>
                            <td>${item.assigned_name || "-"}</td>
                            <td>${
                              window.formatDateTime(item.changed_at) || "-"
                            }</td>
                            <td>${item.activity_logs || "-"}</td>
                        </tr>
                    `);
          });
        } else {
          $("#modalAuditDetails").html(`
                    <tr>
                        <td colspan="5" class="text-center">No history found</td>
                    </tr>
                `);
        }
      },
      function () {
        $("#modalAuditDetails").html(`
                <tr>
                    <td colspan="5" class="text-danger text-center">Failed to load history</td>
                </tr>
            `);
      },
    );
  }

  const selectMapping = {
    processor_model: "Processor",
    gpu_model: "GPU",
    ram_size: "RAM",
    ssd_capacity: "SSD",
    hdd_capacity: "HDD",
  };

  async function fetchOptions(tab) {
    return new Promise((resolve) => {
      window.ajax.post(
        "selectMapping.php",
        { action: "getAssets", tab },
        (res) => resolve(res.status_code === 200 ? res.data : []),
        (xhr, status, error) => {
          console.error("Failed to fetch options for", tab, error);
          resolve([]);
        },
      );
    });
  }

  // // Handle row edit/save button
  // $(document).on("click", ".btn-row-edit", async function () {
  //   const $btn = $(this);
  //   const $row = $btn.closest("tr");
  //   const isEditing = $row.data("isEditing") || false;
  //   let device_id = $btn.data("device-id");
  //   // console.log("Device ID for edit/save:", device_id);
  //   if (!isEditing) {
  //     // ========== EDIT MODE ==========
  //     $row.data("isEditing", true);
  //     $btn.html('<i class="bi bi-check-lg"></i> Save');

  //     $row.find("td").each(async function (index) {
  //       const $cell = $(this);
  //       const val = $cell.text().trim();

  //       switch (index) {
  //         case 1: // OS Version
  //         case 2: // OS License
  //           $cell.html(
  //             `<input type="text" class="form-control form-control-sm" value="${val}">`,
  //           );
  //           break;
  //         case 3:
  //         case 4:
  //         case 5:
  //         case 6:
  //         case 7:
  //           const colMap = [
  //             "processor_model",
  //             "gpu_model",
  //             "ram_size",
  //             "ssd_capacity",
  //             "hdd_capacity",
  //           ];
  //           const colName = colMap[index - 3];
  //           const tab = selectMapping[colName];

  //           const options = await fetchOptions(tab);
  //           if (!options.length) break;

  //           const idField = Object.keys(options[0])[0];

  //           let selectHtml = `<select class="form-select form-select-sm">`;

  //           options.forEach((opt) => {
  //             let displayText = "";

  //             switch (tab) {
  //               case "RAM":
  //                 displayText = `${opt.ram_size} - ${opt.ram_type}`;
  //                 break;

  //               case "SSD":
  //                 displayText = `${opt.ssd_capacity} - ${opt.ssd_model}`;
  //                 break;

  //               case "HDD":
  //                 displayText = `${opt.hdd_capacity} - ${opt.hdd_model}`;
  //                 break;

  //               case "Processor":
  //                 displayText = `${opt.processor_model} (${opt.cores} cores)`;
  //                 break;

  //               case "GPU":
  //                 displayText = `${opt.gpu_model} (${opt.memory})`;
  //                 break;

  //               default:
  //                 displayText = Object.values(opt)[1];
  //             }

  //             selectHtml += `
  //   <option value="${opt[idField]}" ${displayText === val ? "selected" : ""}>
  //     ${displayText}
  //   </option>`;
  //           });

  //           selectHtml += `</select>`;
  //           $cell.html(selectHtml);
  //           break;
  //       }
  //     });
  //   } else {
  //     // ========== SAVE MODE ==========
  //     $row.data("isEditing", false);
  //     $btn.html('<i class="bi bi-pencil-fill"></i> Edit');

  //     let updatedData = {};
  //     let keys = [
  //       "asset_id",
  //       "os_version",
  //       "os_license",
  //       "processor_id",
  //       "gpu_id",
  //       "ram_id",
  //       "ssd_id",
  //       "hdd_id",
  //     ];

  //     //console.log(keys);

  //     $row.find("td").each(function (index) {
  //       const $el = $(this).find("input, select");
  //       if ($el.length) {
  //         updatedData[keys[index]] = $el.is("select") ? $el.val() : $el.val();
  //         $el
  //           .closest("td")
  //           .text(
  //             $el.is("select") ? $el.find("option:selected").text() : $el.val(),
  //           );
  //       } else {
  //         updatedData[keys[index]] = $(this).text().trim();
  //       }
  //     });

  //     window.ajax.post(
  //       "inventory/updateAssetSpecs.php",
  //       {
  //         action: "updateSpecs",
  //         ...updatedData,
  //         changed_by: window.userChangedBy,
  //         device_id: device_id, // ? FIXED
  //       },
  //       (response) => {
  //         if (response.data.changed) {
  //           //   console.log("Specs updated:", response.data);

  //           // ?? REALTIME STORAGE UPDATE
  //           let ssdText = $row.find(".ssd").text().trim();
  //           let hddText = $row.find(".hdd").text().trim();
  //           let storage = computeStorage(ssdText, hddText);

  //           $row.find(".storage").text(storage);
  //           NotificationManager.success("Device specs updated successfully");
  //         } else if (response.status_code === 100) {
  //           NotificationManager.info("Nothing changed.");
  //         } else {
  //           NotificationManager.error(response.status_msg || "Update failed");
  //         }
  //       },
  //       (xhr) => {
  //         // console.log("Raw response text:", xhr.responseText);
  //       },
  //     );
  //   }
  // });

  // Handle row edit/save button
  // =========================
  $(document).on("click", ".btn-row-edit", async function () {
    const $btn = $(this);
    const $row = $btn.closest("tr");
    const isEditing = $row.data("isEditing") || false;

    let device_id = $btn.data("device-id");
    let details_id = $(this).data("details-id");
    let hostname = $(this).data("hostname") || "";

    if (!isEditing) {
      // =========================
      // ========== EDIT MODE ==========
      // =========================
      $row.data("isEditing", true);
      $btn.html('<i class="bi bi-check-lg"></i> Save');

      $row.find("td").each(async function (index) {
        const $cell = $(this);
        const val = $cell.text().trim();

        switch (index) {
          case 1:
          case 2:
            $cell.html(
              `<input type="text" class="form-control form-control-sm" value="${val}">`,
            );
            break;

          case 3:
          case 4:
          case 5:
          case 6:
          case 7: {
            const colMap = [
              "processor_model",
              "gpu_model",
              "ram_size",
              "ssd_capacity",
              "hdd_capacity",
            ];

            const colName = colMap[index - 3];
            const tab = selectMapping[colName];

            const options = await fetchOptions(tab);
            if (!options.length) break;

            const idField = Object.keys(options[0])[0];
            const storedId = $cell.data("value");

            const isNull = !val || val === "-";

            let selectHtml = `<select class="form-select form-select-sm select2-dropdown">`;
            selectHtml += `<option value="" ${isNull && !storedId ? "selected" : ""}>No Select</option>`;

            options.forEach((opt) => {
              let displayText = "";

              switch (tab) {
                case "RAM":
                  displayText = `${opt.ram_size} - ${opt.ram_type}`;
                  break;
                case "SSD":
                  displayText = `${opt.ssd_capacity} - ${opt.ssd_model}`;
                  break;
                case "HDD":
                  displayText = `${opt.hdd_capacity} - ${opt.hdd_model}`;
                  break;
                case "Processor":
                  displayText = `${opt.processor_model} (${opt.cores} cores)`;
                  break;
                case "GPU":
                  displayText = `${opt.gpu_model} (${opt.memory})`;
                  break;
                default:
                  displayText = Object.values(opt)[1];
              }

              let isSelected = false;

              if (
                storedId !== undefined &&
                storedId !== null &&
                storedId !== ""
              ) {
                isSelected = String(opt[idField]) === String(storedId);
              } else if (!isNull) {
                let matchValue = "";

                switch (tab) {
                  case "RAM":
                    matchValue = opt.ram_size;
                    break;
                  case "SSD":
                    matchValue = opt.ssd_capacity;
                    break;
                  case "HDD":
                    matchValue = opt.hdd_capacity;
                    break;
                  case "Processor":
                    matchValue = opt.processor_model;
                    break;
                  case "GPU":
                    matchValue = opt.gpu_model;
                    break;
                  default:
                    matchValue = displayText;
                }

                isSelected = matchValue === val;
              }

              selectHtml += `
              <option value="${opt[idField]}" ${isSelected ? "selected" : ""}>
                ${displayText}
              </option>`;
            });

            selectHtml += `</select>`;
            $cell.html(selectHtml);

            const $select = $cell.find("select");

            $select.select2({
              width: "100%",
              dropdownAutoWidth: true,
              placeholder: "Select option",
              allowClear: true,
              dropdownParent: $cell,
            });

            break;
          }
        }
      });
    } else {
      // =========================
      // ========== SAVE MODE ==========
      // =========================
      $row.data("isEditing", false);
      $btn.html('<i class="bi bi-pencil-fill"></i> Edit');

      let updatedData = {};

      let keys = [
        "asset_id",
        "os_version",
        "os_license",
        "processor_id",
        "gpu_id",
        "ram_id",
        "ssd_id",
        "hdd_id",
      ];

      const fkIndexes = [3, 4, 5, 6, 7];

      $row.find("td").each(function (index) {
        const $el = $(this).find("input, select");

        if ($el.length) {
          if ($el.is("select") && $el.hasClass("select2-hidden-accessible")) {
            $el.select2("destroy");
          }

          let rawVal = $el.val();

          // =========================
          // ?? STRICT NULL NORMALIZATION
          // =========================
          if (
            rawVal === "" ||
            rawVal === null ||
            rawVal === undefined ||
            rawVal === "null"
          ) {
            rawVal = null;
          }

          // FK handling (IMPORTANT FIX)
          updatedData[keys[index]] = fkIndexes.includes(index)
            ? rawVal
              ? parseInt(rawVal)
              : null
            : rawVal;

          const $td = $el.closest("td");

          if ($el.is("select")) {
            const selectedText = $el.find("option:selected").text().trim();

            if (rawVal) {
              $td.data("value", rawVal);
            } else {
              $td.removeData("value");
            }

            $td.text(selectedText || "-");
          } else {
            $td.text(rawVal ?? "-");
          }
        } else {
          updatedData[keys[index]] = $(this).text().trim();
        }
      });

      window.ajax.post(
        "inventory/updateAssetSpecs.php",
        {
          action: "updateSpecs",
          ...updatedData,
          changed_by: window.userChangedBy,
          device_id,
          details_id,
          hostname,
        },
        (response) => {
          if (response.data.changed) {
            let ssdText = $row.find(".ssd").text().trim();
            let hddText = $row.find(".hdd").text().trim();
            let storage = computeStorage(ssdText, hddText);

            $row.find(".storage").text(storage);

            NotificationManager.success("Device specs updated successfully");
          } else if (response.status_code === 100) {
            NotificationManager.info("Nothing changed.");
          } else {
            NotificationManager.error(response.status_msg || "Update failed");
          }
        },
        (xhr) => {
          console.log("Raw response text:", xhr.responseText);
        },
      );
    }
  });
  // =========================
  // Cancel Edit
  // =========================
  $(document).on("click", ".btn-row-cancel", function () {
    const $row = $(this).closest("tr");
    const original = $row.data("originalHtml");

    if (original) {
      $row.html(original);
    }

    $row.data("isEditing", false);
  });

  // // =========================
  // // Load Asset Specs
  // // =========================
  // function loadSpecs(details_id) {
  //   const $table = $("#modalAssetDetails");

  //   $table.html(`
  //   <tr>
  //     <td colspan="10" class="text-center">Loading...</td>
  //   </tr>
  // `);

  //   window.ajax.post(
  //     "inventory/getInventoryCounts.php",
  //     { action: "getSpecsDevice", details_id },

  //     function (response) {
  //       if (response.status_code === 200 && response.data.length > 0) {
  //         let rows = "";

  //         response.data.forEach((item) => {
  //           rows += `
  //         <tr
  //           data-asset-id="${item.details_id}"
  //           data-processor-id="${item.processor_id}"
  //           data-gpu-id="${item.gpu_id}"
  //           data-ram-id="${item.ram_id}"
  //           data-ssd-id="${item.ssd_id}"
  //           data-hdd-id="${item.hdd_id}"
  //         >
  //           <td>${details_id}</td>
  //           <td>${item.os_version || "-"}</td>
  //           <td>${item.os_license || "-"}</td>
  //           <td>${item.processor_model || "-"}</td>
  //           <td>${item.gpu_model || "-"}</td>
  //           <td>${item.ram_size || "-"}</td>
  //           <td class="ssd">${item.ssd_capacity || "-"}</td>
  //           <td class="hdd">${item.hdd_capacity || "-"}</td>
  //           <td class="storage">${item.storage || "-"}</td>
  //           <td>
  //             <button class="btn btn-sm btn-warning btn-row-edit"
  //               data-device-id="${item.device_id}">
  //               <i class="bi bi-pencil-fill"></i>
  //               Edit
  //             </button>
  //           </td>
  //         </tr>
  //         `;
  //         });

  //         $table.html(rows);
  //       } else {
  //         $table.html(`
  //         <tr>
  //           <td colspan="10" class="text-center">
  //             No asset specs found
  //           </td>
  //         </tr>
  //       `);
  //       }
  //     },

  //     function () {
  //       $table.html(`
  //       <tr>
  //         <td colspan="10" class="text-danger text-center">
  //           Failed to load asset specs
  //         </td>
  //       </tr>
  //     `);
  //     },
  //   );
  // }
  // =========================
  // Cancel Edit
  // =========================
  $(document).on("click", ".btn-row-cancel", function () {
    const $row = $(this).closest("tr");
    const original = $row.data("originalHtml");

    if (original) {
      $row.html(original);
    }

    $row.data("isEditing", false);
  });

  // =========================
  // Load Asset Specs
  // =========================
  // CHANGES KO
  function loadSpecs(details_id) {
    const $table = $("#modalAssetDetails");

    $table.html(`
    <tr>
      <td colspan="10" class="text-center">Loading...</td>
    </tr>
  `);

    window.ajax.post(
      "inventory/getInventoryCounts.php",
      { action: "getSpecsDevice", details_id },

      function (response) {
        if (response.status_code === 200 && response.data.length > 0) {
          let rows = "";

          response.data.forEach((item) => {
            rows += `
          <tr 
            data-asset-id="${item.details_id}"
            data-processor-id="${item.processor_id}"
            data-gpu-id="${item.gpu_id}"
            data-ram-id="${item.ram_id}"
            data-ssd-id="${item.ssd_id}"
            data-hdd-id="${item.hdd_id}"
          >
            <td>${details_id}</td>
            <td>${item.os_version || "-"}</td>
            <td>${item.os_license || "-"}</td>
            <td>${item.processor_model || "-"}</td>
            <td>${item.gpu_model || "-"}</td>
            <td>${item.ram_size || "-"}</td>
            <td class="ssd">${item.ssd_capacity || "-"}</td>
            <td class="hdd">${item.hdd_capacity || "-"}</td>
            <td class="storage">${item.storage || "-"}</td>
            <td>
              <button class="btn btn-sm btn-warning btn-row-edit"
                data-device-id="${item.device_id}" data-details-id="${item.details_id}">
                <i class="bi bi-pencil-fill"></i>
                Edit
              </button>
            </td>
          </tr>
          `;
          });

          $table.html(rows);
        } else {
          $table.html(`
          <tr>
            <td colspan="10" class="text-center">
              No asset specs found
            </td>
          </tr>
        `);
        }
      },

      function () {
        $table.html(`
        <tr>
          <td colspan="10" class="text-danger text-center">
            Failed to load asset specs
          </td>
        </tr>
      `);
      },
    );
  }

  let currentCategory = "All"; // Track selected category

  $(".tab-button").on("click", function () {
    const id = $(this).attr("id");
    if (!id) return;

    const categoryKey = id.replace("tab-", "");

    const categoryMap = {
      all: "",
      hardware: "Hardware",
      software: "Software",
      peripherals: "Peripherals",
    };

    const selectedCategory = categoryMap[categoryKey] || "";

    // ? FIX: Update currentCategory
    currentCategory = selectedCategory || "All";

    $(".tab-button").removeClass("active");
    $(this).addClass("active");

    if ($.fn.DataTable.isDataTable("#assetsTable")) {
      const table = $("#assetsTable").DataTable();

      const categoryColIndex = $(".col-category").index();

      table
        .column(categoryColIndex)
        .search(
          selectedCategory ? "^" + selectedCategory + "$" : "",
          true,
          false,
        )
        .draw();

      const hostnameColIndex = $(".col-hostname").index();

      if (categoryKey === "software" || categoryKey === "peripherals") {
        table.column(hostnameColIndex).visible(false);
      } else {
        table.column(hostnameColIndex).visible(true);
      }
    }
  });

  // ===== ASSET CARD CLICK =====
  $(document).on("click", ".asset-card", function () {
    const status = $(this).data("status") || "All"; // Card status
    const category = currentCategory; // Tab-selected category
    console.log("Card clicked - Status:", status, "Category:", category);
    $("#assetsModal").removeClass("hidden");

    // Destroy existing DataTable if exists
    if ($.fn.DataTable.isDataTable("#modalAssetTable")) {
      $("#modalAssetTable").DataTable().clear().destroy();
    }

    $("#modal-asset-list").html(`
    <tr>
      <td colspan="11" class="text-center py-8">
        <div class="flex flex-col items-center gap-3">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          <p class="text-gray-500">Loading assets...</p>
        </div>
      </td>
    </tr>
  `);

    // Fetch assets filtered by status & category
    window.ajax.post(
      "inventory/getInventoryCounts.php",
      {
        action: "getAssetsByStatus",
        status: status,
        category: category, // <-- pass the selected category
      },
      function (response) {
        const data = Array.isArray(response.data) ? response.data : [];

        if (data.length === 0) {
          $("#modal-asset-list").html(`
          <tr>
            <td colspan="11" class="text-center py-8 text-gray-500">
              <div class="flex flex-col items-center gap-3">
                <i class="bi bi-inbox text-4xl text-gray-300"></i>
                <p>No assets found for ${status} status in ${category} category</p>
              </div>
            </td>
          </tr>
        `);
          return;
        }

        const tableData = data.map((item) => [
          item.details_id || "-",
          item.asset_tag || "-",
          item.assigned_to || "-",
          item.hostname || "-",
          item.brand || "-",
          item.model || "-",
          item.type_name || "-",
          item.status || "-",
          item.condition || "-",
          item.device_age || "-",
          item.warranty_status || "-",
        ]);

        $("#modalAssetTable").DataTable({
          data: tableData,
          pageLength: 5,
          lengthMenu: [10, 25, 50, 100],
          responsive: true,
          destroy: true,
          order: [[0, "desc"]],
          language: {
            emptyTable: "No assets found",
            info: "Showing _START_ to _END_ of _TOTAL_ assets",
            infoEmpty: "Showing 0 to 0 of 0 assets",
            infoFiltered: "(filtered from _MAX_ total assets)",
          },
        });
      },
      function (xhr, status, error) {
        $("#modal-asset-list").html(`
        <tr>
          <td colspan="11" class="text-center text-red-600 py-8">
            <div class="flex flex-col items-center gap-3">
              <i class="bi bi-exclamation-triangle text-4xl"></i>
              <p>Failed to load assets</p>
              <p class="text-sm text-gray-500">${error || "Unknown error"}</p>
            </div>
          </td>
        </tr>
      `);
      },
    );
  });

  // ===== CLOSE MODAL =====
  $("#closeModal").on("click", function () {
    $("#assetsModal").addClass("hidden");
  });

  // ===== INITIALIZE - Set "All Assets" as active by default =====
  $(document).ready(function () {
    $("#tab-all").addClass("active");
    currentCategory = "All";
  });

  // Delete Asset Button
  $("#assetsTable tbody").on("click", ".btn_delete", function () {
    const row = $(this).closest("tr");
    const detailsId = row.data("id");
    const noSpecs = row.data("no-specs"); // make sure this is set from the backend

    if (!detailsId) return;

    Swal.fire({
      title: "Are you sure?",
      text: "This action will permanently delete the asset.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Yes, delete it!",
      cancelButtonText: "Cancel",
    }).then((result) => {
      if (!result.isConfirmed) return;

      // AJAX call to delete asset
      window.ajax.post(
        "inventory/deleteAsset.php",
        { action: "deleteAsset", details_id: detailsId, no_specs: noSpecs },
        function (resp) {
          if (resp.status_code === 200) {
            row.remove();
            NotificationManager.success("Asset deleted successfully.");
          } else {
            NotificationManager.error(
              resp.status_msg || "Failed to delete asset.",
            );
          }
        },
        function () {
          NotificationManager.error("Server request failed.");
        },
      );
    });
  });
});
