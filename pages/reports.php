<?php include 'includes/header.php'; ?>

<!-- MAIN CONTENT -->
<main class="md:ml-64 pt-20 px-4 sm:px-6 lg:px-8 pb-24">

    <!-- Header Section -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Reports</h1>
            <p class="text-sm text-gray-500 mt-1">Generate and download various asset reports</p>
           
        </div>
        <button id="btnCreateReport" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg flex items-center gap-2 transition-all">
            <i class="bi bi-file-earmark-plus"></i>
            Create Report
        </button>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">

        <!-- Total Reports -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Total Reports</p>
                    <h3 id="totalReports" class="text-3xl font-bold">0</h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                    <i class="bi bi-file-earmark-text text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- This Month -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-1">This Month</p>
                    <h3 id="thisMonthReports" class="text-3xl font-bold">0</h3>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                    <i class="bi bi-calendar-check text-2xl text-green-600"></i>
                </div>
            </div>
        </div>

        <!-- Downloads -->
        <!-- <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Downloads</p>
                    <h3 id="totalDownloads" class="text-3xl font-bold">0</h3>
                </div>
                <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center">
                    <i class="bi bi-download text-2xl text-yellow-600"></i>
                </div>
            </div>
        </div> -->

    </div>
<div class="mb-4 w-full sm:w-auto">
  <div class="relative">
    <input 
      type="text" 
      id="searchReports" 
      placeholder="Search by asset tag or name..." 
      class="w-full max-w-xs sm:max-w-sm md:max-w-md pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
    />
    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
  </div>
</div>
    <!-- Reports Grid -->
    <div id="reportsGrid" class="grid grid-cols-1 lg:grid-cols-2 gap-6">



    </div>

</main>

<!-- Create Report Modal -->
<div id="createReportModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
  <div class="bg-white w-full max-w-md rounded-xl shadow-lg animate-fade-in">

    <!-- Modal Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b">
      <h2 class="text-lg font-semibold text-gray-900">Create New Report</h2>
      <button class="closeModal text-gray-400 hover:text-gray-600 transition-colors">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <!-- Modal Body -->
    <div class="px-6 py-5 space-y-4">

<!-- Report Type -->
<div>
  <label class="block text-sm font-medium text-gray-700 mb-1">Report Type</label>
  <select id="reportType" class="w-full rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm p-2">
    <option value="" disabled selected>Select Report Type</option>
    <option value="accountability">Accountability Form</option>
    <option value="list">List Report</option>
  </select>
</div>


<!-- Optional -->
<div>
  <label class="block text-sm font-medium text-gray-700 mb-1">
    Asset Tag <span class="text-gray-400 text-xs">(optional)</span>
  </label>
  <input
    id="assetTag_optional"
    type="text"
    placeholder="e.g. ITD-001-00001"
    class="w-full rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm p-2"
  >
</div>


      <!-- Report Category -->
<div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Report Category</label>
<select id="reportCategory" class="w-full rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm p-2">
  <option value="" disabled selected>Select Category</option>
  <option value="hardware">Hardware</option>
  <option value="software">Software</option>
  <option value="peripherals">Peripherals</option>
  <option value="licenses">Licenses</option>
  <option value="warranties">Warranties</option>
  <option value="upgrades">Upgrades</option>
  <option value="deployed">Deployed</option>
  <option value="spare">Spare</option>
  <option value="borrowed">Borrowed</option>
  <option value="retired">Retired</option>
  <option value="reserved">Reserved</option>
</select>

      </div>

      <!-- Date Range -->
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
          <input id="reportFrom" type="text" placeholder="Select date"
                 class="w-full rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm p-2 flatpickr">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
          <input id="reportTo" type="text" placeholder="Select date"
                 class="w-full rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm p-2 flatpickr">
        </div>
      </div>

    </div>

    <!-- Modal Footer -->
    <div class="flex justify-end gap-2 px-6 py-4 border-t bg-gray-50">
      <button class="closeModal px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors">
        Cancel
      </button>
      <button id="submitReportBtn" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
        Generate Report
      </button>
    </div>

  </div>
</div>

<!-- =====================================
     ACCOUNTABILITY REPORT PREVIEW MODAL
===================================== -->
<div id="reportPreviewModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

  <div class="bg-white w-full max-w-3xl md:max-w-2xl rounded-lg shadow-2xl overflow-hidden
              transform transition-transform duration-300 scale-95 md:scale-100">

    <!-- Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b bg-gray-50">
      <h2 class="text-lg font-semibold text-gray-900">
        Accountability Report Preview
      </h2>

      <button id="closeReportPreview"
              class="text-gray-400 hover:text-gray-600 text-2xl">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <!-- Body -->
    <div id="reportPreviewContent" class="p-6 max-h-[70vh] overflow-y-auto">
      <!-- injected via JS -->
    </div>

    <!-- Footer -->
    <div class="flex justify-end gap-3 px-6 py-4 border-t bg-gray-50">
      <button id="closeReportPreviewFooter"
              class="px-4 py-2 text-sm rounded-md border border-gray-300
                     text-gray-700 hover:bg-gray-100 transition-colors duration-200">
        Close
      </button>
    </div>

  </div>
</div>



<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
</style>

<?php include 'includes/footer.php'; ?>
