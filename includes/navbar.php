
    <!-- TOP NAVIGATION -->
    <header>
        <nav class="fixed top-0 left-0 right-0 z-30 bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between px-3 sm:px-4 lg:px-8 py-2.5 sm:py-3">

                <!-- Sidebar toggle button at far left -->
                <button id="toggleSidebarBtn" 
                        aria-label="Toggle Sidebar"
                        class="md:hidden flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 bg-gray-100 hover:bg-gray-200 active:bg-gray-300 text-gray-700 rounded-lg shadow-sm transition-colors touch-manipulation">
                    <i class="bi bi-list text-xl sm:text-2xl"></i>
                </button>

                <!-- Logo/Title for larger screens -->
                <div class="hidden md:flex items-center gap-2 text-gray-800 font-semibold text-lg">
                    <i class="bi bi-laptop text-blue-600"></i>
                    <span>ITAMS</span>
                </div>

                <!-- Center spacer -->
                <div class="flex-1"></div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-1.5 sm:gap-2">

                    <!-- Category & Type Button -->
                    <button id="openMaintenanceModal" 
                            class="flex items-center justify-center gap-1.5 sm:gap-2 px-2.5 sm:px-4 py-2 bg-yellow-50 hover:bg-yellow-100 active:bg-yellow-200 text-yellow-700 border border-yellow-200 rounded-lg shadow-sm transition-colors touch-manipulation">
                        <span class="hidden lg:inline text-sm font-medium whitespace-nowrap">Category & Type</span>
                        <span class="hidden sm:inline lg:hidden text-xs font-medium">C&T</span>
                        <i class="bi bi-tools text-lg sm:text-xl"></i>
                    </button>

                    <!-- Maintenance Button -->
                    <button id="openSpecsModal" 
                            class="flex items-center justify-center gap-1.5 sm:gap-2 px-2.5 sm:px-4 py-2 bg-green-50 hover:bg-green-100 active:bg-green-200 text-green-700 border border-green-200 rounded-lg shadow-sm transition-colors touch-manipulation">
                        <span class="hidden lg:inline text-sm font-medium">Maintenance</span>
                        <span class="hidden sm:inline lg:hidden text-xs font-medium">Maint</span>
                        <i class="bi bi-card-list text-lg sm:text-xl"></i>
                    </button>

                    <!-- About Button -->
                    <a href="about.php"
                       target="_blank"
                       class="flex items-center justify-center gap-1.5 sm:gap-2 px-2.5 sm:px-4 py-2 bg-blue-50 hover:bg-blue-100 active:bg-blue-200 text-blue-700 border border-blue-200 rounded-lg shadow-sm transition-colors touch-manipulation">
                        <span class="hidden sm:inline text-xs lg:text-sm font-medium">About</span>
                        <i class="bi bi-info-circle text-lg sm:text-xl"></i>
                    </a>

                    <!-- Logout Button -->
                    <button id="logoutBtn"
                            class="flex items-center justify-center gap-1.5 sm:gap-2 px-2.5 sm:px-4 py-2 bg-red-50 hover:bg-red-100 active:bg-red-200 text-red-700 border border-red-200 rounded-lg shadow-sm transition-colors touch-manipulation">
                        <span class="hidden sm:inline text-xs lg:text-sm font-medium">Logout</span>
                        <i class="bi bi-box-arrow-right text-lg sm:text-xl"></i>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Responsive Maintenance Modal -->
    <div id="maintenanceModal" 
         class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
        
        <!-- Modal slides up from bottom on mobile, centered on desktop -->
        <div class="bg-white rounded-t-2xl sm:rounded-xl shadow-2xl w-full sm:max-w-lg md:max-w-2xl max-h-[90vh] sm:max-h-[85vh] overflow-hidden flex flex-col animate-slideUp sm:animate-none">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-3.5 sm:px-6 sm:py-4">
                <h2 class="text-white font-bold text-base sm:text-lg flex items-center gap-2">
                    <i class="bi bi-gear-fill text-lg sm:text-xl"></i> 
                    <span>Maintenance</span>
                </h2>
                <button id="closeMaintenanceModal" 
                        class="text-white p-2 hover:bg-white hover:bg-opacity-20 active:bg-opacity-30 rounded-lg transition-colors touch-manipulation">
                    <i class="bi bi-x-lg text-lg sm:text-xl"></i>
                </button>
            </div>

            <!-- Tabs -->
            <div class="flex border-b border-gray-200 bg-gray-50">
                <button class="maintenanceTab activeTab flex-1 text-center py-3 sm:py-3.5 font-semibold text-sm sm:text-base text-blue-600 border-b-2 border-blue-600 transition-colors touch-manipulation"
                        data-tab="categoryTab">
                    <i class="bi bi-folder-fill mr-1 sm:mr-2"></i> 
                    <span>Category</span>
                </button>
                <button class="maintenanceTab flex-1 text-center py-3 sm:py-3.5 font-semibold text-sm sm:text-base text-gray-600 hover:text-blue-600 hover:bg-gray-100 transition-colors touch-manipulation"
                        data-tab="typeTab">
                    <i class="bi bi-box-fill mr-1 sm:mr-2"></i> 
                    <span>Type</span>
                </button>
            </div>

            <!-- Tab Content with custom scrollbar -->
            <div class="flex-1 overflow-y-auto custom-scrollbar px-4 py-4 sm:px-6 sm:py-6 space-y-4">

                <!-- CATEGORY TAB -->
                <div id="categoryTab" class="maintenanceContent">

                    <!-- Add Category -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 sm:p-4 space-y-2.5 sm:space-y-0 sm:flex sm:gap-3">
                        <input id="newCategoryInput" 
                               type="text"
                               class="w-full sm:flex-1 border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow"
                               placeholder="Enter category name...">
                        <button id="addCategoryBtn"
                                class="w-full sm:w-auto bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 active:bg-blue-800 font-semibold text-sm transition-colors shadow-sm touch-manipulation">
                            <i class="bi bi-plus-circle mr-1"></i> Add Category
                        </button>
                    </div>

                    <!-- Existing Categories -->
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <h3 class="font-semibold text-gray-700 text-sm sm:text-base flex items-center gap-2">
                                <i class="bi bi-list-ul"></i> 
                                <span>Categories</span>
                            </h3>
                            <span id="categoryCount" class="text-xs bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full font-medium">
                                0 items
                            </span>
                        </div>
                        <ul id="categoryList" class="space-y-2">
                            <!-- Category items will be injected here -->
                        </ul>
                    </div>
                </div>

                <!-- TYPE TAB -->
                <div id="typeTab" class="maintenanceContent hidden">

                    <!-- Add Type -->
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 sm:p-4 space-y-2.5">
                        <select id="typeCategoryDropdown"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-shadow">
                            <option value="">Select Category</option>
                        </select>
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <input id="newTypeInput" 
                                   type="text"
                                   class="flex-1 border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-shadow"
                                   placeholder="Enter type name...">
                            <button id="addTypeBtn"
                                    class="w-full sm:w-auto bg-purple-600 text-white px-5 py-2.5 rounded-lg hover:bg-purple-700 active:bg-purple-800 font-semibold text-sm transition-colors shadow-sm touch-manipulation">
                                <i class="bi bi-plus-circle mr-1"></i> Add Type
                            </button>
                        </div>
                    </div>

                    <!-- Search -->
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" 
                               id="typeSearch" 
                               placeholder="Search types..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-shadow">
                    </div>

                    <!-- Existing Types -->
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <h3 class="font-semibold text-gray-700 text-sm sm:text-base flex items-center gap-2">
                                <i class="bi bi-grid-3x3-gap"></i> 
                                <span>Types</span>
                            </h3>
                            <span id="typeCount" class="text-xs bg-purple-100 text-purple-700 px-2.5 py-1 rounded-full font-medium">
                                0 items
                            </span>
                        </div>
                        <ul id="typeList" class="space-y-2">
                            <!-- Type items will be injected here -->
                        </ul>
                        <!-- Pagination -->
                        <div id="typePagination" class="flex flex-wrap gap-2 justify-center mt-4"></div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer - Sticky at bottom -->
            <div class="flex justify-end items-center gap-2 px-4 py-3 sm:px-6 sm:py-4 border-t border-gray-200 bg-gray-50">
                <button id="closeMaintenanceFooter"
                        class="w-full sm:w-auto bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 active:bg-blue-800 font-semibold text-sm transition-colors shadow-sm flex items-center justify-center gap-2 touch-manipulation">
                    <i class="bi bi-check-circle-fill"></i> 
                    <span>Done</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        // Modal functionality
        const maintenanceModal = document.getElementById('maintenanceModal');
        const openMaintenanceModal = document.getElementById('openMaintenanceModal');
        const closeMaintenanceModal = document.getElementById('closeMaintenanceModal');
        const closeMaintenanceFooter = document.getElementById('closeMaintenanceFooter');

        function openModal() {
            maintenanceModal.classList.remove('hidden');
            document.body.classList.add('modal-open');
        }

        function closeModal() {
            maintenanceModal.classList.add('hidden');
            document.body.classList.remove('modal-open');
        }

        openMaintenanceModal.addEventListener('click', openModal);
        closeMaintenanceModal.addEventListener('click', closeModal);
        closeMaintenanceFooter.addEventListener('click', closeModal);

        // Close modal when clicking outside
        maintenanceModal.addEventListener('click', (e) => {
            if (e.target === maintenanceModal) {
                closeModal();
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !maintenanceModal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Tab switching
        const maintenanceTabs = document.querySelectorAll('.maintenanceTab');
        const maintenanceContents = document.querySelectorAll('.maintenanceContent');

        maintenanceTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetTab = tab.dataset.tab;
                
                // Remove active class from all tabs
                maintenanceTabs.forEach(t => {
                    t.classList.remove('activeTab', 'text-blue-600', 'border-blue-600');
                    t.classList.add('text-gray-600');
                });
                
                // Add active class to clicked tab
                tab.classList.add('activeTab', 'text-blue-600', 'border-blue-600');
                tab.classList.remove('text-gray-600');
                
                // Hide all content
                maintenanceContents.forEach(content => {
                    content.classList.add('hidden');
                });
                
                // Show target content
                document.getElementById(targetTab).classList.remove('hidden');
            });
        });

        // Logout functionality
// Logout functionality using NotificationManager
const logoutBtn = document.getElementById('logoutBtn');
logoutBtn.addEventListener('click', async function () {
  // Show confirmation using your NotificationManager
  const confirmed = await NotificationManager.confirm("Are you sure you want to logout?", {
    type: "warning",
    confirmLabel: "Logout",
    cancelLabel: "Cancel",
  });

  if (confirmed) {
    // Remove userData from localStorage
    localStorage.removeItem('userData');

    // Show success notification
    NotificationManager.success("Logged out successfully!");

    // Redirect to login page after a short delay to let the notification show
    setTimeout(() => {
      window.location.href = '/ITAMS/pages/user/login.php';
    }, 2000); // 1 second delay
  } else {
    // Optional: show info notification when user cancels
    NotificationManager.info("Logout cancelled");
  }
});


        // Sidebar toggle (placeholder)
        const toggleSidebarBtn = document.getElementById('toggleSidebarBtn');
        toggleSidebarBtn.addEventListener('click', function() {
            // Add your sidebar toggle logic here
          //  console.log('Sidebar toggle clicked');
            // alert('Sidebar toggle functionality - connect to your sidebar element');
        });

        // Demo: Add some sample categories
        const categoryList = document.getElementById('categoryList');
        const categoryCount = document.getElementById('categoryCount');
        const categories = ['Laptops', 'Desktops', 'Monitors', 'Peripherals'];

        function renderCategories() {
            categoryList.innerHTML = categories.map((cat, index) => `
                <li class="flex items-center justify-between bg-gray-50 hover:bg-gray-100 p-3 rounded-lg border border-gray-200 transition-colors">
                    <span class="text-sm font-medium text-gray-700 flex items-center gap-2">
                        <i class="bi bi-folder text-blue-600"></i>
                        ${cat}
                    </span>
                    <div class="flex gap-2">
                        <button class="text-blue-600 hover:text-blue-700 p-1.5 hover:bg-blue-50 rounded transition-colors touch-manipulation">
                            <i class="bi bi-pencil text-sm"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-700 p-1.5 hover:bg-red-50 rounded transition-colors touch-manipulation">
                            <i class="bi bi-trash text-sm"></i>
                        </button>
                    </div>
                </li>
            `).join('');
            categoryCount.textContent = `${categories.length} items`;
        }

        renderCategories();

        // Add Category
        const addCategoryBtn = document.getElementById('addCategoryBtn');
        const newCategoryInput = document.getElementById('newCategoryInput');

        addCategoryBtn.addEventListener('click', () => {
            const value = newCategoryInput.value.trim();
            if (value) {
                categories.push(value);
                renderCategories();
                newCategoryInput.value = '';
            }
        });

        // Add on Enter key
        newCategoryInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                addCategoryBtn.click();
            }
        });
    </script>

    <style>
        /* Slide up animation for mobile modal */
        @keyframes slideUp {
            from {
                transform: translateY(100%);
            }
            to {
                transform: translateY(0);
            }
        }

        .animate-slideUp {
            animation: slideUp 0.3s ease-out;
        }

        @media (min-width: 640px) {
            .animate-slideUp {
                animation: none;
            }
        }
    </style>
