$(function () {
  // ---------------------------
  // CATEGORY + TYPE (FROM DATABASE)
  // ---------------------------

  window.categoriesList = [];
  window.populateDropdowns = function () {
    window.ajax.post(
      "retrieveDropdown.php",
      { action: "retrievePopulateDropdown" },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);

        if (res.status_code === 200) {
          const categories = res.data.categories;
          const types = res.data.types;
          window.categoriesList = categories;
          window.types = types;
          const catDropdown = $("#categoryDropdown");
          const typeDropdown = $("#typeDropdown");
          const assetTagInput = $("#assetTag");

          // Populate Category
          catDropdown.html(
            "<option disabled selected>Select Category</option>",
          );
          categories.forEach((cat) => {
            catDropdown.append(
              `<option value="${cat.category_id}">${cat.category_name}</option>`,
            );
          });

          // Populate Type
          typeDropdown.html("<option disabled selected>Select Type</option>");

          catDropdown.off("change").on("change", function () {
            const selectedCategoryId = $(this).val().toString().trim();

            typeDropdown.html("<option disabled selected>Select Type</option>");

            const filteredTypes = types.filter(
              (t) => t.id_category.toString().trim() === selectedCategoryId,
            );

            filteredTypes.forEach((type) => {
              typeDropdown.append(
                `<option value="${type.type_id}">${type.type_name}</option>`,
              );
            });

            assetTagInput.val(""); // reset asset tag
          });

          typeDropdown.off("change").on("change", function () {
            const selectedTypeId = $(this).val().toString().trim();
            if (!selectedTypeId) {
              assetTagInput.val("");
              return;
            }

            // --- Dynamic AJAX call to get next ITD series ---
            window.ajax.post(
              "maintenance/maintenance.php",
              { action: "getNextITDSeries", type: selectedTypeId },
              function (response) {
                if (typeof response === "string")
                  response = JSON.parse(response);
                // console.log(response);

                if (response.status_code === 200) {
                  assetTagInput.val(response.data.asset_tag);
                } else {
                  console.error(
                    "Error fetching next ITD series:",
                    response.status_msg,
                  );
                  assetTagInput.val(""); // fallback
                }
              },
              function (xhr, status, error) {
                console.error("AJAX error fetching ITD series:", status, error);
                assetTagInput.val(""); // fallback
              },
            );

            window.updateBrandVisibility(); // keep existing behavior
          });
        }
      },
    );
  };

  populateDropdowns();

  // ---------------------------
  // BRAND & ASSET TYPE (STATIC)
  // ---------------------------
  const brands = [
    { code: "01", name: "Lenovo" },
    { code: "02", name: "Asus" },
    { code: "03", name: "Mac" },
    { code: "04", name: "Acer" },
    { code: "05", name: "Generic" },
    { code: "06", name: "HP" },
    { code: "07", name: "Dell" },
    { code: "08", name: "Samsung" },
  ];

  const assetTypes = [
    { code: "01", name: "Laptop Device" },
    { code: "02", name: "AIO Device" },
    { code: "03", name: "Desktop Device" },
    { code: "04", name: "Tablet Device" },
    // { code: "05", name: "Phone Device" },
    // { code: "06", name: "Smart TV Device" },
    // { code: "07", name: "Printer Device" },
  ];

  function loadDropdowns() {
    // Populate Brand Dropdown
    $("#brandDropdown").html(
      '<option value="" disabled selected>Select Brand</option>' +
        brands
          .map((b) => `<option value="${b.code}">${b.name}</option>`)
          .join(""),
    );

    // Populate Asset Type Dropdown
    $("#assetTypeDropdown").html(
      '<option value="" disabled selected>Select Type</option>' +
        assetTypes
          .map((t) => `<option value="${t.code}">${t.name}</option>`)
          .join(""),
    );
  }

  loadDropdowns();

  // ---------------------------
  // AUTO-GENERATE CBK + HOSTNAME
  // ---------------------------
  function generateCBKCode() {
    const brand = $("#brandDropdown").val();
    const type = $("#assetTypeDropdown").val();
    const cbkInput = $("#cbkAssetTag");
    const hostnameInput = $("#hostname");

    if (!brand || !type) {
      cbkInput.val("");
      hostnameInput.val("");
      return;
    }

    window.ajax.post(
      "maintenance/maintenance.php",
      { action: "getNextCBKSeries", brand: brand, type: type },
      function (response) {
        // console.log(response);
        if (typeof response === "string") response = JSON.parse(response);

        if (response.status_code === 200) {
          const next = response.data.next;
          const hostname = response.data.hostname;

          cbkInput.val(`CBK-${brand}-${type}-${next}`);
          hostnameInput.val(hostname);
        } else {
          console.error("Error generating CBK:", response.status_msg);
          cbkInput.val("");
          hostnameInput.val("");
        }
      },
      function (xhr, status, error) {
        console.error("AJAX error generating CBK:", status, error);
        cbkInput.val("");
        hostnameInput.val("");
      },
    );
  }

  $("#brandDropdown").on("change", generateCBKCode);
  $("#assetTypeDropdown").on("change", generateCBKCode);
});
