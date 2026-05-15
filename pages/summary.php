<?php include 'includes/header.php'; ?>

<!-- MAIN CONTENT -->
<main class="md:ml-64 pt-20 px-4 sm:px-6 lg:px-8 pb-24"> <!-- md:ml-64 to account for sidebar, pt-20 for fixed navbar, pb-24 for footer -->
    
    <!-- Header Section -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800">Summary</h1>
        <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Overview of per employee asset</p>
    </div>

  <!-- IT Assets Table -->
<div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 overflow-x-auto">
  <table id="summaryTable" class="min-w-full table-auto text-sm w-full">
    <thead class="bg-gray-50 border-b border-gray-200">
      <tr>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee ID</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Position</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Location</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200" id="tableBodyAssets"></tbody>
  </table>
</div>

</main>

<!-- Assets & Logs Modal -->
<div id="dataAssetModal" class="fixed inset-0 z-50 hidden overflow-auto bg-black bg-opacity-50 items-center justify-center">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-7xl p-6 relative mx-4 my-8">
    
    <!-- Modal Header -->
    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-t-lg shadow-md">
      <h2 id="dataAssetModalTitle" class="text-xl sm:text-2xl font-semibold text-white">Employee Assets</h2>
      <button id="closeModal" class="text-white hover:text-gray-200 text-2xl font-bold">&times;</button>
    </div>

    <!-- Tabs -->
    <div class="mt-4 border-b border-gray-200">
      <nav class="-mb-px flex space-x-4" aria-label="Tabs">
        <button class="tab-button text-indigo-600 whitespace-nowrap py-2 px-4 border-b-2 font-medium border-indigo-600" data-tab="assets">Assets</button>
        <button class="tab-button text-gray-500 hover:text-gray-700 whitespace-nowrap py-2 px-4 border-b-2 border-transparent font-medium" data-tab="logs">Activity Logs</button>
      </nav>
    </div>

    <!-- Tab Contents -->
    <div class="tab-content mt-4">
      <!-- Assets Table -->
      <div id="tab-assets" class="tab-panel">
        <div class="overflow-x-auto w-full flex-1 p-4 bg-gray-50">
          <table id="modalAssetTable" class="min-w-full text-sm border border-gray-200 rounded-lg">
            <thead class="bg-indigo-100 sticky top-0">
              <tr>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">#</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Asset Tag</th>
                <!-- <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Employee</th> -->
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Hostname</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Brand</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Model</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Device Type</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Device Age</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Warranty</th>
              </tr>
            </thead>
            <tbody id="modal-asset-list" class="bg-white divide-y divide-gray-200">
              <tr class="text-center text-gray-500">
                <td colspan="11" class="py-8">Click a card to view assets</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Activity Logs Table -->
      <div id="tab-logs" class="tab-panel hidden">
        <div class="overflow-x-auto w-full flex-1 p-4 bg-gray-50">
          <table id="modalLogTable" class="min-w-full text-sm border border-gray-200 rounded-lg">
            <thead class="bg-green-100 sticky top-0">
              <tr>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">#</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Modified by</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Asset Tag</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Brand</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Type</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Activity</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Changed At</th>
              </tr>
            </thead>
            <tbody id="modal-log-list" class="bg-white divide-y divide-gray-200">
              <tr class="text-center text-gray-500">
                <td colspan="8" class="py-8">Click a card to view activity logs</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>


<?php include 'includes/footer.php'; ?>
