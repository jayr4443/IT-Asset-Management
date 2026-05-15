
<!-- Floating Create Ticket Button -->
<button 
    id="addAssetButton"
    class="btn btn-primary shadow-lg fixed bottom-6 right-6 w-14 h-14 rounded-full flex items-center justify-center z-50">
    <i class="bi bi-plus-lg text-2xl"></i>
</button>

<!-- Add New Asset Modal -->
<div id="addAssetModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl max-h-[98vh] overflow-y-auto animate-fadeIn">

        <!-- Modal Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 md:px-8 py-4 flex items-center justify-between rounded-t-xl z-10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-plus-circle text-xl md:text-2xl text-blue-600"></i>
                </div>
                <div>
                    <h2 class="text-xl md:text-2xl font-semibold text-gray-900">Add New Asset</h2>
                    <p class="text-xs md:text-sm text-gray-500">Fill in the details to add a new asset</p>
                </div>
            </div>
            <button id="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors p-2 hover:bg-gray-100 rounded-lg">
                <i class="bi bi-x-lg text-lg"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="addAssetForm" class="px-6 md:px-8 py-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <select id="categoryDropdown" name="category" required class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white transition-all"></select>
                        <i class="bi bi-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Device type <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-laptop absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <select id="typeDropdown" name="type" required class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white transition-all"></select>
                        <i class="bi bi-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Asset Tag -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Asset tag <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-box-seam absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="assetTag" name="assetTag" placeholder="e.g., LPT-001" required class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">This is the automatically generated unique identifier for the asset.</p>
                </div>

                <!-- Assigned To -->
                <div id="assignedToContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Assigned To <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="bi bi-person absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="assignedTo" name="assignedTo" placeholder="Unassigned" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly>
                            <button id="btnSelectEmployee" type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-blue-500"><i class="bi bi-plus-circle"></i></button>
                    </div>
                </div>

                <input type="text" id="assignedEmpid" name="assignedEmpid" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" hidden>


                <!-- BRAND -->
                <!-- <div id="brandItem">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Brand <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="bi bi-cpu absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="brand" name="brand" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div> -->

                <!-- Model -->
                <div id="modelItem">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Model <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="bi bi-cpu absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="model" name="model" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div>


<div id="brandTypeSection">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Asset brand & Asset type <span class="text-red-500">*</span>
    </label>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

        <!-- Brand -->
        <div class="relative" id="brandContainer">
            <i class="bi bi-laptop absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <select id="brandDropdown"
                class="w-full pl-10 pr-10 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </select>
            <i class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </div>

        <!-- Type -->
        <div class="relative" id="typeContainer">
            <i class="bi bi-grid absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <select id="assetTypeDropdown"
                class="w-full pl-10 pr-10 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </select>
            <i class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </div>

    </div>
</div>

                <!-- Hostname -->
                <div id = "containerHostname">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Hostname <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-box-seam absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="hostname" name="hostname" placeholder="e.g., CBK-01-001" required class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Enter a descriptive name for the asset</p>
                </div>

                <!-- Processor -->
                <div id="processorContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Processor</label>
                    <div class="relative">
                        <i class="bi bi-cpu absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="hidden" id="processor_id">
                        <input type="text" id="processor" name="processor" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly>
                            <button id="btnSelectProcessor" type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-blue-500"><i class="bi bi-plus-circle"></i></button>
                    </div>
                </div>

                <!-- GPU -->
                <div id="GPUContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">GPU</label>
                    <div class="relative">
                        <i class="bi bi-gpu-card absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="hidden" id="gpu_id">
                        <input type="text" id="gpu" name="gpu" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly>
                            <button id="btnSelectGPU" type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-blue-500"><i class="bi bi-plus-circle"></i></button>

                    </div>
                </div>

                <!-- RAM -->
                <div id="RAMContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">RAM</label>
                    <div class="relative">
                        <i class="bi bi-memory absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="hidden" id="ram_id">
                        <input type="text" id="ram" name="ram" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly>
                            <button id="btnSelectRAM" type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-blue-500"><i class="bi bi-plus-circle"></i></button>

                    </div>
                </div>


                <!-- SSD -->
                <div id="SSDContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">SSD</label>
                    <div class="relative">
                        <i class="bi bi-laptop absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="hidden" id="ssd_id">
                        <input type="text" id="ssd" name="ssd" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly>
                            <button id="btnSelectSSD" type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-blue-500"><i class="bi bi-plus-circle"></i></button>
                    </div>
                </div>

                <!-- HDD -->
                <div id="HDDContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">HDD</label>
                    <div class="relative">
                        <i class="bi bi-laptop absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="hidden" id="hdd_id">
                        <input type="text" id="hdd" name="hdd" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly>
                            <button id="btnSelectHDD" type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-blue-500"><i class="bi bi-plus-circle"></i></button>
                    </div>
                </div>

                <!-- Software Application -->
                <div id="softwareAppContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Software Application<span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="bi bi-file-earmark-code absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="hidden" id="softwareApp_id">
                        <textarea type="text" id="softwareApp" name="softwareApp" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly></textarea>
                            <button id="btnSelectSoftwareApp" type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-blue-500"><i class="bi bi-plus-circle"></i></button>
                    </div>
                </div>

                <!-- MAC Address -->
                <!-- <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mac Address <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-hash absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="macAddress" name="macAddress" placeholder="A4-6B-B6-A7-96-44" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div> -->

                <!-- Storage -->
                <!-- <div id="storageContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Storage</label>
                    <div class="relative">
                        <i class="bi bi-hdd-stack absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="storage" name="storage" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly>
                    </div>
                </div>
                 -->
                <!-- Serial Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Serial Number <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-hash absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="serialNumber" name="serialNumber" placeholder="SN123456789" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div>

                                <!-- Value -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Value (&#x20B1;) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-cash-stack absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="number" id="value" name="value" placeholder="1000" min="0" step="0.01" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div>

                <!-- OS Version -->
                <div id="OSVersionContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">OS Version</label>
                    <div class="relative">
                        <i class="bi bi-file-earmark-text absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="osVersion" name="osVersion" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div>

                <!-- OS License key -->
                <div id="OSLicenseKeyContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">OS License key</label>
                    <div class="relative">
                        <i class="bi bi-file-earmark-text absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="osLicensekey" name="osLicensekey" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div>

                
                <!-- Location -->
                <div id="locationContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Location <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-geo-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <select id="location" name="location" required class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white transition-all">
                            <option value="Binondo">Binondo</option>
                            <option value="Tambo">Tambo</option>
                            <option value="Mayapa">Mayapa</option>
                            <option value="Cebu">Cebu</option>
                        </select>
                        <i class="bi bi-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Status -->
                <div id="statusContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-info-circle absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <select id="status" name="status" required class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white transition-all">
                            <option value="Reserved">Reserved</option>
                            <option value="Deployed">Deployed</option>
                            <option value="Spare">Spare</option>
                            <!-- <option value="Borrowed">Borrowed</option> -->
                            <option value="Retired">Retired</option>
                        </select>
                        <i class="bi bi-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Condition -->
                <!-- <div id="conditionContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Condition <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-2">
                        <label class="flex-1 relative cursor-pointer">
                            <input type="radio" name="condition" value="Brand new" class="peer sr-only" required>
                            <div class="px-4 py-2.5 border-2 border-gray-300 rounded-lg text-center text-sm font-medium text-gray-700 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 transition-all hover:border-gray-400">
                                Brand new
                            </div>
                        </label>
                        <label class="flex-1 relative cursor-pointer">
                            <input type="radio" name="condition" value="Operational" class="peer sr-only" checked>
                            <div class="px-4 py-2.5 border-2 border-gray-300 rounded-lg text-center text-sm font-medium text-gray-700 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition-all hover:border-gray-400">
                                Operational
                            </div>
                        </label>
                        <label class="flex-1 relative cursor-pointer">
                            <input type="radio" name="condition" value="Existing" class="peer sr-only">
                            <div class="px-4 py-2.5 border-2 border-gray-300 rounded-lg text-center text-sm font-medium text-gray-700 peer-checked:border-yellow-500 peer-checked:bg-yellow-50 peer-checked:text-yellow-700 transition-all hover:border-gray-400">
                                Existing
                            </div>
                        </label>
                        <label class="flex-1 relative cursor-pointer">
                            <input type="radio" name="condition" value="Unused" class="peer sr-only">
                            <div class="px-4 py-2.5 border-2 border-gray-300 rounded-lg text-center text-sm font-medium text-gray-700 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700 transition-all hover:border-gray-400">
                                Unused
                            </div>
                        </label>
                    </div>
                </div> -->

                <!-- Vendor -->
                <div id="vendorContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Vendor <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="bi bi-hash absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="hidden" id="vendor_id">
                        <input type="text" id="vendor" name="vendor" placeholder="" class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" readonly>
                            <button id="btnSelectVendor" type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-blue-500"><i class="bi bi-plus-circle"></i></button>
                    </div>
                </div>

                
<!-- Purchase Date -->
<div class="mt-2">
    <label class="block text-sm font-medium text-gray-700 mb-2">Purchase Date</label>
    <div class="relative">
        <i class="bi bi-calendar-event absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input 
            type="text" 
            id="purchaseDate" 
            name="purchaseDate" 
            placeholder="Set purchase date"
            class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        >
    </div>
</div>

<!-- Warranty Date -->
<div class="mt-2">
    <label class="block text-sm font-medium text-gray-700 mb-2">Warranty Date</label>
    <div class="relative">
        <i class="bi bi-calendar-event absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input 
            type="text" 
            id="warrantyDate" 
            name="warrantyDate" 
            placeholder="Set warranty date"
            class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        >
    </div>
</div>

<!-- Receive Date -->
<div class="mt-2" id="receiveDateContainer">
    <label class="block text-sm font-medium text-gray-700 mb-2">Receive Date</label>
    <div class="relative">
        <i class="bi bi-calendar-event absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input 
            type="text" 
            id="receiveDate" 
            name="receiveDate" 
            placeholder="Set receive date"
            class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        >
    </div>
</div>

<!-- Deployment Date -->
<div class="mt-2" id="deploymentDateContainer">
    <label class="block text-sm font-medium text-gray-700 mb-2">Deployment Date</label>
    <div class="relative">
        <i class="bi bi-calendar-event absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input 
            type="text" 
            id="deploymentDate" 
            name="deploymentDate" 
            placeholder="Set deployment date"
            class="uppercase w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        >
    </div>
</div>


                <!-- Notes (Full Width) -->
                <div class="md:col-span-2" id="notesContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Notes <span class="text-red-500">Optional</span>
                    </label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Add any additional information about the asset..." class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"></textarea>
                </div>

            </div>

            <!-- Modal Footer inside form -->
            <div class="sticky bottom-0 bg-gray-50 px-6 md:px-8 py-4 flex items-center justify-end gap-3 rounded-b-xl border-t border-gray-200">
                <button type="button" id="cancelBtn" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">Cancel</button>
                <button type="button" id="submitBtnNewAsset" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-all flex items-center gap-2 shadow-sm hover:shadow-md">
                    <i class="bi bi-check-lg"></i> Add Asset
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Main Select Modal -->
<div class="modal fade" id="selectModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Select Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <!-- Tabs -->
        <ul class="nav nav-tabs justify-content-between align-items-center" id="modalTabs">
          <div class="d-flex">
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" data-tab="Employee" href="#tabEmployee">Employee</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" data-tab="Processor" href="#tabProcessor">Processor</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" data-tab="GPU" href="#tabGPU">GPU</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" data-tab="RAM" href="#tabRAM">RAM</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" data-tab="SSD" href="#tabSSD">SSD</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" data-tab="HDD" href="#tabHDD">HDD</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" data-tab="SoftwareApp" href="#tabSoftwareApp">Software App</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" data-tab="Vendor" href="#tabVendor">Vendor</a></li>
          </div>

          <button class="btn btn-success btn-sm" id="btnAddNew">
            <i class="bi bi-plus-circle"></i> Add New
          </button>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content mt-3">

          <!-- Employee -->
<div class="tab-pane fade show active" id="tabEmployee">
  <table id="tblEmployeeTable" class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th style="display:none">id</th>
        <th>Employee Name</th>
        <th>Department</th>
        <th>Employee ID</th>
        <th>Select</th>
      </tr>
    </thead>
    <tbody id="tblEmployee"></tbody>
  </table>
</div>

<!-- Processor -->
<div class="tab-pane fade" id="tabProcessor">
  <table id="tblProcessorTable" class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th hidden>id</th>
        <th>Processor Model</th>
        <th>Cores</th>
        <th>Select</th>
      </tr>
    </thead>
    <tbody id="tblProcessor"></tbody>
  </table>
</div>

<!-- GPU -->
<div class="tab-pane fade" id="tabGPU">
  <table id="tblGPUTable" class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th hidden>id</th>
        <th>GPU Model</th>
        <th>Memory</th>
        <th>Select</th>
      </tr>
    </thead>
    <tbody id="tblGPU"></tbody>
  </table>
</div>

<!-- RAM -->
<div class="tab-pane fade" id="tabRAM">
  <table id="tblRAMTable" class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th hidden>id</th>
        <th>RAM Size</th>
        <th>Type</th>
        <th>Select</th>
      </tr>
    </thead>
    <tbody id="tblRAM"></tbody>
  </table>
</div>

<!-- SSD -->
<div class="tab-pane fade" id="tabSSD">
  <table id="tblSSDTable" class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th hidden>id</th>
        <th>Capacity</th>
        <th>SSD Model</th>
        <th>Select</th>
      </tr>
    </thead>
    <tbody id="tblSSD"></tbody>
  </table>
</div>

<!-- HDD -->
<div class="tab-pane fade" id="tabHDD">
  <table id="tblHDDTable" class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th hidden>id</th>
        <th>Capacity</th>
        <th>HDD Model</th>
        <th>Select</th>
      </tr>
    </thead>
    <tbody id="tblHDD"></tbody>
  </table>
</div>

<!-- Software App -->
<div class="tab-pane fade" id="tabSoftwareApp">
  
  <!-- Responsive wrapper -->
  <div class="table-responsive">
    <table id="tblSoftwareAppTable" class="table table-striped table-hover align-middle text-nowrap">
      <thead class="table-dark">
        <tr>
          <th hidden>id</th>
          <th>Software Name</th>
          <th>Email</th>
          <th>Subscription ID</th>
          <th>Contract</th>
          <th>Expiration Date</th>
          <th>Reseller</th>
          <th>Select</th>
        </tr>
      </thead>
      <tbody id="tblSoftwareApp"></tbody>
    </table>
  </div>

</div>
<!-- Vendor -->
<div class="tab-pane fade" id="tabVendor">
  <table id="tblVendorTable" class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th hidden>id</th>
        <th>Vendor Name</th>
        <th>Location</th>
        <th>Contact Person</th>
        <th>Contact No.</th>
        <th>Contact Email</th>
        <th>Telephone</th>
        <th>Select</th>
      </tr>
    </thead>
    <tbody id="tblVendor"></tbody>
  </table>
</div>


        </div><!-- /tab-content -->

      </div><!-- /modal-body -->
    </div>
  </div>
</div>

<!-- Add New Modal -->
<div class="modal fade" id="modalAddNew" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="addNewTitle">Add New</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="addNewForm"></form>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" id="btnSaveNew">Save</button>
      </div>

    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="bg-white border-t border-gray-200 py-4 text-gray-500 text-sm
               fixed bottom-0 w-full md:w-[calc(100%-16rem)] md:ml-64 transition-all flex justify-center items-center">
    <div class="text-center px-4">
        &copy; 2026 ITAMS. All rights reserved.
    </div>
</footer>


<?php ob_end_flush(); ?>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<!-- <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script> -->
 <script src="https://cdn.datatables.net/colreorder/1.6.2/js/dataTables.colReorder.min.js"></script>
 <script src="https://cdn.datatables.net/colresize/1.2.0/dataTables.colResize.min.js"></script>
<!-- Tailwind CSS (CDN) -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Bootstrap 5 JS (required for modal, tabs, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Include Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- CUSTOM JS -->
<script src="assets/js/ajaxManager.js"></script>
<script src="assets/js/notificationManager.js"></script>
<script src="assets/js/ajax-global.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/selectMapping.js"></script>
<!-- FOR POPULATE DROPDOWN  -->
<script src="assets/js/populateDropdown.js"></script>
<!-- FOR DASHBOARD -->
<script src="assets/js/dashboard/dashboardCounts.js"></script>
<!-- FOR ANALYTICS -->
<script src="assets/js/analytics/analyticsCounts.js"></script>
<!-- FOR INVENTORY -->
<script src="assets/js/inventory/tableChartManager.js"></script>
<script src="assets/js/inventory/inventory.js"></script>
<script src="assets/js/inventory/inventory_insert.js"></script>
<!-- FOR REPORT -->
<script src="assets/js/report/grt_report.js"></script>
<!-- FOR MAINTENANCE -->
<script src="assets/js/maintenance/maintenance.js"></script>
<!-- FOR TABLE -->
<script src="assets/js/table/table_assets.js"></script>
<!-- FOR SUMMARY -->
<script src="assets/js/summary/summary.js"></script>
<!-- FOR EMPLOYEE MASTER LIST -->
<script src="assets/js/masterlist/masterlist.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const toggleBtn = document.getElementById("toggleSidebarBtn");
    const sidebar = document.getElementById("sidebar");
    const footer = document.querySelector("footer");

    if (!toggleBtn || !sidebar || !footer) return;

    let isOpen = window.innerWidth >= 768;

    const updateFooter = () => {
        const sidebarWidth = sidebar.offsetWidth;

        if (window.innerWidth >= 768) {
            footer.style.width = isOpen ? `calc(100% - ${sidebarWidth}px)` : '100%';
            footer.style.marginLeft = isOpen ? `${sidebarWidth}px` : '0';
        } else {
            footer.style.width = '100%';
            footer.style.marginLeft = '0';
        }
    };

    const updateSidebar = () => {
        if (window.innerWidth >= 768) {
            sidebar.classList.toggle("-translate-x-full", !isOpen);
            sidebar.classList.toggle("translate-x-0", isOpen);
        } else {
            sidebar.classList.add("-translate-x-full");
            sidebar.classList.remove("translate-x-0");
            isOpen = false;
        }
        updateFooter();
    };

    toggleBtn.addEventListener("click", () => {
        isOpen = !isOpen;
        sidebar.classList.toggle("-translate-x-full");
        sidebar.classList.toggle("translate-x-0");
        updateFooter();
    });

    // Close sidebar on mobile when clicking outside
    document.addEventListener("click", (e) => {
        if (window.innerWidth < 768 && isOpen &&
            !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            isOpen = false;
            sidebar.classList.add("-translate-x-full");
            sidebar.classList.remove("translate-x-0");
            updateFooter();
        }
    });

    window.addEventListener("resize", () => {
        updateSidebar();
    });

    // Initial setup
    updateSidebar();
});
</script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>


</body>
</html>