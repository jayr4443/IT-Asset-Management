<?php
include 'database_connection.php';      // Database connection
include 'response.php';   // Response class

// Centralized actions map
return [
    // FOR LOGIN AND USER
    'ldapAndLogin' => 'ldapAndLogin',
    // FOR MAINTENANCE
    'categoryInsert' => 'categoryInsert',
    'getCategories' => 'getCategories',
    'categoryUpdate' => 'categoryUpdate',
    'categoryDelete' => 'categoryDelete',
    'typeInsert' => 'typeInsert',
    'getAllTypes' => 'getAllTypes',
    'typeUpdate' => 'typeUpdate',
    'typeDelete' => 'typeDelete',
    // POPULATE DROPDOWN
    'retrievePopulateDropdown' => 'retrievePopulateDropdown',
    'getSoftwareApps' => 'getSoftwareApps',
    'getNextCBKSeries' => 'getNextCBKSeries',
    'getNextITDSeries' => 'getNextITDSeries',
    'selectMapping' => 'selectMapping',
    'getAssets' => 'getAssets',
    'updateMapping' => 'updateMapping',
    'deleteMapping' => 'deleteMapping',
    // FOR INVENTORY
    'insertAsset' => 'insertAsset',
    'InventoryCounts' => 'InventoryCounts',
    'getInventoryList' => 'getInventoryList',
    'deleteAsset' => 'deleteAsset',
    'getSpecsDevice' => 'getSpecsDevice',
    'getAdditionalSpecs' => 'getAdditionalSpecs',
    'getSoftwareInstalled' => 'getSoftwareInstalled',
    'updateSpecs' => 'updateSpecs',
    'getSpecsHistory' => 'getSpecsHistory',
    'getOtherDetails' => 'getOtherDetails',
    'deleteInstalledSoftware' => 'deleteInstalledSoftware',
    'addSoftwareInstalled' => 'addSoftwareInstalled',
    'getAssetsByStatus' => 'getAssetsByStatus',
    'getAuditTrail' => 'getAuditTrail',
    'otherDetailsUpdate' => 'otherDetailsUpdate',
    //FOR REALLOCATION
    'reAllocate' => 'reAllocate',
    //FOR DASHBOARD 
    'getDashboardCounts' => 'getDashboardCounts',
    'retrieveActivity' => 'retrieveActivity',
    'retrieveBorrowedDevice' => 'retrieveBorrowedDevice',
    'retrieveSoftware' => 'retrieveSoftware',
    'retrieveSoftwareByAsset' => 'retrieveSoftwareByAsset',
    'retrieveLicenses' => 'retrieveLicenses',
    'retrieveWarrantyAlerts' => 'retrieveWarrantyAlerts',
    'retrieveVendors' => 'retrieveVendors',
    'retrieveRegisteredWarranties' => 'retrieveRegisteredWarranties',
    'retrieveSystemHealth' => 'retrieveSystemHealth',
    //FOR REPORT
    'generateReport' => 'generateReport',
    'saveReportHistory' => 'saveReportHistory',
    'getReportHistory' => 'getReportHistory',
    'getDashboardStats' => 'getDashboardStats',
    'analyticsCountsRetrieve' => 'analyticsCountsRetrieve',
    'deleteReportHistory' => 'deleteReportHistory',
    // FOR NOTIFICATION
    'getUnreadExpiredNotifications' => 'getUnreadExpiredNotifications',
    'markNotificationsRead' => 'markNotificationsRead',
    // FOR SUMMARY 
    'getSummaryData' => 'getSummaryData',
    'getEmployeeAssets' => 'getEmployeeAssets',
    'getActivityLogsByEmployee' => 'getActivityLogsByEmployee',
    // FOR ADDITIONAL SPECS 
    'getSpecsAdditional' => 'getSpecsAdditional',
    'insertAdditionalSpecs' => 'insertAdditionalSpecs',
    'retrieveAdditionalSpecs' => 'retrieveAdditionalSpecs',
    'updateAdditionalSpecs' => 'updateAdditionalSpecs',
    'deleteAdditionalSpecs' => 'deleteAdditionalSpecs',
    // FOR EMPLOYEE LIST
    'getEmployeeData' => 'getEmployeeData',
    'insertEmployee' => 'insertEmployee',
    'updateEmployee' => 'updateEmployee',
    'deleteEmployee' => 'deleteEmployee',
];  
