<?php include 'includes/header.php'; ?>

<!-- MAIN CONTENT -->
<main class="md:ml-64 pt-20 px-4 sm:px-6 lg:px-8 pb-24 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">

<!-- Static Tab Navigation (No Floating) -->
<div class="bg-white border-b border-gray-200 shadow-md">
  <div class="overflow-x-auto w-full py-3">
    <div class="flex gap-3 min-w-max px-4">

      <!-- ALL ASSETS -->
      <button id="tab-all" 
        class="tab-button flex items-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-xl 
               transition-all duration-300 whitespace-nowrap shadow-lg transform hover:-translate-y-0.5">
        <i class="bi bi-box-seam text-base"></i> All Assets
        <span class="ml-1 px-2.5 py-1 rounded-full text-xs font-bold" id="count-all">100</span>
      </button>

      <!-- HARDWARE -->
      <button id="tab-hardware"
        class="tab-button flex items-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-xl 
               transition-all duration-300 whitespace-nowrap shadow-md transform hover:-translate-y-0.5">
        <i class="bi bi-pc-display text-base"></i> Hardware
        <span class="ml-1 px-2.5 py-1 rounded-full text-xs font-bold" id="count-hardware">30</span>
      </button>

      <!-- SOFTWARE -->
      <button id="tab-software"
        class="tab-button flex items-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-xl 
               transition-all duration-300 whitespace-nowrap shadow-md transform hover:-translate-y-0.5">
        <i class="bi bi-file-earmark-code text-base"></i> Software
        <span class="ml-1 px-2.5 py-1 rounded-full text-xs font-bold" id="count-software">41</span>
      </button>

      <!-- PERIPHERALS -->
      <button id="tab-peripherals"
        class="tab-button flex items-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-xl 
               transition-all duration-300 whitespace-nowrap shadow-md transform hover:-translate-y-0.5">
        <i class="bi bi-headphones text-base"></i> Peripherals
        <span class="ml-1 px-2.5 py-1 rounded-full text-xs font-bold" id="count-peripherals">29</span>
      </button>

    </div>
  </div>
</div>


<!-- Header Section -->
<div class="mb-8 mt-6">
    <h1 class="text-4xl font-bold bg-gradient-to-r from-gray-900 via-blue-900 to-gray-900 bg-clip-text text-transparent">Inventory</h1>
    <p class="text-sm text-gray-600 mt-2 flex items-center gap-2">
        <i class="bi bi-info-circle text-blue-500"></i>
        Manage and track all assets in your organization.
    </p>
</div>

<!-- Overview Cards -->
<div class="mb-8">
    <h2 class="text-xl font-bold text-gray-900 mb-5 flex items-center gap-2">
        <div class="w-1 h-6 bg-gradient-to-b from-blue-500 to-blue-600 rounded-full"></div>
        Overview
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        <!-- Total Assets -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 asset-card cursor-pointer group" 
             data-status="All" data-category="All">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-90 mb-2">Total Assets</p>
                    <h3 class="text-4xl font-bold" id="total-assets">0</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-box-seam text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-white/20">
                <p class="text-xs text-white/80">Click to view all assets</p>
            </div>
        </div>

        <!-- Deployed -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-600 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 asset-card cursor-pointer group" 
             data-status="Deployed" data-category="All">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-90 mb-2">Deployed</p>
                    <h3 class="text-4xl font-bold" id="status-deployed">0</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-check-circle text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-white/20">
                <p class="text-xs text-white/80">Active in use</p>
            </div>
        </div>

        <!-- Spare -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 asset-card cursor-pointer group" 
             data-status="Spare" data-category="All">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-90 mb-2">Spare</p>
                    <h3 class="text-4xl font-bold" id="status-spare">0</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-cpu text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-white/20">
                <p class="text-xs text-white/80">Available for use</p>
            </div>
        </div>

        <!-- Borrowed -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 asset-card cursor-pointer group" 
             data-status="Borrowed" data-category="All">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-90 mb-2">Borrowed</p>
                    <h3 class="text-4xl font-bold" id="status-borrowed">0</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-arrow-left-right text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-white/20">
                <p class="text-xs text-white/80">Temporarily assigned</p>
            </div>
        </div>

        <!-- Retired -->
        <div class="bg-gradient-to-br from-red-500 to-red-600 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 asset-card cursor-pointer group" 
             data-status="Retired" data-category="All">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-90 mb-2">Retired</p>
                    <h3 class="text-4xl font-bold" id="status-retired">0</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-x-circle text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-white/20">
                <p class="text-xs text-white/80">Out of service</p>
            </div>
        </div>

        <!-- Reserved -->
        <div class="bg-gradient-to-br from-yellow-500 to-amber-600 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 asset-card cursor-pointer group" 
             data-status="Reserved" data-category="All">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-90 mb-2">Reserved</p>
                    <h3 class="text-4xl font-bold" id="status-reserved">0</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-bookmark-star text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-white/20">
                <p class="text-xs text-white/80">Set aside for future use</p>
            </div>
        </div>

    </div>
</div>

<!-- Charts Section with Enhanced Design -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

    <!-- Status Chart -->
    <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
        <div class="flex items-center justify-between mb-5W">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <div class="w-1 h-5 bg-gradient-to-b from-blue-500 to-blue-600 rounded-full"></div>
                Asset Status Distribution
            </h3>
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                <i class="bi bi-pie-chart text-blue-600"></i>
            </div>
        </div>
        <div class="flex items-center justify-center h-64">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    <!-- Type Chart -->
    <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <div class="w-1 h-5 bg-gradient-to-b from-purple-500 to-purple-600 rounded-full"></div>
                Asset Distribution by Type
            </h3>
            <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                <i class="bi bi-bar-chart text-purple-600"></i>
            </div>
        </div>
        <div class="flex items-center justify-center h-64">
            <canvas id="typeChart"></canvas>
        </div>
    </div>

</div>

<!-- IT Assets Table with Modern Design -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
  <div class="p-6 bg-gradient-to-r from-gray-50 to-blue-50 border-b border-gray-200">
    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
      <div class="w-1 h-5 bg-gradient-to-b from-blue-500 to-blue-600 rounded-full"></div>
      Asset Management
    </h3>
  </div>
  
  <div class="p-4 overflow-x-auto">
    <table id="assetsTable" class="min-w-full table-auto text-sm w-full">
      <thead class="bg-gradient-to-r from-gray-50 to-blue-50 border-b-2 border-blue-200">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Asset ID</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Asset Tag</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Hostname</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Serial No</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Category</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Type</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Assigned To</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase hidden lg:table-cell">Department</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Location</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Status</th>
          <!-- <th class="px-4 py-3 text-left text-xs font-bold uppercase">Condition</th> -->
          <th class="px-4 py-3 text-left text-xs font-bold uppercase hidden xl:table-cell">Vendor</th>
          <th class="px-4 py-3 text-left text-xs font-bold uppercase">Manage</th>
        </tr>
        <!-- Second row: dropdown filters -->
        <tr>
        <th></th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="1">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="2">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="3">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="4">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="5">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="6">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="7">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="8">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="9">
            <option value="">All</option>
          </select>
        </th>
        <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="10">
            <option value="">All</option>
          </select>
        </th>
        <!-- <th>
          <select class="filter-dropdown w-full max-w-[140px]" data-column="11">
            <option value="">All</option>
          </select>
        </th> -->
        <th></th>
      </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-100" id="tableBodyAssets"></tbody>
    </table>
  </div>
</div>

</main>

<!-- View Asset Modal (keeping existing structure with enhanced styling) -->
<div class="modal fade" id="viewAssetModal" tabindex="-1" aria-hidden="true"
     data-bs-backdrop="true" data-bs-keyboard="true">
  <div class="modal-dialog modal-xxl modal-dialog-scrollable">
    <div class="modal-content shadow-2xl rounded-3xl border-0 overflow-hidden">

      <!-- Modal Header -->
      <div class="modal-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white border-0 py-4">
        <h5 class="modal-title font-bold text-lg">
          <i class="bi bi-info-circle me-2"></i>Asset Details
        </h5>
        <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body p-0 bg-gray-50">
        <!-- Tabs -->
        <ul class="nav nav-tabs mb-0 bg-white border-b" id="assetTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="others-tab"
                    data-bs-toggle="tab" data-bs-target="#others"
                    type="button" role="tab">
              <i class="bi bi-pc-display me-1"></i> Other Details
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="specs-tab"
                    data-bs-toggle="tab" data-bs-target="#specs"
                    type="button" role="tab">
              <i class="bi bi-pc-display me-1"></i> Asset Specs
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="software-tab"
                    data-bs-toggle="tab" data-bs-target="#software"
                    type="button" role="tab">
              <i class="bi bi-box-seam me-1"></i> Installed Software
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="trail-tab"
                    data-bs-toggle="tab" data-bs-target="#trail"
                    type="button" role="tab">
              <i class="bi bi-file-text me-1"></i> Audit Trail
            </button>
          </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content p-4">

          <!-- Other Details Tab -->
          <div class="tab-pane fade show active" id="others" role="tabpanel">
            <div class="d-flex justify-content-end mb-3">
              <!-- <button type="button" class="btn btn-sm text-white px-4 py-2 shadow-lg rounded-xl"
                      id="attachmentBtn"
                      style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fa fa-plus me-2"></i> Attachment
              </button> -->
            </div>
            <div class="table-responsive">
              <table id="modalOtherDetailsTable"
                     class="table table-bordered table-striped table-hover text-center w-100">
                <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                  <tr>
                    <th>Asset ID</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Asset type</th>
                    <!-- <th>Mac Address</th> -->
                    <th>Serial No.</th>
                    <th>Value</th>
                    <th>Purchase Date</th>
                    <th>Warranty Date</th>
                    <th>Receive Date</th>
                    <th>Replacement Expiration</th>
                    <th>Deployment Date</th>
                    <th>Warranty Expiration</th>
                    <th>Device Age</th>
                    <th>Notes</th>
                    <th>Manage</th>
                  </tr>
                </thead>
                <tbody id="modalAssetDetailsOthers">
                  <!-- JS will populate -->
                </tbody>
              </table>
            </div>
          </div>

          <!-- Asset Specs Tab -->
          <div class="tab-pane fade" id="specs" role="tabpanel">
            <div class="d-flex justify-content-end mb-3">
              <button type="button" class="btn btn-sm text-white px-4 py-2 shadow-lg rounded-xl"
                      id="addAdditionalSpecsBtn"
                      style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fa fa-plus me-2"></i> Additional Specs
              </button>
            </div>

            <h6 class="fw-bold mb-3 text-gray-700">Existing Specs</h6>
            <div class="table-responsive mb-4">
              <table id="modalSpecsTable"
                     class="table table-bordered table-striped table-hover text-center w-100">
                <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                  <tr>
                    <th>Asset ID</th>
                    <th>OS Version</th>
                    <th>OS License Key</th>
                    <th>Processor</th>
                    <th>GPU</th>
                    <th>RAM</th>
                    <th>SSD</th>
                    <th>HDD</th>
                    <th>Storage</th>
                    <th>Manage</th>
                  </tr>
                </thead>
                <tbody id="modalAssetDetails">
                  <!-- Loaded from database -->
                </tbody>
              </table>
            </div>

            <h6 class="fw-bold mb-3 text-gray-700">Additional Specs</h6>
            <div class="table-responsive">
              <table class="table table-bordered table-hover text-center w-100">
                <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                  <tr>
                    <th style="display:none;">Asset ID</th>
                    <th>RAM</th>
                    <th>SSD</th>
                    <th>HDD</th>
                    <th>Remarks</th>
                    <th>Modified by:</th>
                    <th>Created by:</th>
                    <th>Manage</th>
                  </tr>
                </thead>
                <tbody id="additionalSpecsTable">
                  <!-- Dynamic rows -->
                </tbody>
              </table>
            </div>

            <h6 class="fw-bold mb-3 mt-4 text-gray-700">History Specs</h6>
            <div class="table-responsive">
              <table id="modalHistoryTable"
                     class="table table-bordered table-striped table-hover text-center w-100">
                <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                  <tr>
                    <th>Asset ID</th>
                    <th>Date Changed</th>
                    <th>Changed By</th>
                    <th>OS Version</th>
                    <th>OS License</th>
                    <th>Processor</th>
                    <th>GPU</th>
                    <th>RAM</th>
                    <th>SSD</th>
                    <th>HDD</th>
                  </tr>
                </thead>
                <tbody id="modalHistoryDetails">
                  <!-- JS will populate -->
                </tbody>
              </table>
            </div>
          </div>

          <!-- Installed Software Tab -->
          <div class="tab-pane fade" id="software" role="tabpanel">
            <div class="d-flex justify-content-end mb-3">
              <button type="button" class="btn btn-sm text-white px-4 py-2 shadow-lg rounded-xl"
                      id="addSoftwareBtn"
                      style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fa fa-plus me-2"></i> Add Software
              </button>
            </div>
            <div class="table-responsive">
              <table id="modalSoftwareTable"
                     class="table table-bordered table-striped table-hover text-center w-100">
                <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                  <tr>
                    <th>ID</th>
                    <th>Software Name</th>
                    <th>Email</th>
                    <th>Subscription</th>
                    <th>Contract</th>
                    <th>Expiration Date</th>
                    <th>Reseller</th>
                    <th>Install Date</th>
                    <th>Manage</th>
                  </tr>
                </thead>
                <tbody id="modalSoftwareDetails">
                  <!-- JS will populate -->
                </tbody>
              </table>
            </div>
          </div>

          <!-- Audit Trail Tab -->
          <div class="tab-pane fade" id="trail" role="tabpanel">
            <div class="table-responsive">
              <table id="modalAuditTable"
                     class="table table-bordered table-striped table-hover text-center w-100">
                <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                  <tr>
                    <th>Asset ID</th>
                    <th>Modified by</th>
                    <th>Assign before</th>
                    <th>Assigned now</th>
                    <th>Changed At</th>
                    <th>Activity Logs</th>
                  </tr>
                </thead>
                <tbody id="modalAuditDetails">
                  <!-- JS will populate -->
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer bg-white border-t">
        <button type="button" class="btn btn-secondary rounded-xl px-4" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Close
        </button>
      </div>

    </div>
  </div>
</div>

<!-- Custom CSS -->
<style>
.modal-dialog.modal-xxl {
  max-width: 95%;
}

/* Enhanced table styling */
#assetsTable tbody tr {
  transition: all 0.2s ease;
}

#assetsTable tbody tr:hover {
  background: linear-gradient(to right, #eff6ff, #dbeafe);
  transform: translateX(4px);
  box-shadow: 0 2px 8px rgba(59, 130, 246, 0.1);
}

/* Enhanced nav tabs */
.nav-tabs .nav-link {
  border: none;
  color: #6b7280;
  font-weight: 600;
  padding: 12px 24px;
  transition: all 0.3s ease;
}

.nav-tabs .nav-link:hover {
  color: #3b82f6;
  background: #eff6ff;
}

.nav-tabs .nav-link.active {
  color: #3b82f6;
  background: white;
  border-bottom: 3px solid #3b82f6;
}

/* Smooth scrollbar */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(to bottom, #3b82f6, #2563eb);
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(to bottom, #2563eb, #1d4ed8);
}
</style>

<div class="modal fade" id="softwareSelectModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content rounded-3xl shadow-2xl border-0 overflow-hidden">
      
      <div class="modal-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white border-0">
        <h5 class="modal-title fw-bold">Select Software</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body bg-light">
        
        <!-- Responsive wrapper -->
        <div class="table-responsive">
          <table id="tblSoftwareAppSelect" class="table table-striped table-hover text-center w-100 align-middle">
            <thead class="bg-light">
              <tr>
                <th>Software Name</th>
                <th>Email</th>
                <th>Subscription</th>
                <th>Contract</th>
                <th>Expiration Date</th>
                <th>Reseller</th>
                <th>Select</th>
              </tr>
            </thead>
            <tbody>
              <!-- JS will populate -->
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Employee App Select Modal -->
<div class="modal fade" id="employeeSelectModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-3xl shadow-2xl border-0 overflow-hidden">
      <div class="modal-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white border-0">
        <h5 class="modal-title font-bold">Select Employee</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body bg-gray-50">
        <table id="tblEmployeeAppSelect" class="table table-striped table-hover w-100">
          <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
            <tr>
              <th class="text-center">Employee Name</th>
              <th class="text-center">Department</th>
              <th class="text-center">Employee ID</th>
              <th class="text-center">Select</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Vendor App Select Modal -->
<div class="modal fade" id="vendorSelectModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-3xl shadow-2xl border-0 overflow-hidden">
      <div class="modal-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white border-0">
        <h5 class="modal-title font-bold">Select Vendor</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body bg-gray-50">
        <table id="tblVendorSelect" class="table table-striped table-hover w-100">
          <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
            <tr>
              <th class="text-center">Vendor Name</th>
              <th class="text-center">Vendor Location</th>
              <th class="text-center">Select</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Attachment Modal -->
<div class="modal fade" id="attachmentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3xl shadow-2xl border-0 overflow-hidden">
      <div class="modal-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white border-0">
        <h5 class="modal-title font-bold">Select Attachment Type</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center p-6 bg-gray-50">
        <button class="btn btn-primary me-3 rounded-xl px-6 py-3 shadow-lg" id="purchaseOrderBtn">
          Purchase Order
        </button>
        <button class="btn btn-success rounded-xl px-6 py-3 shadow-lg" id="requisitionBtn">
          Requisition
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Asset Modal -->
<div class="modal fade" id="editAssetModal" tabindex="-1" aria-hidden="true"
     data-bs-backdrop="true" data-bs-keyboard="true">
  <div class="modal-dialog modal-xxl modal-dialog-scrollable">
    <div class="modal-content shadow-2xl rounded-3xl border-0 overflow-hidden">
      <div class="modal-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white border-0 py-4">
        <h5 class="modal-title font-bold text-lg">
          <i class="bi bi-info-circle me-2"></i>Edit Asset Details
        </h5>
        <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0 bg-gray-50">
        <div class="tab-content p-4">
          <div class="tab-pane fade show active" id="specs" role="tabpanel">
            <div class="table-responsive">
              <table id="modalEditAssetTable"
                     class="table table-bordered table-striped table-hover text-center w-100">
                <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                  <tr>
                    <th>Asset tag</th>
                    <th>Hostname</th>
                    <th>Assigned to</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Category</th>
                    <th>Asset type</th>
                    <th>Serial No.</th>
                    <th>Value</th>
                    <th>Status</th>
                    <th>Vendor</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody id="editModalAssetTable">
                  <!-- JS will populate -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-white border-t">
        <button type="button" class="btn btn-secondary rounded-xl px-4" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Close
        </button>
        <button type="button" class="btn btn-success rounded-xl px-4 shadow-lg" id="btnSaveAsset">
          <i class="bi bi-save me-1"></i> Save Changes
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Assets Modal -->
<div id="assetsModal" class="fixed inset-0 z-50 hidden overflow-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-[95%] max-w-6xl max-h-[90vh] flex flex-col shadow-2xl">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-t-3xl shadow-lg shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-white">Asset List</h2>
            </div>
            <button id="closeModal" class="text-white hover:bg-white/20 rounded-xl p-2 transition-all duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto w-full flex-1 p-6 bg-gray-50">
            <table id="modalAssetTable" class="min-w-full text-sm border border-gray-200 rounded-2xl overflow-hidden">
                <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 sticky top-0">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Asset Tag</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Employee</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Hostname</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Brand</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Model</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Device Type</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <!-- <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Condition</th> -->
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Device Age</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Warranty</th>
                    </tr>
                </thead>
                <tbody id="modal-asset-list" class="bg-white divide-y divide-gray-100">
                    <tr class="transition-all duration-300 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 hover:shadow-md cursor-pointer">
                        <td colspan="11" class="text-center py-12 text-gray-500 text-sm">
                            <div class="flex flex-col items-center gap-3">
                                <i class="bi bi-inbox text-4xl text-gray-300"></i>
                                <p>Click a card to view assets</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
  // Get all tabs
  const tabs = document.querySelectorAll('button[id^="tab-"]');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      // Remove active styles from all tabs
      tabs.forEach(t => {
        t.classList.remove(
          'bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'shadow-lg',
          'hover:from-blue-700', 'hover:to-blue-800', 'hover:shadow-xl'
        );
        t.classList.add(
          'bg-white', 'border-2', 'border-gray-200', 'text-gray-700', 'shadow-md',
          'hover:shadow-lg'
        );
      });

      // Add active styles to clicked tab
      tab.classList.remove('bg-white', 'border-2', 'border-gray-200', 'text-gray-700', 'shadow-md');
      tab.classList.add(
        'bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'shadow-lg',
        'hover:from-blue-700', 'hover:to-blue-800', 'hover:shadow-xl'
      );
    });
  });
</script>


<?php include 'includes/footer.php'; ?>