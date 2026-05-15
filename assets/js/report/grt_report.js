$(function () {
  flatpickr(".flatpickr", { dateFormat: "Y-m-d", allowInput: true });

  window.loadCount = function () {
    window.ajax.post(
      "report/grt_report.php",
      { action: "getDashboardStats" },
      function (res) {
        if (res.status_code === 200) {
          $("#totalReports").text(res.data.total_reports);
          $("#thisMonthReports").text(res.data.this_month);
        }
      },
    );
  };

  window.loadCount();

  // SEARCH REPORTS
  $(document).on("input", "#searchReports", function () {
    const query = $(this).val().trim().toLowerCase();

    $("#reportsGrid > div").each(function () {
      const title = ($(this).data("title") || "").toString().toLowerCase();
      const assignedTo = ($(this).data("assigned_to") || "")
        .toString()
        .toLowerCase();
      const category = ($(this).data("category") || "")
        .toString()
        .toLowerCase();

      const matches =
        title.includes(query) ||
        assignedTo.includes(query) ||
        category.includes(query);

      if (matches) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });

    // Show empty state if nothing matches
    const visibleCount = $("#reportsGrid > div:visible").length;
    $("#searchEmptyState").remove();

    if (visibleCount === 0 && query !== "") {
      $("#reportsGrid").after(`
      <div id="searchEmptyState" class="text-center py-8 text-gray-400">
        <i class="bi bi-search text-2xl mb-2 block"></i>
        <p class="text-sm">No reports matched "<strong>${query}</strong>"</p>
      </div>
    `);
    }
  });
  clearSearch();
  // CLEAR SEARCH when new report is generated or history loads
  function clearSearch() {
    $("#searchReports").val("");
    $("#reportsGrid > div").show();
    $("#searchEmptyState").remove();
  }

  $(document).ready(function () {
    let $reportType = $("#reportType");
    let $reportCategory = $("#reportCategory");

    // Store all categories initially
    let allCategories = $reportCategory.find("option").clone();

    // Disable category until type is selected
    $reportCategory.prop("disabled", true);

    $reportType.on("change", function () {
      let selectedType = $(this).val();

      // Clear current options
      $reportCategory.empty();

      if (selectedType) {
        // Enable category now that type is selected
        $reportCategory.prop("disabled", false);

        if (selectedType === "accountability") {
          // Only show hardware, software, peripherals
          allCategories.each(function () {
            let val = $(this).val();
            if (
              val === "" ||
              val === "hardware" ||
              val === "software" ||
              val === "peripherals"
            ) {
              $reportCategory.append($(this).clone());
            }
          });
        } else if (selectedType === "list") {
          // Show all categories
          allCategories.each(function () {
            $reportCategory.append($(this).clone());
          });
        } else {
          // Default: show all categories
          allCategories.each(function () {
            $reportCategory.append($(this).clone());
          });
        }
      } else {
        // No type selected ? disable category
        $reportCategory.prop("disabled", true);
        allCategories.each(function () {
          $reportCategory.append($(this).clone());
        });
      }

      // Reset category selection on change
      $reportCategory.val("");
    });

    // Trigger change on page load if report type is preselected
    $reportType.trigger("change");
  });

  // OPEN MODAL
  $("#btnCreateReport").on("click", function () {
    $("#createReportModal").removeClass("hidden").addClass("flex");
  });

  // CLOSE MODAL
  $(".closeModal").on("click", function () {
    $("#createReportModal").addClass("hidden").removeClass("flex");
  });

  $("#createReportModal").on("click", function (e) {
    if (e.target.id === "createReportModal") {
      $(this).addClass("hidden").removeClass("flex");
    }
  });

  // SUBMIT REPORT
  $("#submitReportBtn").on("click", function () {
    let $btn = $(this);
    let assetTag = $("#assetTag_optional").val().trim();
    let category = $("#reportCategory").val();
    let reportType = $("#reportType").val();
    let fromDate = $("#reportFrom").val();
    let toDate = $("#reportTo").val();

    if (!category || !reportType) {
      NotificationManager.info(
        "Please fill all required fields to generate report",
      );
      return;
    }

    $btn.prop("disabled", true).text("Checking existing reports...");

    NotificationManager.loading(
      "Checking report history...",
      new Promise((resolve, reject) => {
        window.ajax.post(
          "report/grt_report.php",
          { action: "getReportHistory" },
          function (historyResponse) {
            if (historyResponse.status_code === 200) {
              resolve(historyResponse);
              window.loadCount();
            } else {
              reject(new Error("Failed to check report history"));
            }
          },
          function () {
            reject(new Error("AJAX error while checking history"));
          },
        );
      }),
      {
        successMessage: null,
        errorMessage: "Failed to check report history",
      },
    )
      .then((historyResponse) => {
        const normalize = (v) => (v ?? "").toString().trim().toLowerCase();

        const exists = historyResponse.data.find((r) => {
          const matchCategory = normalize(r.category) === normalize(category);
          const matchType = normalize(r.report_type) === normalize(reportType);
          const matchFrom = normalize(r.from_date) === normalize(fromDate);
          const matchTo = normalize(r.to_date) === normalize(toDate);
          const matchTitle =
            normalize(r.title) === normalize($("#reportTitle").val()); // ?? ADD THIS

          let matchAsset = true;
          if (reportType === "accountability") {
            matchAsset = normalize(r.optional) === normalize(assetTag); // ?? use optional (from DB)
          }

          return (
            matchCategory &&
            matchType &&
            matchFrom &&
            matchTo &&
            matchTitle && // ?? include title
            matchAsset
          );
        });

        if (exists) {
          NotificationManager.info("Report already exists. Loading it now.");
          loadReportHistory();
          $("#createReportModal").addClass("hidden").removeClass("flex");
          resetBtn();
          return;
        }

        generateNewReport();
      })
      .catch(() => {
        resetBtn();
      });

    // GENERATE REPORT
    function generateNewReport() {
      $btn.prop("disabled", true).text("Generating...");

      window.ajax.post(
        "report/grt_report.php",
        {
          action: "generateReport",
          category,
          report_type: reportType,
          asset_tag: assetTag,
          from_date: fromDate,
          to_date: toDate,
        },
        function (response) {
          if (response.status_code !== 200) {
            NotificationManager.error(
              response.status_msg || "Failed to generate report",
            );
            resetBtn();
            return;
          }

          // ? PREVENT CARD RENDERING IF NO DATA
          // ? PREVENT CARD RENDERING IF NO DATA
          if (!response.data || response.data.length === 0) {
            NotificationManager.warning(
              `No ${category} assets found between ${fromDate} and ${toDate}. Try adjusting your date range.`,
            );
            resetBtn();
            return;
          }

          $("#reportsGrid").empty();

          // LIST REPORTS
          if (reportType === "list") {
            // HARDWARE / SOFTWARE / PERIPHERALS (SUMMARY – 1 CARD)
            if (["hardware", "software", "peripherals"].includes(category)) {
              const report = response.data[0] || {};
              const reportId = "report-" + Date.now();
              const title =
                report.category_name?.toUpperCase() || category.toUpperCase();
              const subtitle = `${report.total_assets || 0} assets • list`;

              renderListCard(reportId, title, subtitle, {
                category: category,
                reportType: reportType,
                assetTag: assetTag,
                assigned_to: "",
                fromDate: fromDate,
                toDate: toDate,
              });
            }
            // LICENSES / WARRANTIES / UPGRADES (LIST BUT COUNTED – 1 CARD)
            else if (
              ["licenses", "warranties", "upgrades"].includes(category)
            ) {
              const reportId = "report-" + Date.now();
              const count = response.data.length;

              let subtitle = "";
              if (category === "licenses")
                subtitle = `${count} software licenses • list`;
              if (category === "warranties")
                subtitle = `${count} warranty records • list`;
              if (category === "upgrades")
                subtitle = `${count} upgrade records • list`;

              renderListCard(reportId, category.toUpperCase(), subtitle, {
                category: category,
                reportType: reportType,
                assetTag: assetTag,
                assigned_to: "",
                fromDate: fromDate,
                toDate: toDate,
              });
            }
            // STATUSES (deployed, spare, borrowed, reserved, retired)
            else if (
              ["deployed", "spare", "borrowed", "reserved", "retired"].includes(
                category,
              )
            ) {
              const reportId = "report-" + Date.now();
              const count = response.data.length;

              const subtitle = `${count} assets • status: ${category.toUpperCase()}`;

              renderListCard(reportId, category.toUpperCase(), subtitle, {
                category: category,
                reportType: reportType,
                assetTag: assetTag,
                assigned_to: "",
                fromDate: fromDate,
                toDate: toDate,
              });
            }
          }
          // ACCOUNTABILITY (PER RECORD)
          else {
            response.data.forEach((row, index) => {
              const reportId = "report-" + Date.now() + "-" + index;
              const title = row.asset_tag || "-";
              const subtitle = row.assigned_to || "-";

              renderAccountabilityCard(reportId, title, subtitle, {
                category: category,
                assetTag: row.asset_tag || assetTag,
                assigned_to: row.assigned_to || "",
                fromDate: fromDate,
                toDate: toDate,
                // ? Add these fields from the response row
                type_name: row.type_name || "",
                brand: row.brand || "",
                model: row.model || "",
                serial_number: row.serial_number || "",
                status: row.status || "",
                value: row.value || "",
                location: row.location || "",
              });
            });
          }

          // RESET
          $(
            "#assetTag_optional, #reportCategory, #reportType, #reportFrom, #reportTo",
          ).val("");
          $("#createReportModal").addClass("hidden").removeClass("flex");
          resetBtn();
          loadReportHistory(true);
        },
        function (xhr, status, error) {
          NotificationManager.error("AJAX Error: " + error);
          resetBtn();
        },
      );
    }

    function resetBtn() {
      $btn.prop("disabled", false).text("Generate Report");
    }
  });

  // CARD RENDER HELPERS
  function renderListCard(reportId, title, subtitle, meta = {}) {
    const {
      category = "",
      reportType = "list",
      assetTag = "",
      assigned_to = "",
      fromDate = "",
      toDate = "",
    } = meta;

    const card = `
<div id="${reportId}"
  class="bg-white rounded-md border border-gray-200 shadow-sm hover:shadow transition-all min-h-[90px] w-full"
  data-category="${category}"
  data-reporttype="${reportType}"
  data-assettag_optional="${assetTag}"
  data-assigned_to="${assigned_to}"
  data-fromdate="${fromDate}"
  data-todate="${toDate}"
  data-title="${title}"
>
  <div class="p-4 flex items-center gap-3">
    <div class="w-9 h-9 bg-green-50 rounded-md flex items-center justify-center">
      <i class="bi bi-file-earmark-text text-green-600"></i>
    </div>

    <div class="flex-1 min-w-0">
      <h3 class="text-sm font-semibold text-gray-900">${title}</h3>
      <p class="text-xs text-gray-500">${subtitle}</p>
    </div>

    <span class="status-badge flex items-center gap-1 px-2 py-0.5 text-[10px] font-medium bg-blue-100 text-blue-800 rounded-full">
      <span class="spinner w-3 h-3 border-2 border-blue-400 border-t-transparent rounded-full animate-spin"></span>
      Generating
    </span>
  </div>

  <div class="footer-actions flex items-center gap-2 px-4 py-2 border-t border-gray-100 opacity-40 pointer-events-none">
    <button class="viewReportBtn p-1 text-orange-400 text-sm hover:text-orange-700"
            data-reportid="${reportId}"
            data-type_name="${type_name}"
            data-brand="${brand}"
            data-model="${model}"
            data-serial_number="${serial_number}"
            data-status="${status}"
            data-value="${value}"
            data-location="${location}">
      <i class="bi bi-eye"></i> View
    </button>
    <button class="downloadReportBtn p-1 text-green-400 text-sm" data-reportid="${reportId}">
      <i class="bi bi-download"></i> Download
    </button>
    <button class="removeReportBtn p-1 text-red-500 text-sm" data-reportid="${reportId}">
  <i class="bi bi-trash"></i> Remove
</button>
  </div>
</div>`;

    $("#reportsGrid").prepend(card);

    setTimeout(() => {
      const el = $("#" + reportId);
      el.find(".status-badge")
        .removeClass("bg-blue-100 text-blue-800")
        .addClass("bg-green-100 text-green-800")
        .text("Ready");
      el.find(".footer-actions").removeClass("opacity-40 pointer-events-none");
    }, 1500);
  }

  function renderAccountabilityCard(reportId, title, subtitle, meta = {}) {
    const {
      category = "",
      assetTag = "",
      assigned_to = "",
      fromDate = "",
      toDate = "",
      type_name = "",
      brand = "",
      model = "",
      serial_number = "",
      status = "",
      value = "",
      location = "",
    } = meta;

    const card = `
<div id="${reportId}"
  class="bg-white rounded-md border border-gray-200 shadow-sm hover:shadow transition-all min-h-[110px] w-full"
  data-category="${category}"
  data-reporttype="accountability"
  data-assettag_optional="${assetTag}"
  data-assigned_to="${assigned_to}"
  data-fromdate="${fromDate}"
  data-todate="${toDate}"
  data-title="${title}"
>
  <div class="p-4 flex items-center gap-3">
    <div class="w-9 h-9 bg-blue-50 rounded-md flex items-center justify-center">
      <i class="bi bi-file-earmark-text text-blue-600"></i>
    </div>

    <div class="flex-1 min-w-0">
      <h3 class="text-sm font-semibold text-gray-900">${title}</h3>
      <p class="text-xs text-gray-500">${subtitle} • accountability</p>
    </div>

    <span class="status-badge flex items-center gap-1 px-2 py-0.5 text-[10px] font-medium bg-blue-100 text-blue-800 rounded-full">
      <span class="spinner w-3 h-3 border-2 border-blue-400 border-t-transparent rounded-full animate-spin"></span>
      Generating
    </span>
  </div>

  <div class="footer-actions flex items-center gap-2 px-4 py-2 border-t border-gray-100 opacity-40 pointer-events-none">
    <button class="viewReportBtn p-1 text-orange-400 text-sm hover:text-orange-700"
            data-reportid="${reportId}"
            data-type_name="${type_name}"
            data-brand="${brand}"
            data-model="${model}"
            data-serial_number="${serial_number}"
            data-status="${status}"
            data-value="${value}"
            data-location="${location}">
      <i class="bi bi-eye"></i> View
    </button>
    <button class="downloadReportBtn p-1 text-green-400 text-sm" data-reportid="${reportId}">
      <i class="bi bi-download"></i> Download
    </button>
    <button class="removeReportBtn p-1 text-red-500 text-sm" data-reportid="${reportId}">
      <i class="bi bi-trash"></i> Remove
    </button>
  </div>
</div>`;

    $("#reportsGrid").prepend(card);

    setTimeout(() => {
      const el = $("#" + reportId);
      el.find(".status-badge")
        .removeClass("bg-blue-100 text-blue-800")
        .addClass("bg-green-100 text-green-800")
        .text("Ready");
      el.find(".footer-actions").removeClass("opacity-40 pointer-events-none");
    }, 1500);
  }

  $(document).on("click", ".removeReportBtn", function () {
    const reportId = $(this).data("reportid");

    $("#" + reportId).fadeOut(300, function () {
      $(this).remove();
    });

    NotificationManager.success("Report card removed: " + reportId);
  });

  $(document).on("click", ".downloadReportBtn", function () {
    let $btn = $(this);
    let reportId = $btn.data("reportid");
    let $reportCard = $(`#${reportId}`);

    let reportType = $reportCard.data("reporttype") || "";
    let category = $reportCard.data("category") || "";
    let assetTag = $reportCard.data("assettag_optional") || "";
    let assigned_to = $reportCard.data("assigned_to") || "";
    let fromDate = $reportCard.data("fromdate") || "";
    let toDate = $reportCard.data("todate") || "";
    let title = $reportCard.data("title") || "";

    console.log("Sending:", {
      reportType,
      category,
      assetTag,
      assigned_to,
      fromDate,
      toDate,
      title,
    });

    function triggerDownload() {
      let actionUrl = "";

      if (reportType === "list") {
        actionUrl = "backend/report/generate_excel_list_report.php";
      } else if (reportType === "accountability") {
        actionUrl = "backend/report/generate_excel_accountability.php";
      }

      if (!actionUrl) return;

      let form = $("<form>", {
        method: "POST",
        action: actionUrl,
      });

      form.append(
        $("<input>", {
          type: "hidden",
          name: "report_type",
          value: reportType,
        }),
      );
      form.append(
        $("<input>", { type: "hidden", name: "category", value: category }),
      );
      form.append(
        $("<input>", { type: "hidden", name: "asset_tag", value: assetTag }),
      );
      form.append(
        $("<input>", {
          type: "hidden",
          name: "assigned_to",
          value: assigned_to,
        }),
      );
      form.append(
        $("<input>", { type: "hidden", name: "from_date", value: fromDate }),
      );
      form.append(
        $("<input>", { type: "hidden", name: "to_date", value: toDate }),
      );
      form.append(
        $("<input>", { type: "hidden", name: "title", value: title }),
      );

      $("body").append(form);
      form.submit();
      form.remove();
    }

    // LIST ? DIRECT DOWNLOAD
    if (reportType === "list") {
      triggerDownload();
      return;
    }

    // ACCOUNTABILITY ? SAVE FIRST
    window.ajax.post(
      "report/grt_report.php",
      {
        action: "saveReportHistory",
        category: category,
        report_type: reportType,
        asset_tag: assetTag,
        assigned_to: assigned_to,
        from_date: fromDate,
        to_date: toDate,
        title: title,
      },
      function (response) {
        console.log("Response:", response);

        if (response.status_code !== 200) {
          NotificationManager.warning(response.status_msg || "Failed to save");
        }

        window.loadCount();
        triggerDownload();
      },
      function (err) {
        console.error("AJAX ERROR:", err);
        NotificationManager.warning("Failed to save report history");
        triggerDownload();
      },
    );
  });

  // Load report history function
  function loadReportHistory(append = false) {
    window.ajax.post(
      "report/grt_report.php",
      { action: "getReportHistory" },
      function (response) {
        if (response.status_code === 200) {
          if (!append) {
            $("#reportsGrid").empty();
          }
          response.data.forEach((report, index) => {
            let reportId = "history-" + (report.id || index);

            let title = report.title || "-";
            let subtitle = "";

            if (report.report_type === "list") {
              let breakdownHtml = "";

              if (report.breakdown && report.breakdown.length > 0) {
                breakdownHtml =
                  '<ul class="mt-1 text-xs text-gray-600 list-disc pl-4 space-y-0.5">' +
                  report.breakdown
                    .map((item) => `<li>${item.type_name} (${item.total})</li>`)
                    .join("") +
                  "</ul>";
              }

              subtitle = `
    <span class="text-xs text-gray-500">${report.report_type} • asset</span>
    ${breakdownHtml}
  `;
            } else {
              subtitle = `${report.assigned_to || "-"} • ${
                report.report_type || "-"
              }`;
            }

            let assigned_to = report.assigned_to || "-";
            let fromDate = report.from_date || "";
            let toDate = report.to_date || "";
            let assetTag = report.optional || "";
            let category = report.category || "";
            let generated_at = report.created_at || "";
            let type_name = report.type_name || "";
            let brand = report.brand || "";
            let model = report.model || "";
            let serial_number = report.serial_number || "";
            let status = report.status || "";
            let value = report.value || "";
            let location = report.location || "";

            let card = `
<div id="${reportId}"
     class="bg-white rounded-md border border-gray-200 shadow-sm hover:shadow transition-all w-full
            flex flex-col sm:flex-row sm:items-center sm:justify-between p-4 gap-3"
     data-category="${category}"
     data-reporttype="${report.report_type || ""}"
     data-assettag_optional="${assetTag}"
     data-assigned_to="${assigned_to}"
     data-fromdate="${fromDate}"
     data-todate="${toDate}"
     data-title="${title}">

  <div class="flex items-center gap-3 flex-1 min-w-0">
    <div class="w-9 h-9 bg-gray-50 rounded-md flex items-center justify-center flex-shrink-0">
      <i class="bi bi-clock-history text-gray-600 text-lg"></i>
    </div>

    <div class="flex-1 min-w-0">
      <h3 class="text-sm font-semibold text-gray-900 truncate">
        ${title}
      </h3>

      <div class="text-xs text-gray-500 truncate sm:whitespace-normal">
        ${subtitle}
      </div>

      <div class="text-xs text-gray-500 truncate sm:whitespace-normal">
        ${window.formatDateTime(generated_at)}
      </div>
    </div>
  </div>

  <span class="status-badge flex items-center px-2 py-0.5 text-[10px] font-medium
               bg-green-100 text-green-800 rounded-full flex-shrink-0">
    Generated
  </span>

  <div class="footer-actions flex items-center gap-2 flex-wrap sm:flex-nowrap">
    <button class="viewReportBtn p-1 text-orange-400 text-sm hover:text-orange-700"
            data-reportid="${reportId}"
            data-type_name="${type_name}"
            data-brand="${brand}"
            data-model="${model}"
            data-serial_number="${serial_number}"
            data-status="${status}"
            data-value="${value}"
            data-location="${location}">
      <i class="bi bi-eye"></i> View
    </button>

    <button class="downloadReportBtn p-1 text-green-400 text-sm hover:text-gray-700"
            data-reportid="${reportId}">
      <i class="bi bi-download"></i> Download
    </button>

    <button class="deleteReportBtn p-1 text-red-400 text-sm hover:text-red-700"
            data-reportid="${reportId}">
      <i class="bi bi-trash"></i> Delete
    </button>
  </div>
</div>
`;

            if (append) {
              $("#reportsGrid").append(card);
            } else {
              $("#reportsGrid").prepend(card);
            }
            window.loadCount();
          });
        } else {
          NotificationManager.error("Failed to load report history");
        }
      },
    );
  }

  const formatValue = (val) => {
    if (!val) return "-"; // fallback if empty
    // Convert to number safely
    const number = Number(val);
    if (isNaN(number)) return val; // fallback if not a number
    // Format as currency, e.g., 1234567 => 1,234,567.00
    return number.toLocaleString(undefined, {
      style: "currency",
      currency: "PHP",
    });
  };

  $(document).on("click", ".viewReportBtn", function () {
    const reportId = $(this).data("reportid");
    const typeName = $(this).data("type_name") || "Report";
    const brand = $(this).data("brand") || "";
    const model = $(this).data("model") || "";
    const serialNumber = $(this).data("serial_number") || "";
    const status = $(this).data("status") || "";
    const value = $(this).data("value") || "";
    const location = $(this).data("location") || "";
    const $card = $("#" + reportId);

    if (!$card.length) return;

    const reportType = $card.data("reporttype");

    // ? Block non-accountability previews
    if (reportType !== "accountability") {
      NotificationManager.info(
        "Preview is only available for accountability reports",
      );
      return;
    }

    // Escape HTML to prevent XSS
    const escapeHtml = (str = "") =>
      String(str).replace(
        /[&<>"']/g,
        (s) =>
          ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;",
          })[s],
      );

    const assigned_to = escapeHtml($card.data("assigned_to") || "-");
    const category = escapeHtml($card.data("category") || "-");
    const fromDate = $card.data("fromdate") || "";
    const toDate = $card.data("todate") || "";
    const title = escapeHtml($card.data("title") || "-");

    const html = `
    <div class="p-4 space-y-4 text-sm text-gray-700 max-w-md w-full mx-auto bg-white shadow-lg rounded-lg">
      <h2 class="text-lg font-bold text-gray-900 border-b pb-2">Asset Details</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Asset tag</span>
          <span class="text-gray-700 font-semibold">${title}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Employee</span>
          <span class="text-gray-700">${assigned_to}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Category</span>
          <span class="text-gray-700 capitalize">${category}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Device</span>
          <span class="text-gray-700">${typeName}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Brand</span>
          <span class="text-gray-700">${brand}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Model</span>
          <span class="text-gray-700">${model}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Serial Number</span>
          <span class="text-gray-700">${serialNumber}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Status</span>
          <span class="text-gray-700">${status}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Location</span>
          <span class="text-gray-700">${location}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">Value</span>
          <span class="text-gray-700">${formatValue(value)}</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">From</span>
          <span class="text-gray-700">${
            fromDate ? window.formatDateTime(fromDate) : "-"
          }</span>
        </div>

        <div class="flex flex-col">
          <span class="font-medium text-gray-900">To</span>
          <span class="text-gray-700">${
            toDate ? window.formatDateTime(toDate) : "-"
          }</span>
        </div>
      </div>

      <div class="pt-3 border-t text-xs text-gray-500">
        This preview shows accountability details for the selected asset.
      </div>
    </div>
  `;

    $("#reportPreviewContent").html(html);
    $("#reportPreviewModal").removeClass("hidden").addClass("flex");
  });

  $(document).on(
    "click",
    "#closeReportPreview, #closeReportPreviewFooter",
    function () {
      $("#reportPreviewModal").addClass("hidden").removeClass("flex");
      $("#reportPreviewContent").empty();
    },
  );

  // DELETE REPORT
  $(document).on("click", ".deleteReportBtn", async function () {
    let $btn = $(this);
    let reportId = $btn.data("reportid");
    let $reportCard = $(`#${reportId}`);

    // Only allow deletion of history reports (not newly generated ones)
    if (!reportId.startsWith("history-")) {
      NotificationManager.warning("Only saved reports can be deleted");
      return;
    }

    // Mark this function as async to use await
    try {
      const confirmed = await NotificationManager.confirm(
        "Delete this record? This action cannot be undone.",
        {
          type: "warning",
          confirmLabel: "Delete",
          cancelLabel: "Cancel",
        },
      );

      if (!confirmed) return;

      // Extract the actual database ID from the reportId (e.g., "history-123" -> "123")
      let dbId = reportId.replace("history-", "");

      $btn.prop("disabled", true);

      window.ajax.post(
        "report/grt_report.php",
        {
          action: "deleteReportHistory",
          id: dbId,
        },
        function (response) {
          if (response.status_code === 200) {
            NotificationManager.success("Report deleted successfully");
            window.loadCount();
            // Remove the card from UI with animation
            $reportCard.fadeOut(300, function () {
              $(this).remove();
            });
          } else {
            NotificationManager.error(
              response.status_msg || "Failed to delete report",
            );
            $btn.prop("disabled", false);
          }
        },
        function () {
          NotificationManager.error("Failed to delete report");
          $btn.prop("disabled", false);
        },
      );
    } catch (error) {
      console.error("Error with deletion confirmation:", error);
    }
  });

  // Load history on page load
  $(document).ready(() => {
    loadReportHistory();
  });
});
