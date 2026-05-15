<?php include 'includes/header.php'; ?>

<!-- Add custom styles for enhanced dashboard design -->
<style>
    /* Animated gradient backgrounds for stat cards */
    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(-45deg, rgba(255,255,255,0), rgba(59, 130, 246, 0.05));
        background-size: 200% 200%;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .stat-card:hover::before {
        opacity: 1;
        animation: gradientShift 3s ease infinite;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Icon pulse animation */
    @keyframes pulse-icon {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.9; }
    }

    .stat-card:hover .stat-icon {
        animation: pulse-icon 2s ease-in-out infinite;
    }

    /* Number animation */
    @keyframes countUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-number {
        animation: countUp 0.6s ease-out;
    }

    /* Icon gradient backgrounds */
    .icon-gradient-indigo {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);
    }

    .icon-gradient-green {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
    }

    .icon-gradient-red {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    }

    .icon-gradient-yellow {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
    }

    .icon-gradient-orange {
        background: linear-gradient(135deg, #f97316, #ea580c);
        box-shadow: 0 4px 14px rgba(249, 115, 22, 0.3);
    }

    /* Content card enhancements */
    .content-card {
        position: relative;
        transition: all 0.3s ease;
    }

    .content-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .content-card:hover::after {
        transform: scaleX(1);
    }

    .content-card:hover {
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.15);
    }

    /* Modal improvements */
    .modal-backdrop {
        backdrop-filter: blur(4px);
    }

    /* Beautiful scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #3b82f6, #2563eb);
        border-radius: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #2563eb, #1d4ed8);
    }

    /* Responsive icon sizing */
    @media (max-width: 640px) {
        .stat-icon-responsive {
            font-size: 3rem !important;
        }
    }

    @media (min-width: 641px) and (max-width: 1024px) {
        .stat-icon-responsive {
            font-size: 4rem !important;
        }
    }

    /* Smooth page transitions */
    main {
        animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- MAIN CONTENT -->
<main class="md:ml-64 pt-20 px-4 sm:px-6 lg:px-8 pb-24">

    <!-- Header -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800">
            Dashboard
        </h1>
        <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">
            Store and manage all information about computers, devices, software, licenses, warranties, vendors, and history.
        </p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 mb-6 sm:mb-8">
        <!-- Total Software -->
        <div id="btn_software_click" class="stat-card bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-all flex items-center justify-between cursor-pointer">
            <div class="relative z-10">
                <p class="text-gray-500 text-sm font-medium">Software Installed</p>
                <h3 id="totalSoftware" class="stat-number text-3xl font-bold text-gray-800 mt-1">320</h3>
                <div class="mt-2 flex items-center text-xs text-green-600" id="softwareChange">
                    <i class="bi bi-arrow-up mr-1"></i>
                    <span>12% increase</span>
                </div>
            </div>
            <div class="stat-icon stat-icon-responsive icon-gradient-indigo text-white text-6xl rounded-xl w-20 h-20 flex items-center justify-center">
                <i class="bi bi-cpu"></i>
            </div>
        </div>

        <!-- Active Licenses -->
        <div id="btn_licenses_click" class="stat-card bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-all flex items-center justify-between cursor-pointer">
            <div class="relative z-10">
                <p class="text-gray-500 text-sm font-medium">Active Licenses</p>
                <h3 id="activeLicenses" class="stat-number text-3xl font-bold text-gray-800 mt-1">89</h3>
                <div class="mt-2 flex items-center text-xs text-green-600" id="licensesChange">
                    <i class="bi bi-arrow-up mr-1"></i>
                    <span>5% increase</span>
                </div>
            </div>
            <div class="stat-icon stat-icon-responsive icon-gradient-green text-white text-6xl rounded-xl w-20 h-20 flex items-center justify-center">
                <i class="bi bi-key"></i>
            </div>
        </div>

        <!-- Warranty Alerts -->
        <div id="btn_warranty_alerts_click" class="stat-card bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-all flex items-center justify-between cursor-pointer">
            <div class="relative z-10">
                <p class="text-gray-500 text-sm font-medium">Warranty Alerts</p>
                <h3 id="warrantyAlerts" class="stat-number text-3xl font-bold text-gray-800 mt-1">12</h3>
                <div class="mt-2 flex items-center text-xs text-red-600" id="warrantyChange">
                    <i class="bi bi-exclamation-triangle mr-1"></i>
                    <span>3 expiring soon</span>
                </div>
            </div>
            <div class="stat-icon stat-icon-responsive icon-gradient-red text-white text-6xl rounded-xl w-20 h-20 flex items-center justify-center">
                <i class="bi bi-exclamation-circle"></i>
            </div>
        </div>

        <!-- Vendors -->
        <div id="btn_vendors_click" class="stat-card bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-all flex items-center justify-between col-span-1 sm:col-span-2 lg:col-span-1 cursor-pointer">
            <div class="relative z-10">
                <p class="text-gray-500 text-sm font-medium">Vendors</p>
                <h3 id="totalVendors" class="stat-number text-3xl font-bold text-gray-800 mt-1">42</h3>
                <div class="mt-2 flex items-center text-xs text-gray-600" id="vendorsChange">
                    <i class="bi bi-dash mr-1"></i>
                    <span>No change</span>
                </div>
            </div>
            <div class="stat-icon stat-icon-responsive icon-gradient-yellow text-white text-6xl rounded-xl w-20 h-20 flex items-center justify-center">
                <i class="bi bi-building"></i>
            </div>
        </div>

        <!-- Warranty Registered -->
        <div id="btn_registered_warranties_click" class="stat-card bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-all flex items-center justify-between col-span-1 sm:col-span-2 lg:col-span-1 cursor-pointer">
            <div class="relative z-10">
                <p class="text-gray-500 text-sm font-medium">Under Warranties</p>
                <h3 id="registeredWarranties" class="stat-number text-3xl font-bold text-gray-800 mt-1">275</h3>
                <div class="mt-2 flex items-center text-xs text-green-600" id="registeredChange">
                    <i class="bi bi-arrow-up mr-1"></i>
                    <span>8% increase</span>
                </div>
            </div>
            <div class="stat-icon stat-icon-responsive icon-gradient-orange text-white text-6xl rounded-xl w-20 h-20 flex items-center justify-center">
                <i class="bi bi-shield-check"></i>
            </div>
        </div>

        <!-- Borrowed -->
        <div id="btn_borrowed_click" class="stat-card bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-all flex items-center justify-between col-span-1 sm:col-span-2 lg:col-span-1 cursor-pointer">
            <div class="relative z-10">
                <p class="text-gray-500 text-sm font-medium">Borrowed</p>
                <h3 id="totalBorrowed" class="stat-number text-3xl font-bold text-gray-800 mt-1">42</h3>
                <div class="mt-2 flex items-center text-xs text-orange-600" id="borrowedOverdueText">
                    <i class="bi bi-exclamation-triangle mr-1"></i>
                    <span>5 overdue</span>
                </div>
            </div>
            <div class="stat-icon stat-icon-responsive icon-gradient-yellow text-white text-6xl rounded-xl w-20 h-20 flex items-center justify-center">
                <i class="bi bi-box-arrow-up-right"></i>
            </div>
        </div>

    </div>

    <!-- Additional Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">

        <!-- Recent Activity -->
        <div class="content-card bg-white p-5 rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-all">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="bi bi-clock-history text-blue-600 text-lg"></i>
                </div>
                <h2 class="text-lg font-semibold text-gray-800">Recent Activity</h2>
            </div>

            
            <!-- Activity Timeline -->
            <div class="mt-5 space-y-3">
                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="bi bi-plus-circle text-green-600 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p id="recentActivity" class="text-sm font-medium text-gray-900">New Asset Added</p>
                    </div>
                </div>

            </div>
        </div>

<!-- System Health -->
<div class="content-card bg-white p-5 rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-all">
  <div class="flex items-center justify-between mb-4">
    <div class="flex items-center">
      <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
        <i class="bi bi-heart-pulse text-green-600 text-lg"></i>
      </div>
      <h2 class="text-lg font-semibold text-gray-800">System Health</h2>
    </div>
    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1">
      <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
      Healthy
    </span>
  </div>
  <p class="text-gray-600 leading-relaxed mb-5">
    Monitor the overall status of your IT assets, including performance metrics, license compliance, warranty coverage, and pending maintenance tasks.
  </p>

  <!-- Metrics placeholder -->
  <div id="systemHealthMetrics" class="space-y-4"></div>
</div>




    </div>

</main>

<!-- Data Modal -->
<div id="dataModal" class="modal-backdrop fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 overflow-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-7xl relative mx-4 my-8 flex flex-col max-h-[90vh]">

<!-- Modal Header -->
<div class="flex items-center justify-between px-4 sm:px-6 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-t-2xl shadow-md shrink-0">
    
<!-- Left side: Icon + Title -->
<div class="flex items-center space-x-4">
  <!-- Icon container with circle background -->
  <div class="flex items-center justify-center w-16 h-16 bg-red-300 bg-opacity-80 rounded-full text-red-300 text-6xl animate-pulse">
    <i class="bi bi-cpu-fill" id="iconTitle"></i>
  </div>

  <!-- Title -->
  <h2 id="dataModalTitle" class="text-xl font-semibold text-white">
    Details
  </h2>
</div>

    <!-- Close button -->
    <button id="closeDataModal" class="text-white hover:bg-white hover:bg-opacity-20 p-2 rounded-lg transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>

        <!-- Table Container -->
        <div class="overflow-x-auto w-full flex-1 p-4 bg-gray-50 custom-scrollbar">
            <table id="dataModalTable" class="min-w-full text-sm border border-gray-200 rounded-lg">
                <thead id="dataModalHeader" class="bg-gradient-to-r from-blue-50 to-indigo-50 sticky top-0">
                    <!-- Headers injected dynamically -->
                </thead>
                <tbody id="dataModalBody" class="bg-white divide-y divide-gray-200">
                    <!-- Data injected dynamically -->
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- JavaScript for Modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const closeDataModal = document.getElementById('closeDataModal');
    const dataModal = document.getElementById('dataModal');

    if (closeDataModal) {
        closeDataModal.addEventListener('click', function() {
            dataModal.classList.add('hidden');
        });
    }

    // Close on outside click
    dataModal?.addEventListener('click', function(e) {
        if (e.target === dataModal) {
            dataModal.classList.add('hidden');
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !dataModal.classList.contains('hidden')) {
            dataModal.classList.add('hidden');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>