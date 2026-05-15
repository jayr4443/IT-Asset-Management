$(function () {
  // console.log("Dashboard JS Loaded");
  let selectedMonthlyYear = new Date().getFullYear();

  let assetConditionChart = null;
  let assetStatusChart = null;
  let assetValueChartYearly = null;
  let assetValueChartMonthly = null;
  let topLocationsChart = null;
  let categoriesChart = null;

  function analyticsRetrieve(year = selectedMonthlyYear) {
    window.ajax.post(
      "analytics/analyticsCount.php",
      { action: "analyticsCountsRetrieve", year: year },
      function (response) {
        // Parse response safely
        if (typeof response === "string") {
          try {
            response = JSON.parse(response);
          } catch (e) {
            console.error("Invalid JSON:", e);
            NotificationManager.error("Invalid server response");
            return;
          }
        }

        if (response.status_code !== 200) {
          NotificationManager.error("Failed: " + response.status_msg);
          return;
        }

        const data = response.data || {};

        // ======================
        // Top Stats
        // ======================
        $("#utilizationRate").text((data.utilization_rate ?? 0) + "%");
        $("#totalAssets").text(data.total_assets ?? 0);
        $("#growthRate").text((data.growth_rate ?? 0) + "%");
        $("#categoriesCount").text(data.total_categories ?? 0);
        // Device Age Distribution
        if (data.device_age_distribution)
          renderDeviceAgeChart(data.device_age_distribution);

        // End-of-Life Assets Table
        if (data.end_of_life_assets)
          renderEndOfLifeTable(data.end_of_life_assets);
        // ======================
        // Maintenance Overview
        // ======================
        $("#currentMaintenanceRate").text(
          (data.current_maintenance_rate ?? 0) + "%",
        );
        $("#deployed").text(data.deployed ?? 0);
        $("#reserved").text(data.reserved ?? 0);
        $("#availableAssets").text(data.available ?? 0);
        $("#retiredAssets").text(data.retired ?? 0);

        // ======================
        // Asset Condition Chart
        // ======================

        // const conditionCanvas = document.getElementById("assetConditionChart");

        // if (conditionCanvas) {
        //   if (assetConditionChart) assetConditionChart.destroy();

        //   const labels = ["Brand New", "Operational", "Existing", "Unused"];
        //   const rawData = [
        //     data.brand_new ?? 0,
        //     data.operational ?? 0,
        //     data.existing ?? 0,
        //     data.unused ?? 0,
        //   ];

        //   const MIN_SLICE = 5;
        //   const displayData = rawData.map((v) =>
        //     v > 0 && v < MIN_SLICE ? MIN_SLICE : v,
        //   );
        //   const offsets = rawData.map((v) => (v > 0 && v < MIN_SLICE ? 10 : 0));

        //   assetConditionChart = new Chart(conditionCanvas, {
        //     type: "doughnut",
        //     data: {
        //       labels,
        //       datasets: [
        //         {
        //           data: displayData,
        //           backgroundColor: ["#3b82f6", "#22c55e", "#facc15", "#ef4444"],
        //           borderColor: "#fff",
        //           borderWidth: 2,
        //           offset: offsets,
        //         },
        //       ],
        //     },
        //     options: {
        //       responsive: true,
        //       maintainAspectRatio: false,
        //       plugins: {
        //         legend: {
        //           position: "bottom",
        //           labels: {
        //             boxWidth: 20,
        //             padding: 15,
        //             font: { size: 14 },
        //           },
        //         },
        //         datalabels: {
        //           color: "#fff",
        //           font: { weight: "bold", size: 14 },
        //           formatter: (value, ctx) =>
        //             rawData[ctx.dataIndex] > 0 ? rawData[ctx.dataIndex] : "",
        //         },
        //       },
        //     },
        //     plugins: [ChartDataLabels],
        //   });
        // }

        // ======================
        // Asset Status Chart
        // ======================
        const statusCanvas = document.getElementById("assetStatusChart");
        if (statusCanvas) {
          if (assetStatusChart) assetStatusChart.destroy();

          assetStatusChart = new Chart(statusCanvas, {
            type: "bar",
            data: {
              labels: ["Reserved", "Deployed", "Spare", "Retired", "Borrowed"],
              datasets: [
                {
                  data: [
                    data.reserved ?? 0,
                    data.deployed ?? 0,
                    data.spare ?? 0,
                    data.retired ?? 0,
                    data.borrowed ?? 0,
                  ],
                  backgroundColor: [
                    "#3b82f6",
                    "#22c55e",
                    "#facc15",
                    "#ef4444",
                    "#8b5cf6",
                  ],
                },
              ],
            },
            options: {
              indexAxis: "y",
              responsive: true,
              maintainAspectRatio: false,
              plugins: { legend: { display: false } },
              scales: { x: { beginAtZero: true } },
            },
          });
        }

// // ======================
// // Populate Monthly Year Filter
// // ======================
// const yearSelect = document.getElementById("monthlyYearFilter");

// if (yearSelect && data.asset_values) {
//   yearSelect.innerHTML = "";

//   data.asset_values.forEach((v) => {
//     // 👇 Skip blank / null / undefined / empty string
//     if (!v.year || v.year === "" || v.year === null) return;

//     const opt = document.createElement("option");
//     opt.value = v.year;
//     opt.textContent = v.year;
//     yearSelect.appendChild(opt);
//   });

//   yearSelect.value = selectedMonthlyYear;
// }

// // ======================
// // Asset Value Chart (Yearly)
// // ======================
// const valueCanvas = document.getElementById("assetValueChartYearly");

// if (valueCanvas && data.asset_values) {
//   if (assetValueChartYearly) assetValueChartYearly.destroy();

//   // 👇 Replace 0 / null year with "No Date"
//   const years = data.asset_values.map((v) => {
//     const yearNumber = Number(v.year);
//     return !yearNumber || yearNumber === 0 ? "No set date" : yearNumber;
//   });

//   const rawValues = data.asset_values.map((v) => Number(v.total_value));

//   const currentYear = new Date().getFullYear();
//   const maxValue = Math.max(...rawValues);

//   // 👇 Force visual minimum bar height (ONLY for rendering)
//   const values = rawValues.map((v) =>
//     v > 0 && v < maxValue * 0.05 ? maxValue * 0.05 : v,
//   );

//   // 👇 Highlight rules (ignore No Date for current year match)
//   const barColors = data.asset_values.map((v) => {
//     const yearNumber = Number(v.year);

//     if (yearNumber && yearNumber === currentYear) return "#22c55e"; // current year

//     if (Number(v.total_value) === maxValue) return "#facc15"; // highest

//     return "#3b82f6";
//   });

//   assetValueChartYearly = new Chart(valueCanvas, {
//     type: "bar",
//     data: {
//       labels: years,
//       datasets: [
//         {
//           data: values,
//           backgroundColor: barColors,
//           borderRadius: 6,
//         },
//       ],
//     },
//     options: {
//       responsive: true,
//       maintainAspectRatio: false,
//       plugins: {
//         legend: { display: false },
//         tooltip: {
//           callbacks: {
//             // 👇 show REAL value, not scaled one
//             label: (ctx) => {
//               const realValue = rawValues[ctx.dataIndex];
//               return "₱ " + realValue.toLocaleString();
//             },
//           },
//         },
//       },
//       scales: {
//         y: {
//           beginAtZero: true,
//           grace: "10%",
//           ticks: {
//             callback: (v) => "₱" + v.toLocaleString(),
//           },
//         },
//       },
//     },
//   });
// }

// // ======================
// // Asset Value Chart (Monthly - Filtered + Highlighted)
// // ======================
// const monthlyCanvas = document.getElementById("assetValueChartMonthly");

// if (monthlyCanvas && data.asset_values_monthly) {
//   if (assetValueChartMonthly) assetValueChartMonthly.destroy();

//   const labels = data.asset_values_monthly.map(
//     (v) => v.month_label || "No set date",
//   );

//   const values = data.asset_values_monthly.map((v) => Number(v.total_value));

//   const maxValue = Math.max(...values);

//   const isCurrentYear =
//     Number(selectedMonthlyYear) === new Date().getFullYear();

//   const currentMonthIndex = new Date().getMonth();

//   const barColors = data.asset_values_monthly.map((v, index) => {
//     if (Number(v.total_value) === maxValue) return "#facc15"; // highest month

//     if (isCurrentYear && index === currentMonthIndex) return "#22c55e"; // current month

//     return "#3b82f6";
//   });

//   assetValueChartMonthly = new Chart(monthlyCanvas, {
//     type: "bar",
//     data: {
//       labels,
//       datasets: [
//         {
//           data: values,
//           backgroundColor: barColors,
//           borderRadius: 6,
//         },
//       ],
//     },
//     options: {
//       responsive: true,
//       maintainAspectRatio: false,
//       plugins: {
//         legend: { display: false },
//         tooltip: {
//           callbacks: {
//             label: (ctx) => "₱ " + ctx.parsed.y.toLocaleString(),
//           },
//         },
//       },
//       scales: {
//         y: {
//           beginAtZero: true,
//           ticks: {
//             callback: (v) => "₱" + v.toLocaleString(),
//           },
//         },
//       },
//     },
//   });
// }

        // // ======================
        // // Top Locations Chart
        // // ======================
        // const locCanvas = document.getElementById("topLocationsChart");
        // if (locCanvas && data.top_locations) {
        //   const labels = data.top_locations.map((l) => l.location);
        //   const values = data.top_locations.map((l) => l.total);

        //   if (topLocationsChart) topLocationsChart.destroy();

        //   topLocationsChart = new Chart(locCanvas, {
        //     type: "bar",
        //     data: {
        //       labels,
        //       datasets: [
        //         {
        //           label: "Assets",
        //           data: values,
        //           backgroundColor: "#3b82f6",
        //           borderRadius: 6,
        //         },
        //       ],
        //     },
        //     options: {
        //       responsive: true,
        //       maintainAspectRatio: false,
        //       plugins: { legend: { display: false } },
        //       scales: { y: { beginAtZero: true } },
        //     },
        //   });
        // }

        // ======================
        // Top Locations Display (Progress Bars)
        // ======================
        const topLocationsContainer =
          document.getElementById("topLocationsBars"); // a div container in HTML
        if (topLocationsContainer && data.top_locations) {
          // Clear any existing content
          topLocationsContainer.innerHTML = "";

          // Define a set of colors to cycle through
          const colors = [
            "#3b82f6",
            "#22c55e",
            "#facc15",
            "#a855f7",
            "#ec4899",
            "#14b8a6",
          ];

          // Find max value to calculate relative width
          const maxValue = Math.max(
            ...data.top_locations.map((l) => l.total),
            1,
          );

          data.top_locations.forEach((loc, index) => {
            const color = colors[index % colors.length];
            const widthPercent = Math.round((loc.total / maxValue) * 100);

            // Create container div for each location
            const div = document.createElement("div");
            div.className = "mb-3";

            div.innerHTML = `
      <div class="flex justify-between mb-1">
        <span class="text-sm font-medium text-gray-700">${loc.location}</span>
        <span class="text-sm font-medium text-gray-700">${loc.total} assets</span>
      </div>
      <div class="w-full bg-gray-200 h-3 rounded-full overflow-hidden">
        <div class="h-3 rounded-full" style="width: ${widthPercent}%; background-color: ${color};"></div>
      </div>
    `;

            topLocationsContainer.appendChild(div);
          });
        }

        // ======================
        // Categories Chart (Top 5)
        // ======================
        const catCanvas = document.getElementById("categoriesChart");
        if (catCanvas && data.categories) {
          const labels = data.categories.map((c) => c.category_name);
          const values = data.categories.map((c) => c.total);

          if (categoriesChart) categoriesChart.destroy();

          categoriesChart = new Chart(catCanvas, {
            type: "bar",
            data: {
              labels,
              datasets: [
                {
                  label: "Assets",
                  data: values,
                  backgroundColor: "#facc15",
                  borderRadius: 6,
                },
              ],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: { legend: { display: false } },
              scales: { y: { beginAtZero: true } },
            },
          });
        }
      },
      function (xhr, status, error) {
        console.error("AJAX STATUS:", status);
        console.error("AJAX ERROR:", error);
        console.error("SERVER RESPONSE:", xhr.responseText);
        NotificationManager.error("Server error occurred. Check console.");
      },
    );
  }
  $(document).on("change", "#monthlyYearFilter", function () {
    selectedMonthlyYear = parseInt(this.value);
    analyticsRetrieve(selectedMonthlyYear);
  });

  analyticsRetrieve();

  // ====== Device Age Distribution Chart ======
  let deviceAgeChart = null;

  function renderDeviceAgeChart(data) {
    const ctx = document.getElementById("deviceAgeChart");
    if (!ctx) return;

    if (deviceAgeChart) deviceAgeChart.destroy();

    const labels = data.map((d) => d.age_group);
    const rawValues = data.map((d) => Number(d.total_assets));

    // 🔹 Minimum visible height: 8% of max
    const maxValue = Math.max(...rawValues, 1);
    const MIN_PERCENT = 0.08;
    const displayValues = rawValues.map((v) =>
      v > 0 && v < maxValue * MIN_PERCENT ? maxValue * MIN_PERCENT : v,
    );

    deviceAgeChart = new Chart(ctx, {
      type: "bar",
      data: {
        labels,
        datasets: [
          {
            label: "Assets",
            data: displayValues,
            backgroundColor: ["#3b82f6", "#22c55e", "#facc15", "#ef4444"],
            borderRadius: 6,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: (ctx) => rawValues[ctx.dataIndex] + " assets", // show real value
            },
          },
        },
        scales: {
          y: {
            beginAtZero: true,
          },
        },
      },
    });
  }

  function renderEndOfLifeTable(data) {
    const tbody = document.getElementById("endOfLifeTbody");

    // ✅ Page does not have this table — exit quietly
    if (!tbody) {
      return;
    }

    tbody.innerHTML = "";

    if (!Array.isArray(data) || data.length === 0) return;

    data
      .sort((a, b) => b.asset_age_years - a.asset_age_years)
      .forEach((asset) => {
        const statusClass =
          asset.lifecycle_status === "Near End-of-Life"
            ? "text-red-600 font-bold"
            : "text-gray-700";

        tbody.insertAdjacentHTML(
          "beforeend",
          `
        <tr>
          <td class="px-4 py-2">${asset.details_id || "-"}</td>
          <td class="px-4 py-2">${asset.asset_tag || "-"}</td>
          <td class="px-4 py-2">${asset.category_name || "-"}</td>
          <td class="px-4 py-2">${asset.type_name || "-"}</td>
          <td class="px-4 py-2">${asset.brand || "-"}</td>
          <td class="px-4 py-2">${asset.model || "-"}</td>
          <td class="px-4 py-2">${asset.purchase_date || "-"}</td>
          <td class="px-4 py-2">${asset.asset_age_years || "-"}</td>
          <td class="px-4 py-2 ${statusClass} || "-"">
            ${asset.lifecycle_status || "-"}
          </td>
        </tr>
        `,
        );
      });

    initializeDataTable();
  }

  function initializeDataTable() {
    // Destroy existing instance if present
    if ($.fn.DataTable.isDataTable("#endOfLifeTable")) {
      $("#endOfLifeTable").DataTable().destroy();
    }

    // Initialize DataTable with options
    $("#endOfLifeTable").DataTable({
      paging: true,
      pageLength: 10,
      lengthMenu: [5, 10, 20, 50],
      searching: true,
      ordering: true,
      order: [[4, "desc"]], // Default sort by Age (Years) descending
      columnDefs: [
        {
          targets: 5, // Status column
          render: function (data, type, row) {
            if (type === "display") {
              if (data === "Near End-of-Life") {
                return `<span style="color:#dc2626; font-weight:bold;">${data}</span>`;
              }
              return data;
            }
            return data;
          },
        },
      ],
      responsive: true, // Enable responsive plugin if included
    });
  }
});
