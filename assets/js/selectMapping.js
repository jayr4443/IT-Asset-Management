$(function () {
  // ------------------------------------------
  // GLOBALS
  // ------------------------------------------
  const $modal = $("#addAssetModal");
  let selectedSoftware = [];

  // $("#reportCategory").select2({
  //   placeholder: "Select Category",
  //   allowClear: true,
  //   width: "100%",
  // });

  const tabMap = {
    btnSelectEmployee: { tab: "tabEmployee", input: "assignedTo" },
    btnSelectProcessor: { tab: "tabProcessor", input: "processor" },
    btnSelectGPU: { tab: "tabGPU", input: "gpu" },
    btnSelectRAM: { tab: "tabRAM", input: "ram" },
    btnSelectSSD: { tab: "tabSSD", input: "ssd" },
    btnSelectHDD: { tab: "tabHDD", input: "hdd" },
    btnSelectSoftwareApp: { tab: "tabSoftwareApp", input: "softwareApp" },
    btnSelectVendor: { tab: "tabVendor", input: "vendor" },
  };

  // ------------------------------------------
  // INITIALIZE FLATPICKR
  // ------------------------------------------
  // DATE only fields
  ["purchaseDate", "warrantyDate", "receiveDate", "deploymentDate"].forEach(
    (id) => {
      flatpickr(`#${id}`, {
        dateFormat: "Y-m-d",
        allowInput: true,
      });
    },
  );

  // ------------------------------------------
  // MODAL OPEN / CLOSE
  // ------------------------------------------
  $("#addAssetButton").click((e) => {
    e.preventDefault();
    $modal.removeClass("hidden").addClass("flex");
  });
  $("#cancelBtn, #addAssetModal .bi-x-lg").click(() => {
    $modal.removeClass("flex").addClass("hidden");
    $("#addAssetForm")[0].reset();
    selectedSoftware = [];
  });

  // ------------------------------------------
  // TAB BUTTON CLICK
  // ------------------------------------------
  $.each(tabMap, (btnId, info) => {
    $("#" + btnId).click(function () {
      const deviceType = parseInt($("#typeDropdown").val(), 10);
      const employeeSelected = $("#assignedTo").val().trim() !== "";
      const employeeRequired = ![25, 27].includes(deviceType);

      // if (
      //   btnId !== "btnSelectEmployee" &&
      //   employeeRequired &&
      //   !employeeSelected
      // ) {
      //   NotificationManager.warning("Please select an employee first.");
      //   return;
      // }

      $("#selectModal")
        .data("mode", "select") // ? ADD
        .modal("show");

      updateModalTabsState(); // ? ADD

      new bootstrap.Tab($(`#modalTabs a[href="#${info.tab}"]`)[0]).show();
      $("#selectModal").data("targetInput", info.input);
    });
  });

  // ------------------------------------------
  // OPEN MODAL WHEN CLICKING TEXTBOX
  // ------------------------------------------
  $(
    "#assignedTo, #processor, #gpu, #ram, #ssd, #hdd, #softwareApp, #vendor",
  ).on("click", function () {
    const inputId = $(this).attr("id");

    const tabEntry = Object.entries(tabMap).find(
      ([btn, info]) => info.input === inputId,
    );
    if (!tabEntry) return;

    const [btnId, info] = tabEntry;

    const deviceType = parseInt($("#typeDropdown").val(), 10);
    const employeeSelected = $("#assignedTo").val().trim() !== "";
    const employeeRequired = ![25, 27].includes(deviceType);

    // if (inputId !== "assignedTo" && employeeRequired && !employeeSelected) {
    //   NotificationManager.warning("Please select an employee first.");
    //   return;
    // }

    $("#selectModal")
      .data("mode", "select") // ? ADD
      .modal("show");

    updateModalTabsState(); // ? ADD

    new bootstrap.Tab($(`#modalTabs a[href="#${info.tab}"]`)[0]).show();
    $("#selectModal").data("targetInput", info.input);
  });

  // ------------------------------------------
  // LOAD TABLE DATA WHEN TAB SHOWN
  // ------------------------------------------
  $('#modalTabs a[data-bs-toggle="tab"]').on("shown.bs.tab", function (e) {
    const tabName = $(e.target).data("tab");
    loadTableData(tabName);
  });

  // ------------------------------------------
  // CHOOSE ITEM FROM ROW
  // ------------------------------------------
  // Global arrays to store selected software
  // let selectedSoftware = []; // for display (names)
  let selectedSoftwareIds = []; // for hidden input (IDs)

  $(document).on("click", ".btnChoose", function () {
    const isAddAssetOpen = $("#addAssetModal").hasClass("flex");
    const targetInput = $("#selectModal").data("targetInput");

    if (!isAddAssetOpen || !targetInput) {
      NotificationManager.warning(
        "You cannot choose data here. Please go to 'Add New Asset' to proceed.",
      );
      return;
    }

    const $row = $(this).closest("tr");
    const selectedId = $row.find("td:first").text().trim();
    const selectedText = $row.find("td:nth-child(2)").text().trim();
    const selectedEmpid = $row.find("td:nth-child(4)").text().trim();
    const activeTab = $("#modalTabs .nav-link.active").data("tab");

    // MULTI-SELECT: Software
    if (activeTab === "SoftwareApp") {
      if (!selectedSoftware.includes(selectedText))
        selectedSoftware.push(selectedText);
      if (!selectedSoftwareIds.includes(selectedId))
        selectedSoftwareIds.push(selectedId);

      $("#softwareApp").val(selectedSoftware.join(", "));
      $("#softwareApp_id").val(selectedSoftwareIds.join(", "));
      return;
    }

    // SINGLE SELECT
    $("#" + targetInput + "_id").val(selectedId);
    $("#" + targetInput).val(selectedText);

    // Fill empid automatically
    if (activeTab === "Employee") {
      $("#assignedEmpid").val(selectedEmpid);
    }

    // Fill vendor id automatically
    if (activeTab === "Vendor") {
      $("#vendor_id").val(selectedId); // hidden input for vendor ID
      console.log("Vendor ID set to:", selectedId);
    }

    $("#selectModal").modal("hide");
  });

  // ------------------------------------------
  // SAVE (INSERT or UPDATE) — REALTIME REFRESH
  // ------------------------------------------
  $("#btnSaveNew").click(function () {
    const tab = $("#modalAddNew").data("activeTab");
    const id = $("#modalAddNew").data("recordId") || null;
    const fields = {};

    // Collect field values
    $(".addField").each(function () {
      fields[$(this).data("label")] = $(this).val();
    });

    const action = id ? "updateMapping" : "selectMapping";

    window.ajax.post(
      "selectMapping.php",
      { action, tab, id, fields },
      function (resp) {
        // STOP if there is an error (duplicate or other)
        // console.log(resp);
        if (resp.status_code !== 200) {
          return NotificationManager.error(resp.status_msg);
        }

        NotificationManager.success(resp.status_msg);

        $("#modalAddNew").modal("hide");
        $("#addNewForm").empty();
        $("#modalAddNew").removeData("recordId");

        const table = $("#tbl" + tab)
          .closest("table")
          .DataTable();

        if (id) {
          // --------------------
          // UPDATE existing row
          // --------------------
          const row = table.row(`[data-id='${id}']`);
          if (row.node()) {
            // Build array with correct number of columns
            const tableTh = $("#tab" + tab + " thead th");
            const rowData = [];

            tableTh.each(function (i) {
              if (i === 0) {
                // Hidden ID column
                rowData.push(id);
              } else if (i === tableTh.length - 1) {
                // Last column = action buttons
                rowData.push(`
                <button class="btn btn-primary btn-sm btnChoose">
                  <i class="bi bi-check-circle"></i>
                </button>
                <button class="btn btn-warning btn-sm btnEdit">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-danger btn-sm btnDelete">
                  <i class="bi bi-trash"></i>
                </button>
              `);
              } else {
                const label = $(tableTh[i]).text().trim();
                rowData.push(fields[label] || "");
              }
            });

            row.data(rowData).draw(false);
          }
        } else {
          // --------------------
          // INSERT new row
          // --------------------
          const newId = resp.data.id;

          const tableTh = $("#tab" + tab + " thead th");
          const rowData = [];

          tableTh.each(function (i) {
            if (i === 0) {
              // Hidden ID column
              rowData.push(newId);
            } else if (i === tableTh.length - 1) {
              // Last column = action buttons
              rowData.push(`
              <button class="btn btn-primary btn-sm btnChoose">
                <i class="bi bi-check-circle"></i>
              </button>
              <button class="btn btn-warning btn-sm btnEdit">
                <i class="bi bi-pencil-square"></i>
              </button>
              <button class="btn btn-danger btn-sm btnDelete">
                <i class="bi bi-trash"></i>
              </button>
            `);
            } else {
              const label = $(tableTh[i]).text().trim();
              rowData.push(fields[label] || "");
            }
          });

          const newRow = table.row.add(rowData).draw(false).node();
          $(newRow).attr("data-id", newId);
        }
      },
    );
  });

  // ------------------------------------------
  // ADD NEW ITEM DYNAMICALLY
  // ------------------------------------------
  $("#btnAddNew").click(function () {
    // Get the currently active tab
    const activeTab = $("#modalTabs .nav-link.active").data("tab");
    if (!activeTab) return; // safety check

    // Block adding new Employee
    if (activeTab === "Employee") {
      return NotificationManager.warning("Adding new Employee is disabled.");
    }

    // Build the dynamic form
    buildAddNewForm(activeTab);

    // Store active tab & clear previous recordId
    $("#modalAddNew")
      .data("activeTab", activeTab)
      .removeData("recordId")
      .modal("show");

    // Optional: focus the first input
    $("#addNewForm .addField:first").focus();
  });

  // SPEED - RAM
  // BASE SPEED - PROCESSOR

  // ------------------------------------------
  // BUILD ADD NEW FORM
  // ------------------------------------------
  function buildAddNewForm(tabName) {
    const selectorMap = {
      Processor: "#tabProcessor thead th",
      GPU: "#tabGPU thead th",
      RAM: "#tabRAM thead th",
      SSD: "#tabSSD thead th",
      HDD: "#tabHDD thead th",
      SoftwareApp: "#tabSoftwareApp thead th",
      Vendor: "#tabVendor thead th",
    };

    const selector = selectorMap[tabName];
    if (!selector) return;

    // Set modal title
    $("#addNewTitle").text("Add New " + tabName);
    $("#addNewForm").empty();

    // Loop through table headers to generate input fields
    $(selector).each(function (i, th) {
      const $th = $(th);
      const label = $th.text().trim();

      // Skip hidden ID column and last (action) column
      if ($th.attr("hidden") || i === $(selector).length - 1) return;

      // Determine input type intelligently
      let type = "text";
      const lowerLabel = label.toLowerCase();

      if (lowerLabel.includes("date") || lowerLabel.includes("expiration")) {
        type = "date";
      } else if (lowerLabel.includes("email")) {
        type = "email";
      } else if (
        lowerLabel.includes("phone") ||
        lowerLabel.includes("contact no") ||
        lowerLabel.includes("telephone")
      ) {
        type = "tel";
      }

      // Append field to form
      $("#addNewForm").append(`
      <div class="mb-3">
        <label class="form-label">${label}</label>
        <input type="${type}" class="form-control addField" data-label="${label}">
      </div>
    `);
    });

    // Focus the first input for better UX
    $("#addNewForm .addField:first").focus();
  }

  // ------------------------------------------
  // LOAD TABLE DATA (REALTIME UPDATE / DELETE)
  // ------------------------------------------
  function loadTableData(tabName) {
    const tbodyId = "#tbl" + tabName;
    const tableId = "#tbl" + tabName + "Table";

    $(tbodyId).empty();
    $(tableId).show();

    const specsMode = $("#selectModal").data("mode") === "specs";

    window.ajax.post(
      "selectMapping.php",
      { action: "getAssets", tab: tabName },
      function (resp) {
        if (resp.status_code !== 200)
          return console.error("Error:", resp.status_msg);

        const data = resp.data || [];

        data.forEach((row) => {
          const keys = Object.keys(row);
          const id = row[keys[0]]; // primary key always first column
          let html = `<tr data-id="${id}">`;

          // Loop over all columns
          keys.forEach((k) => (html += `<td>${row[k]}</td>`));

          // Add action buttons dynamically
          const $theadTh = $("#tab" + tabName + " thead th");
          const lastIndex = $theadTh.length - 1;

          html += "<td>";

          // Show btnChoose only if not Specs mode
          if (!specsMode) {
            html += `<button class="btn btn-primary btn-sm btnChoose"><i class="bi bi-check-circle"></i></button>`;
          }

          // Show Edit/Delete buttons for all tabs except Employee
          if (tabName !== "Employee") {
            html += `
            <button class="btn btn-warning btn-sm btnEdit"><i class="bi bi-pencil-square"></i></button>
            <button class="btn btn-danger btn-sm btnDelete"><i class="bi bi-trash"></i></button>
          `;
          }

          html += "</td></tr>";
          $(tbodyId).append(html);
        });

        // Destroy existing DataTable if exists
        if ($.fn.DataTable.isDataTable(tableId))
          $(tableId).DataTable().destroy();

        // Initialize DataTable
        $(tableId).DataTable({
          paging: true,
          searching: true,
          ordering: true,
          lengthChange: false,
          pageLength: 10,
          responsive: true,
          autoWidth: false,
        });
      },
    );
  }

  // // DELETE MAPPING (REALTIME)
  // $(document).on("click", ".btnDelete", function () {
  //   const activeTab = $("#modalTabs .nav-link.active").data("tab");
  //   const $tr = $(this).closest("tr");
  //   const id = $tr.attr("data-id"); // Always use data-id for primary key

  //   if (!id) return NotificationManager.error("Record ID not found.");

  //   Swal.fire({
  //     title: "Delete Record?",
  //     text: "This action cannot be undone.",
  //     icon: "warning",
  //     showCancelButton: true,
  //     confirmButtonColor: "#d33",
  //     cancelButtonColor: "#3085d6",
  //     confirmButtonText: "Yes, delete it!",
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       window.ajax.post(
  //         "selectMapping.php",
  //         { action: "deleteMapping", tab: activeTab, id },
  //         function (resp) {
  //           if (resp.status_code !== 200)
  //             return NotificationManager.error(resp.status_msg);

  //           Swal.fire("Deleted!", "The record has been removed.", "success");

  //           // DELETE row in DataTable without reloading
  //           const table = $tr.closest("table").DataTable();
  //           table.row($tr).remove().draw(false);
  //         }
  //       );
  //     }
  //   });
  // });

  // DELETE MAPPING (REALTIME)
  $(document).on("click", ".btnDelete", async function () {
    const activeTab = $("#modalTabs .nav-link.active").data("tab");
    const $tr = $(this).closest("tr");
    const id = $tr.attr("data-id");

    if (!id) {
      return NotificationManager.error("Record ID not found.");
    }

    const confirmed = await NotificationManager.confirm(
      "Delete this record? This action cannot be undone.",
      {
        type: "warning",
        confirmLabel: "Delete",
        cancelLabel: "Cancel",
      },
    );

    if (!confirmed) return;

    window.ajax.post(
      "selectMapping.php",
      { action: "deleteMapping", tab: activeTab, id },
      function (resp) {
        if (resp.status_code !== 200) {
          return NotificationManager.error(resp.status_msg);
        }

        NotificationManager.success("Record deleted successfully");

        // Remove row from DataTable without reload
        const table = $tr.closest("table").DataTable();
        table.row($tr).remove().draw(false);
      },
    );
  });

  // EDIT MAPPING (OPEN FORM WITH EXISTING VALUES)
  $(document).on("click", ".btnEdit", function () {
    const activeTab = $("#modalTabs .nav-link.active").data("tab");
    const $tr = $(this).closest("tr");
    const cells = $tr.find("td");
    const selector = $("#tab" + activeTab + " thead th");

    // console.log(cells);
    $("#addNewForm").empty();
    $("#modalAddNew").data("activeTab", activeTab);
    $("#addNewTitle").text("Edit " + activeTab);

    const id = $tr.attr("data-id"); // Use primary key from data-id
    $("#modalAddNew").data("recordId", id);

    // Insert hidden ID field
    $("#addNewForm").append(`
    <input type="hidden" class="addField" data-label="ID" value="${id}">
  `);

    cells.each(function (i) {
      if (i >= selector.length - 1) return; // skip last (Actions)
      if (i === 0) return; // skip hidden ID column

      const label = $(selector[i]).text().trim();
      const value = $(this).text().trim();

      $("#addNewForm").append(`
      <div class="mb-3">
        <label class="form-label">${label}</label>
        <input type="text" class="form-control addField"
            data-label="${label}" value="${value}">
      </div>
    `);
    });

    $("#modalAddNew").modal("show");
  });

  $("#openSpecsModal").click(function () {
    $("#selectModal").data("mode", "specs");
    $("#selectModal").modal("show");
    $("#selectModal").removeData("targetInput");
    updateModalTabsState();
    new bootstrap.Tab($("#modalTabs a:first")[0]).show();
  });

  function updateModalTabsState() {
    const mode = $("#selectModal").data("mode");
    const $modal = $("#selectModal");

    if (mode === "specs") {
      $("#modalTabs a").removeClass("disabled").attr("aria-disabled", "false");

      // Hide Choose buttons
      $modal.addClass("specs-mode");

      // ?? CHANGE MODAL TITLE
      $modal.find(".modal-title").text("Maintenance");
    } else {
      $("#modalTabs a").addClass("disabled").attr("aria-disabled", "true");

      $modal.removeClass("specs-mode");

      // Restore default title
      $modal.find(".modal-title").text("Select Item");
    }
  }
});
