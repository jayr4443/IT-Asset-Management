$(function () {
  window.requireBrandTypes = [1, 2, 4, 8];
  // window.selectedCondition = "";

  // Track condition properly
  // $('input[name="condition"]').on("change", function () {
  //   window.selectedCondition = $(this).val();
  // });

  // ================================
  // REQUIRED FIELD DEFINITIONS
  // ================================
  const baseRequiredFields = [
    { key: "categoryDropdown", label: "Category" },
    { key: "assetTag", label: "Asset tag" },
    // { key: "notes", label: "Notes" },
    // { key: "condition", label: "Condition" },
  ];

  const hardwareRequiredFields = [
    { key: "typeDropdown", label: "Device type" },
    // { key: "assignedTo", label: "Assigned to" },
    // { key: "brand", label: "Brand" },
    // { key: "model", label: "Model" },
    { key: "serialNumber", label: "Serial number" },
    { key: "value", label: "Value" },
    { key: "location", label: "Location" },
    { key: "status", label: "Status" },
    { key: "vendor", label: "Vendor" },
    // { key: "purchaseDate", label: "Purchase date" },
    // { key: "warrantyDate", label: "Warranty date" },
    // { key: "receiveDate", label: "Receive date" },
    // { key: "deploymentDate", label: "Deployment date" },
  ];

  const specRequiredFields = [
    { key: "hostname", label: "Hostname" },
    { key: "processor", label: "Processor" },
    { key: "gpu", label: "GPU" },
    { key: "ram", label: "RAM" },
    { key: "ssd", label: "SSD" },
    { key: "hdd", label: "HDD" },
    { key: "osVersion", label: "OS version" },
    { key: "osLicensekey", label: "OS license key" },
  ];

  function validateFields(data, fields) {
    for (let field of fields) {
      let value = data[field.key];
      if (!value || value.toString().trim() === "") {
        NotificationManager.info(`${field.label} is required.`);
        return false;
      }
    }
    return true;
  }

  $("#submitBtnNewAsset").on("click", function (e) {
    e.preventDefault();

    let categoryDropdown = Number($("#categoryDropdown").val()) || null;
    let typeDropdown = Number($("#typeDropdown").val()) || null;
    let isSoftwareCategory = categoryDropdown === 2;

    let assetData = {
      categoryDropdown,
      typeDropdown,
      assetTag: $("#assetTag").val().trim(),
      assignedTo: $("#assignedTo").val(),
      assignedEmpid: $("#assignedEmpid").val(),
      brand: $("#brand").val(),
      model: $("#model").val(),
      serialNumber: $("#serialNumber").val(),
      macAddress: $("#macAddress").val(),
      value: $("#value").val(),
      location: $("#location").val(),
      status: $("#status").val(),
      vendor: $("#vendor_id").val(),
      purchaseDate: $("#purchaseDate").val(),
      warrantyDate: $("#warrantyDate").val(),
      receiveDate: $("#receiveDate").val(),
      deploymentDate: $("#deploymentDate").val(),
      notes: $("#notes").val(),
      // condition: window.selectedCondition,
    };

    // Validate warranty date is strictly after purchase date
    if (assetData.purchaseDate && assetData.warrantyDate) {
      const purchaseDate = parseDateLocal(assetData.purchaseDate);
      const warrantyDate = parseDateLocal(assetData.warrantyDate);
      if (warrantyDate <= purchaseDate) {
        NotificationManager.info("Warranty date must be after purchase date.");
        return; // stop submission
      }
    }
    // ==============================
    // Validate BASE fields (always)
    // ==============================
    if (!validateFields(assetData, baseRequiredFields)) return;

    // ==============================
    // Hardware-only validation
    // ==============================
    if (!isSoftwareCategory) {
      if (!validateFields(assetData, hardwareRequiredFields)) return;
    }

    // ==============================
    // Specs validation (only when required)
    // ==============================
    if (
      !isSoftwareCategory &&
      window.requireBrandTypes.includes(typeDropdown)
    ) {
      Object.assign(assetData, {
        hostname: $("#hostname").val(),
        processor: $("#processor_id").val(),
        gpu: $("#gpu_id").val(),
        ram: $("#ram_id").val(),
        ssd: $("#ssd_id").val(),
        hdd: $("#hdd_id").val(),
        osVersion: $("#osVersion").val(),
        osLicensekey: $("#osLicensekey").val(),
        softwareApp: ($("#softwareApp_id").val() || "")
          .split(",")
          .filter(Boolean)
          .map(Number),
      });

      if (!validateFields(assetData, specRequiredFields)) return;
    }

    // ==============================
    // Submit
    // ==============================
    window.ajax.post(
      "inventory/insertAsset.php",
      {
        action: "insertAsset",
        ...assetData,
        changed_by: window.userChangedBy,
      },
      function (response) {
        if (response.status_code === 200) {
          NotificationManager.success("Asset inserted successfully!");
          $("#addAssetForm")[0].reset();
          window.loadInventoryTable();
          window.fetchInventoryData();
          // window.selectedCondition = "";
        } else {
          NotificationManager.error(response.status_msg);
        }
      },
    );
  });

  // Helper function to parse YYYY-MM-DD as local date
  function parseDateLocal(dateStr) {
    const parts = dateStr.split("-");
    return new Date(parts[0], parts[1] - 1, parts[2]);
  }
});
