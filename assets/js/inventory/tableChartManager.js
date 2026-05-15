$(function () {
  if (!document.getElementById("total-assets")) return;

  let statusChartInstance = null;
  let typeChartInstance = null;
  let currentTab = "all";
  let currentTypeData = {};
  let currentFilteredList = [];
  let tabs = ["all", "hardware", "software", "peripherals"];

  // Attach the function to the global window object
  window.fetchInventoryData = function () {
    window.ajax.post(
      "inventory/getInventoryCounts.php",
      { action: "InventoryCounts" },
      function (response) {
        // console.log("Backend response:", response);

        if (!response || response.status_code !== 200) {
          let msg = response?.status_msg || "Invalid response from server";
          NotificationManager.warning("Error load inventory data: " + msg);
          return;
        }

        // Store data globally
        window.inventoryDataGlobal = response.data || [];

        // Setup tabs
        tabs.forEach((tab) => {
          let btn = document.getElementById(`tab-${tab}`);
          if (!btn) return;
          btn.onclick = () => switchTab(tab, window.inventoryDataGlobal);
        });

        // Default tab
        switchTab("all", window.inventoryDataGlobal);
      },
      function (xhr, status, error) {
        NotificationManager.error("Error load inventory data.");
      },
    );
  };

  function switchTab(tabName, inventoryData) {
    currentTab = tabName;
    selectedType = null; // reset type when switching tabs

tabs.forEach((tab) => {
  let btn = document.getElementById(`tab-${tab}`);
  if (!btn) return;

  let isActive = tab === tabName;

  btn.classList.toggle("bg-blue-600", isActive);
  btn.classList.toggle("text-white", isActive);
  btn.classList.toggle("bg-gray-100", !isActive);
  btn.classList.toggle("text-gray-600", !isActive);

  let badge = btn.querySelector("span");

  if (badge) {
    badge.classList.toggle("bg-blue-700", isActive);
    badge.classList.toggle("text-white", isActive);
    badge.classList.toggle("bg-gray-200", !isActive);
    badge.classList.toggle("text-gray-600", !isActive);

    // ? FIX HERE
    if (inventoryData[tab] && inventoryData[tab].overview) {
      badge.textContent = inventoryData[tab].overview.total;
    } else {
      badge.textContent = 0; // fallback
      console.warn(`Missing data for tab: ${tab}`);
    }
  }
});

    let overview = inventoryData[tabName].overview;

    setText("total-assets", overview.total);
    setText("status-deployed", overview.deployed);
    setText("status-spare", overview.spare);
    setText("status-borrowed", overview.borrowed);
    setText("status-retired", overview.retired);
    setText("status-reserved", overview.reserved);

if (tabName === "all") {
  currentTypeData = {};

  ["hardware", "software", "peripherals"].forEach((category) => {
    const catData = inventoryData[category];

    // ? skip if missing
    if (!catData || !catData.type) {
      console.warn(`Missing type data for category: ${category}`);
      return;
    }

    Object.entries(catData.type).forEach(([k, v]) => {
      currentTypeData[k] = (currentTypeData[k] || 0) + (v || 0);
    });
  });

} else {
  // ? safe access for specific tab
  if (!inventoryData[tabName] || !inventoryData[tabName].type) {
    console.warn(`Missing type data for tab: ${tabName}`);
    currentTypeData = {};
  } else {
    currentTypeData = { ...inventoryData[tabName].type };
  }
}

    updateStatusChart(inventoryData[tabName].status);
    destroyTypeChart();
    updateTypeChart(currentTypeData);
    // filterTableByCategory(tabName);
    applyTableFilter();
  }

  function updateStatusChart(statusData) {
    const canvas = document.getElementById("statusChart");
    if (!canvas) return;

    const labels = Object.keys(statusData);
    const data = Object.values(statusData);

    const colors = [
      "#22c55e", // Deployed
      "#F8B40A", // Spare
      "#a855f7", // Borrowed
      "#ef4444", // Retired
      "#3b82f6", // RESERVED
    ];

    // Optional: explode small slices (<10% of max value)
    const offsets = data.map((v) => (v / Math.max(...data) < 0.1 ? 20 : 0));

    if (statusChartInstance) {
      statusChartInstance.data.labels = labels;
      statusChartInstance.data.datasets[0].data = data;
      statusChartInstance.data.datasets[0].offset = offsets;
      statusChartInstance.update();
      return;
    }

    statusChartInstance = new Chart(canvas, {
      type: "pie",
      plugins: [ChartDataLabels],
      data: {
        labels,
        datasets: [
          {
            data,
            backgroundColor: colors,
            borderColor: "#ffffff",
            borderWidth: 2,
            offset: offsets, // explode small slices
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: "bottom" },
          datalabels: {
            color: "#ffffff",
            anchor: "center", // keep labels inside
            align: "center",
            font: { weight: "bold", size: 14 },
            formatter: (value, ctx) => {
              const total = ctx.chart.data.datasets[0].data.reduce(
                (a, b) => a + b,
                0,
              );
              return ((value / total) * 100).toFixed(0) + "%"; // keep percentages
            },
          },
        },
      },
    });
  }

  let selectedType = null;

  function updateTypeChart(typeData) {
    let canvas = document.getElementById("typeChart");
    if (!canvas) return;

    let labels = Object.keys(typeData);
    let data = Object.values(typeData);

    // Build colors array
    let colors = labels.map((label) => {
      if (!selectedType) return "#3b82f6"; // default
      return label === selectedType ? "#16a34a" : "rgba(59,130,246,0.3)";
    });

    if (typeChartInstance) {
      // ✅ FAST UPDATE: no destroy
      typeChartInstance.data.labels = labels;
      typeChartInstance.data.datasets[0].data = data;
      typeChartInstance.data.datasets[0].backgroundColor = colors;
      typeChartInstance.update();
      return;
    }

    // Create once
    typeChartInstance = new Chart(canvas, {
      type: "bar",
      data: {
        labels,
        datasets: [
          {
            label: "Assets",
            data,
            backgroundColor: colors,
            borderRadius: 6,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        onClick: (evt, elements) => {
          if (!elements.length) return;
          let index = elements[0].index;
          let clickedType = labels[index];

          // TOGGLE
          selectedType = selectedType === clickedType ? null : clickedType;

          // Apply central filter
          applyTableFilter();

          // Update status + overview from filtered list
          updateStatusAndOverviewByType(selectedType, currentFilteredList);

          // Update bar colors
          updateTypeChart(currentTypeData);
        },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: (ctx) => `${ctx.raw} assets` } },
        },
      },
    });
  }

  let fullInventoryList = [];

  window.loadInventoryTable = function () {
    window.ajax.post(
      "inventory/getInventoryCounts.php",
      { action: "getInventoryList" },
      function (response) {
        if (!response || response.status_code !== 200) {
          alert(response?.status_msg || "Failed to fetch inventory list");
          return;
        }

        fullInventoryList = response.data;
        applyTableFilter();
      },
    );
  };

  window.filterTableByCategory = function (tabName) {
    let filtered;
    if (tabName === "all") {
      filtered = fullInventoryList;
    } else {
      let map = {
        hardware: "Hardware",
        software: "Software",
        peripherals: "Peripherals",
      };
      filtered = fullInventoryList.filter(
        (item) => item.category_name === map[tabName],
      );
    }
    populateInventoryTable(filtered);
  };

  function updateStatusAndOverviewByType(typeName, list) {
    let statusCounts = {
      Deployed: 0,
      Spare: 0,
      Borrowed: 0,
      Retired: 0,
      Reserved: 0,
    };

    list.forEach((item) => {
      if (statusCounts[item.status] !== undefined) {
        statusCounts[item.status]++;
      }
    });

    document.getElementById("total-assets").textContent = list.length;
    document.getElementById("status-deployed").textContent =
      statusCounts.Deployed;
    document.getElementById("status-spare").textContent = statusCounts.Spare;
    document.getElementById("status-borrowed").textContent =
      statusCounts.Borrowed;
    document.getElementById("status-retired").textContent =
      statusCounts.Retired;
    document.getElementById("status-reserved").textContent =
      statusCounts.Reserved;

    updateStatusChart(statusCounts);
  }

  let setText = (id, value) => {
    let el = document.getElementById(id);
    if (el) el.textContent = value;
  };

  fetchInventoryData();
  loadInventoryTable();

  // window.populateInventoryTable = function (data) {
  //   let table = $("#assetsTable");

  //   if ($.fn.DataTable.isDataTable("#assetsTable")) {
  //     table.DataTable().clear().destroy();
  //   }

  //   let tbody = $("#tableBodyAssets");
  //   tbody.empty();

  //   data.forEach((row) => {
  //     let viewIcon = `
  // <button
  //   class="btn btn-sm btn-primary btn_view me-1"
  //   title="View"
  //   data-details-id="${row.details_id}"
  //   data-no-specs="${row.no_specs}" >
  //   <i class="fa fa-eye"></i>
  // </button>`;

  //     let editIcon = `
  //     <button class="btn btn-sm btn-warning btn_edit" title="Edit">
  //       <i class="fa fa-edit"></i>
  //     </button>`;

  //     tbody.append(`
  //     <tr data-id="${row.details_id}">
  //       <td>${row.details_id}</td>
  //       <td>${row.asset_tag || ""}</td>
  //       <td>${row.hostname || ""}</td>
  //       <td class="col-assetType">${row.type_name || ""}</td>
  //       <td class="col-assigned">${row.assigned_to || ""}</td>
  //       <td class="col-department">${row.department || ""}</td>
  //       <td class="col-location">${row.location || ""}</td>

  //       <td class="col-status" data-value="${row.status || ""}">
  //         ${renderStatusBadge(row.status || "")}
  //       </td>

  //       <td class="col-condition" data-value="${row.condition || ""}">
  //         ${renderConditionBadge(row.condition || "")}
  //       </td>

  //       <td>${row.vendor || ""}</td>

  //       <td class="col-actions text-center" style="white-space:nowrap;">
  //         ${viewIcon}
  //         <span class="edit-actions">
  //           ${editIcon}
  //         </span>
  //       </td>
  //     </tr>
  //   `);
  //   });

  //   $("#assetsTable").DataTable({
  //     deferRender: true,
  //     paging: true,
  //     searching: true,
  //     ordering: true,
  //     order: [[0, "desc"]],
  //     responsive: true,
  //     autoWidth: false,
  //     columnDefs: [{ orderable: false }],
  //   });
  // };

  window.applyTableFilter = function () {
    let list = fullInventoryList;

    // filter by tab
    if (currentTab !== "all") {
      const map = {
        hardware: "Hardware",
        software: "Software",
        peripherals: "Peripherals",
      };
      list = list.filter((i) => i.category_name === map[currentTab]);
    }

    // filter by type
    if (selectedType) {
      list = list.filter((i) => i.type_name === selectedType);
    }

    currentFilteredList = list;
    populateInventoryTable(list);
  };

  function destroyTypeChart() {
    if (typeChartInstance) {
      typeChartInstance.destroy();
      typeChartInstance = null;
    }
  }

  window.populateInventoryTable = function (data) {
    let table = $("#assetsTable");

    if ($.fn.DataTable.isDataTable("#assetsTable")) {
      table.DataTable().clear().destroy();
    }

    let tbody = $("#tableBodyAssets");
    tbody.empty();
    // CHANGES KO
    data.forEach((row) => {
      let viewIcon = `<button class="btn btn-sm btn-primary btn_view me-1" title="View" data-details-id="${row.details_id}" data-no-specs="${row.no_specs}" data-hostname="${row.hostname || "-"}"><i class="fa fa-eye"></i></button>`;
      let editIcon = `<button class="btn btn-sm btn-warning btn_edit me-1" title="Edit"><i class="fa fa-edit"></i></button>`;
      let deleteIcon = `<button class="btn btn-sm btn-danger btn_delete" title="Delete"><i class="fa fa-trash"></i></button>`;

      tbody.append(`
      <tr data-id="${row.details_id}">
        <td>${row.details_id}</td>
        <td class="col-asset-tag" data-value="">${row.asset_tag || ""}</td>
        <td class="col-hostname" data-value="">${row.hostname || "-"}</td>
        <td class="col-serial" data-value="">${row.serial_number || "-"}</td>
        <td class="col-category" data-value="${row.category_id || ""}">${row.category_name || ""}</td>
        <td class="col-assetType" data-value="${row.type_id || ""}">${row.type_name || ""}</td>
        <td class="col-assigned" data-value="${row.assigned_empid || ""}" data-empid="${row.assigned_empid || ""}">${row.assigned_to || ""}</td>
        <td class="col-department">${row.department || ""}</td>
        <td class="col-location">${row.location || ""}</td>
        <td class="col-status" data-value="${row.status || ""}">${renderStatusBadge(row.status || "")}</td>
        <td class="col-vendor" data-value="${row.vendor || ""}">${row.vendor_name || ""}</td>
        <td class="col-actions text-center" style="white-space:nowrap;">
          ${viewIcon} <span class="edit-actions">${editIcon}</span> ${deleteIcon}
        </td>
      </tr>
    `);
    });

    // Initialize DataTable
    let dataTableInstance = table.DataTable({
      deferRender: true,
      paging: true,
      searching: true,
      ordering: false,
      responsive: {
        details: {
          type: "column",
          target: -1, // last column will have the expand button
        },
      },
      columnDefs: [
        { orderable: false, targets: "_all" },
        { className: "control", orderable: false, targets: -1 },
      ],
      autoWidth: false,
    });

    // Initialize column filters
    initColumnFilters(dataTableInstance);
  };

  function initColumnFilters(dataTableInstance) {
    $(".filter-dropdown").each(function () {
      const select = $(this);
      const colIndex = select.data("column");

      select.on("click mousedown", function (e) {
        e.stopPropagation();
      });

      // Only get values from visible rows
      const uniqueVals = dataTableInstance
        .column(colIndex, { search: "applied" })
        .nodes()
        .to$()
        .map(function () {
          return $(this).text().trim();
        })
        .get()
        .filter((v, i, a) => v && a.indexOf(v) === i)
        .sort();

      select.find("option:not(:first)").remove(); // Keep "All"
      uniqueVals.forEach((d) => select.append($("<option>").val(d).text(d)));

      select.select2({
        placeholder: "Select value",
        allowClear: true,
        width: "resolve",
        dropdownParent: select.parent(),
        dropdownPosition: "below",
      });

      select.on("change", function () {
        const val = $(this).val();
        if (val) {
          dataTableInstance
            .column(colIndex)
            .search("^" + val + "$", true, false)
            .draw();
        } else {
          dataTableInstance.column(colIndex).search("").draw();
        }
      });
    });
  }
});
