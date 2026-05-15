<!-- SIDEBAR -->
<aside id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-white border-r border-gray-200 shadow-sm pt-6 px-4 z-30
              transform -translate-x-full md:translate-x-0 transition-transform duration-300 overflow-y-auto">

    <!-- Sidebar Header -->
    <div class="mb-6 px-2 flex items-center space-x-2">
        <i class="bi bi-box-seam text-2xl text-blue-600"></i>
        <h2 class="text-xl font-bold text-gray-800 menu-text">ITAMS</h2>
    </div>

    <!-- Sidebar Menu -->
    <nav class="space-y-2">
        <?php
        $page = $_GET['page'] ?? 'dashboard.view';
        $menu_items = [
            'dashboard.view' => ['icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
            'inventory.view' => ['icon' => 'bi-box-seam', 'label' => 'Inventory'],
            'reports.view'   => ['icon' => 'bi-file-earmark-text', 'label' => 'Reports'],
            'analytics.view' => ['icon' => 'bi-graph-up', 'label' => 'Analytics'],
            'summary.view'     => ['icon' => 'bi-people', 'label' => 'Summary'],
            'masterlist.view'     => ['icon' => 'bi-list-task', 'label' => 'Master List'],
        ];

        foreach ($menu_items as $key => $item):
            $isActive = $page === $key;
            $linkClasses = $isActive
                ? 'flex items-center px-4 py-3 rounded-lg border-l-4 bg-blue-100 text-blue-600 border-blue-500 transition-base'
                : 'flex items-center px-4 py-3 rounded-lg border-l-4 text-gray-600 hover:bg-gray-100 hover:border-gray-300 transition-base';
        ?>
        <a href="structure.php?page=<?= $key ?>" class="<?= $linkClasses ?>">
            <i class="bi <?= $item['icon'] ?> text-lg me-3"></i>
            <span class="font-medium menu-text"><?= $item['label'] ?></span>
        </a>
        <?php endforeach; ?>
    </nav>
</aside>
