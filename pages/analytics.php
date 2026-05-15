<?php include 'includes/header.php'; ?>

<!-- MAIN CONTENT -->
<main class="md:ml-64 pt-20 px-3 sm:px-5 lg:px-8 pb-24">

  <!-- Header -->
  <div class="mb-6 sm:mb-8">
    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800">Analytics</h1>
    <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Comprehensive insights and data visualization</p>
  </div>

  <!-- Top Stats Grid -->
  <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6 mb-6 sm:mb-8">

    <!-- Utilization Rate -->
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow duration-200">
      <div>
        <p class="text-gray-500 text-xs sm:text-sm font-medium truncate">Utilization Rate</p>
        <h3 id="utilizationRate" class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-1">0%</h3>
        <p class="text-green-500 text-xs mt-1">+5.2% from last month</p>
      </div>
      <div class="text-green-400 text-3xl sm:text-4xl mt-3">
        <i class="bi bi-graph-up"></i>
      </div>
    </div>

    <!-- Active Assets -->
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow duration-200">
      <div>
        <p class="text-gray-500 text-xs sm:text-sm font-medium truncate">Active Assets</p>
        <h3 id="totalAssets" class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-1">0</h3>
        <p class="text-green-500 text-xs mt-1">+12 from last month</p>
      </div>
      <div class="text-blue-400 text-3xl sm:text-4xl mt-3">
        <i class="bi bi-bar-chart-line"></i>
      </div>
    </div>

    <!-- Categories -->
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow duration-200">
      <div>
        <p class="text-gray-500 text-xs sm:text-sm font-medium truncate">Categories</p>
        <h3 id="categoriesCount" class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-1">0</h3>
        <p class="text-red-500 text-xs mt-1">0 from last month</p>
      </div>
      <div class="text-yellow-400 text-3xl sm:text-4xl mt-3">
        <i class="bi bi-box-seam"></i>
      </div>
    </div>

    <!-- Growth Rate -->
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow duration-200">
      <div>
        <p class="text-gray-500 text-xs sm:text-sm font-medium truncate">Growth Rate</p>
        <h3 id="growthRate" class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-1">0%</h3>
        <p class="text-green-500 text-xs mt-1">+2.1% from last month</p>
      </div>
      <div class="text-purple-400 text-3xl sm:text-4xl mt-3">
        <i class="bi bi-trending-up"></i>
      </div>
    </div>

  </div>

  <!-- Charts Section -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5 lg:gap-6 mb-4 sm:mb-5 lg:mb-6">

    <!-- Asset Value Monthly -->
    <!-- <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 w-full">
      <div class="flex flex-col xs:flex-row justify-between items-start xs:items-center gap-2 mb-4">
        <h2 class="text-base sm:text-lg font-semibold text-gray-800 whitespace-nowrap">
          Asset Value Monthly
        </h2>
        <select
          id="monthlyYearFilter"
          class="border border-gray-300 rounded-md px-2 py-1 text-xs sm:text-sm w-full xs:w-auto max-w-[130px]"
        ></select>
      </div>
      <div class="w-full relative" style="min-height: 260px;">
        <canvas id="assetValueChartMonthly"></canvas>
      </div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 w-full">
      <h2 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Asset Value Trends Yearly</h2>
      <div class="w-full relative" style="min-height: 260px;">
        <canvas id="assetValueChartYearly"></canvas>
      </div>
    </div> -->

    <!-- Maintenance Overview -->
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100">
      <h2 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Maintenance Overview</h2>
      <div class="grid grid-cols-2 gap-3">

        <div class="bg-yellow-50 p-3 sm:p-4 rounded-lg text-center">
          <p class="text-yellow-600 font-bold text-base sm:text-lg" id="currentMaintenanceRate">0%</p>
          <p class="text-xs sm:text-sm text-yellow-700 mt-0.5 leading-tight">Current Maintenance Rate</p>
        </div>

        <div class="bg-green-50 p-3 sm:p-4 rounded-lg text-center">
          <p class="text-green-600 font-bold text-base sm:text-lg" id="deployed">0</p>
          <p class="text-xs sm:text-sm text-green-700 mt-0.5">Deployed</p>
        </div>

        <div class="bg-yellow-50 p-3 sm:p-4 rounded-lg text-center">
          <p class="text-yellow-600 font-bold text-base sm:text-lg" id="reserved">0</p>
          <p class="text-xs sm:text-sm text-yellow-700 mt-0.5">Reserved</p>
        </div>

        <div class="bg-blue-50 p-3 sm:p-4 rounded-lg text-center">
          <p class="text-blue-600 font-bold text-base sm:text-lg" id="availableAssets">0</p>
          <p class="text-xs sm:text-sm text-blue-700 mt-0.5">Brand New</p>
        </div>

        <div class="bg-gray-50 p-3 sm:p-4 rounded-lg text-center col-span-2">
          <p class="text-gray-600 font-bold text-base sm:text-lg" id="retiredAssets">0</p>
          <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Retired</p>
        </div>

      </div>
    </div>

    <!-- Top Locations -->
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 w-full">
      <h2 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Top Locations</h2>
      <div id="topLocationsBars" class="w-full space-y-3"></div>
    </div>

    <!-- Device Age Distribution -->
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 w-full">
      <h2 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Device Age Distribution</h2>
      <div class="w-full relative" style="min-height: 260px;">
        <canvas id="deviceAgeChart"></canvas>
      </div>
    </div>

  </div>

  <!-- End-of-Life Forecast -->
  <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-gray-100 w-full">
    <h2 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">End-of-Life Forecast</h2>
    <div class="overflow-x-auto -mx-4 sm:mx-0">
      <div class="inline-block min-w-full px-4 sm:px-0 align-middle">
        <table class="min-w-full divide-y divide-gray-200 text-xs sm:text-sm" id="endOfLifeTable">
          <thead>
            <tr class="bg-gray-50">
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Asset ID</th>
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Asset Tag</th>
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Category</th>
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Device</th>
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Brand</th>
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Model</th>
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Purchase Date</th>
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Age (Years)</th>
              <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 whitespace-nowrap">Status</th>
            </tr>
          </thead>
          <tbody id="endOfLifeTbody" class="divide-y divide-gray-100 bg-white"></tbody>
        </table>
      </div>
    </div>
  </div>

</main>

<!-- Extra responsive helpers (safe additions) -->
<style>
  /* Ensure canvas never overflows its container */
  canvas {
    max-width: 100% !important;
  }

  /* Smooth card hover on touch devices too */
  @media (hover: none) {
    .hover\:shadow-md:hover {
      box-shadow: none;
    }
  }

  /* xs breakpoint for the monthly chart header */
  @media (min-width: 480px) {
    .xs\:flex-row { flex-direction: row; }
    .xs\:items-center { align-items: center; }
    .xs\:w-auto { width: auto; }
  }

  /* Scrollable table hint on mobile */
  @media (max-width: 639px) {
    #endOfLifeTable thead th:first-child,
    #endOfLifeTable tbody td:first-child {
      position: sticky;
      left: 0;
      background: inherit;
      z-index: 1;
    }
  }
</style>

<?php include 'includes/footer.php'; ?>