$(function () {
  console.log("Summary page loaded.");

  function fetchSummaryData() {
    window.ajax.post(
      "summary/summaryRetrieve.php",
      { action: "getSummaryData" },
      function (response) {
        const data = Array.isArray(response.data) ? response.data : [];

        const tableData = data.map((summary, index) => [
          index + 1,
          summary.empid || "-",
          summary.employee || "-",
          summary.position || "-",
          summary.department || "-",
          summary.location || "-",
          `<button class="view-employee-btn px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-sm"
                   data-employee="${summary.employee}" data-empid="${summary.empid}">
             View
           </button>`,
        ]);

        $("#summaryTable").DataTable({
          data: tableData,
          pageLength: 10,
          lengthMenu: [5, 10, 25, 50],
          responsive: true,
          destroy: true,
          language: { emptyTable: "No assets found" },
        });
      },
      function () {
        console.error("AJAX error fetching summary data.");
      },
    );
  }

  fetchSummaryData();

  // Handle View button
  $(document).on("click", ".view-employee-btn", function () {
    const empid = $(this).data("empid");
    const employee = $(this).data("employee");

    // Show the modal
    $("#dataAssetModal").removeClass("hidden").addClass("flex");
    $("#dataAssetModalTitle").text(`Assets Assigned to ${employee}`);

    // Load both tables
    loadEmployeeAssets(empid);
    loadEmployeeLogs(employee);

    // Default to Assets tab
    $(".tab-panel").addClass("hidden");
    $("#tab-assets").removeClass("hidden");
    $(".tab-button")
      .removeClass("border-indigo-600 text-indigo-600 font-semibold")
      .addClass("border-transparent text-gray-500 font-medium");
    $(".tab-button[data-tab='assets']")
      .addClass("border-indigo-600 text-indigo-600 font-semibold")
      .removeClass("text-gray-500");
  });

  function loadEmployeeAssets(empid) {
    console.log("Loading assets for empid:", empid);
    window.ajax.post(
      "summary/summaryRetrieve.php",
      { action: "getEmployeeAssets", empid },
      function (res) {
        const assets = Array.isArray(res.data) ? res.data : [];
        const tbody = $("#modal-asset-list");

        // Destroy existing DataTable if it exists
        if ($.fn.DataTable.isDataTable("#modalAssetTable")) {
          $("#modalAssetTable").DataTable().destroy();
        }

        tbody.empty();

        if (!assets.length) {
          tbody.append(
            `<tr class="text-center text-gray-500"><td colspan="11" class="py-8">No assets assigned</td></tr>`,
          );
        } else {
          assets.forEach((a) => {
            console.log("Asset:", a);
            tbody.append(`
            <tr class="hover:bg-blue-50 cursor-pointer transition">
              <td>${a.details_id || "-"}</td>
              <td>${a.asset_tag || "-"}</td>
              <td>${a.hostname || "-"}</td>
              <td>${a.brand || "-"}</td>
              <td>${a.model || "-"}</td>
              <td>${a.device_type || "-"}</td>
              <td>${a.status || "-"}</td>
              <td>${a.device_age || "-"}</td>
              <td>${a.warranty_status || "-"}</td>
            </tr>
          `);
          });
        }

        // Initialize DataTable
        $("#modalAssetTable").DataTable({
          pageLength: 5,
          lengthMenu: [5, 10, 25, 50],
          responsive: true,
          destroy: true,
          language: { emptyTable: "No assets assigned" },
        });
      },
    );
  }

  function loadEmployeeLogs(employee) {
    console.log("Loading logs for employee:", employee);
    window.ajax.post(
      "summary/summaryRetrieve.php",
      { action: "getActivityLogsByEmployee", employee },
      function (res) {
        const logs = Array.isArray(res.data) ? res.data : [];
        const tableId = "#modalLogTable";

        // Destroy existing DataTable if initialized
        if ($.fn.DataTable.isDataTable(tableId)) {
          $(tableId).DataTable().clear().destroy();
        }

        // Prepare DataTable data
        const tableData = logs.length
          ? logs.map((log) => [
              log.id || "-",
              log.assigned_name || "-",
              log.asset_tag || "-",
              log.brand || "-",
              log.type_name || "-",
              log.activity_logs || "-",
              log.changed_at
                ? new Date(log.changed_at).toLocaleString("en-US", {
                    year: "numeric",
                    month: "short",
                    day: "2-digit",
                    hour: "2-digit",
                    minute: "2-digit",
                    second: "2-digit",
                    hour12: true,
                  })
                : "-",
            ])
          : [];

        // Initialize DataTable
        $(tableId).DataTable({
          destroy: true,
          data: tableData,
          columns: [
            { title: "#" },
            { title: "Employee" },
            { title: "Asset Tag" },
            { title: "Brand" },
            { title: "Type" },
            { title: "Activity", orderable: false },
            { title: "Changed At" },
          ],
          paging: true,
          searching: true,
          ordering: true,
          order: [[6, "desc"]],
          pageLength: 10,
          lengthChange: false,
          language: {
            emptyTable: "No activity logs found",
          },
        });
      },
    );
  }

  // Optional: Tab switching logic
  $(".tab-button").click(function () {
    const tab = $(this).data("tab");
    $(".tab-panel").addClass("hidden");
    $(`#tab-${tab}`).removeClass("hidden");

    $(".tab-button")
      .removeClass("text-indigo-600 border-indigo-600")
      .addClass("text-gray-500 border-transparent");
    $(this)
      .addClass("text-indigo-600 border-indigo-600")
      .removeClass("text-gray-500 border-transparent");
  });

  // Close modal
  $("#closeModal").click(function () {
    $("#dataAssetModal").removeClass("flex").addClass("hidden");
    $("#modal-asset-list, #modal-log-list").empty();
  });

  // Tab Switching
  $(document).on("click", ".tab-button", function () {
    const tab = $(this).data("tab");
    $(".tab-panel").addClass("hidden");
    $(`#tab-${tab}`).removeClass("hidden");

    $(".tab-button")
      .removeClass("border-indigo-600 text-indigo-600 font-semibold")
      .addClass("border-transparent text-gray-500 font-medium");
    $(this)
      .addClass("border-indigo-600 text-indigo-600 font-semibold")
      .removeClass("text-gray-500");
  });
});
