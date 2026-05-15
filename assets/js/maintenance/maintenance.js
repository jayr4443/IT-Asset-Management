$(function () {
  // OPEN MODAL
  $("#openMaintenanceModal").on("click", function () {
    $("#maintenanceModal").removeClass("hidden");
    loadCategories(); // Load category list
    loadCategoryDropdown(); // Load dropdown for Type
    loadTypes(); // Load existing types
  });

  function categoryExistsLocally(name) {
    let exists = false;
    $("#categoryList .cat-name").each(function () {
      if ($(this).text().trim().toLowerCase() === name.trim().toLowerCase()) {
        exists = true;
      }
    });
    return exists;
  }

  function typeExistsLocally(typeName, categoryName) {
    let exists = false;
    $("#typeList li").each(function () {
      let tName = $(this).find(".type-name").text().trim().toLowerCase();
      let cName = $(this)
        .find("span.text-gray-500")
        .text()
        .replace(/[()]/g, "")
        .trim()
        .toLowerCase();

      if (
        tName === typeName.trim().toLowerCase() &&
        cName === categoryName.trim().toLowerCase()
      ) {
        exists = true;
      }
    });
    return exists;
  }

  // CLOSE MODAL
  ["#closeMaintenanceModal", "#closeMaintenanceFooter"].forEach((sel) => {
    $(sel).on("click", () => {
      $("#maintenanceModal").addClass("hidden");
      location.reload(); // reload the page when modal closes
    });
  });

  // TAB SWITCHING
  $(".maintenanceTab").on("click", function () {
    let tabId = $(this).data("tab");
    $(".maintenanceTab").removeClass("activeTab border-blue-600 text-blue-600");
    $(".maintenanceContent").addClass("hidden");
    $(this).addClass("activeTab border-b-2 border-blue-600 text-blue-600");
    $("#" + tabId).removeClass("hidden");
  });

  // // ----------------- CATEGORY -----------------
  // function loadCategories() {
  //   window.ajax.post(
  //     "maintenance/maintenance.php",
  //     { action: "getCategories" },
  //     function (res) {
  //       if (typeof res === "string") res = JSON.parse(res);
  //       if (res.status_code === 200) {
  //         let list = $("#categoryList");
  //         list.empty();
  //         res.data.forEach((cat) => {
  //           let li = $(`
  //             <li class="p-3 bg-gray-100 rounded-lg flex justify-between items-center" data-id="${cat.id}">
  //               <span class="cat-name">${cat.category_name}</span>
  //               <div class="flex gap-2">
  //                 <button class="update-btn text-blue-500 hover:text-blue-700">
  //                   <i class="bi bi-pencil-square"></i>
  //                 </button>
  //                 <button class="delete-btn text-red-500 hover:text-red-700">
  //                   <i class="bi bi-trash"></i>
  //                 </button>
  //               </div>
  //             </li>
  //           `);
  //           list.append(li);
  //         });
  //         $("#categoryCount").text(`${res.data.length} items`);
  //       }
  //     }
  //   );
  // }

  // ----------------- CATEGORY -----------------
  window.loadCategories = function () {
    window.ajax.post(
      "maintenance/maintenance.php",
      { action: "getCategories" },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);

        if (res.status_code === 200) {
          let list = $("#categoryList");
          list.empty();

          res.data.forEach((cat) => {
            let li = $(`
            <li class="p-3 bg-gray-100 rounded-lg flex justify-between items-center" data-id="${cat.id}">
              <span class="cat-name">${cat.category_name}</span>
              <div class="flex gap-2">
                <button class="update-btn text-blue-500 hover:text-blue-700">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="delete-btn text-red-500 hover:text-red-700">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </li>
          `);

            list.append(li);
          });

          $("#categoryCount").text(`${res.data.length} items`);
        }
      },
    );
  };

  // Add Category
  $("#addCategoryBtn").on("click", function () {
    let val = $("#newCategoryInput").val().trim();

    if (!val) return NotificationManager.info("Please enter a category name.");

    // 🔍 CLIENT-SIDE duplicate check
    if (categoryExistsLocally(val)) {
      return NotificationManager.warning("Category already exists.");
    }

    // Proceed with backend insertion
    window.ajax.post(
      "maintenance/maintenance.php",
      { action: "categoryInsert", category_name: val },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);
        if (res.status_code === 200) {
          $("#newCategoryInput").val("");
          NotificationManager.success("Category added successfully.");
          loadCategories();
          loadCategoryDropdown();
        }
      },
    );
  });

  // Update Category
  $("#categoryList").on("click", ".update-btn", function () {
    let li = $(this).closest("li"),
      id = li.data("id"),
      current = li.find(".cat-name").text();

    Swal.fire({
      title: "Update Category",
      input: "text",
      inputLabel: "Category Name",
      inputValue: current,
      showCancelButton: true,
      confirmButtonText: "Update",
      preConfirm: (newName) => {
        newName = newName.trim();
        if (!newName) {
          Swal.showValidationMessage("Enter a valid category name");
          return false;
        }

        // 🔍 No change
        if (newName === current) {
          Swal.showValidationMessage("No changes detected");
          return false;
        }

        // 🔍 Duplicate
        if (categoryExistsLocally(newName)) {
          Swal.showValidationMessage("Category already exists");
          return false;
        }

        return newName;
      },
    }).then((result) => {
      if (result.isConfirmed) {
        window.ajax.post(
          "maintenance/maintenance.php",
          { action: "categoryUpdate", id: id, category_name: result.value },
          function (res) {
            if (typeof res === "string") res = JSON.parse(res);
            if (res.status_code === 200) {
              li.find(".cat-name").text(result.value);
              NotificationManager.success("Category updated successfully.");
              loadCategoryDropdown();
            }
          },
        );
      }
    });
  });

  // // Delete Category
  // $("#categoryList").on("click", ".delete-btn", function () {
  //   let li = $(this).closest("li"),
  //     id = li.data("id");

  //   Swal.fire({
  //     title: "Are you sure?",
  //     text: "You won't be able to revert this!",
  //     icon: "warning",
  //     showCancelButton: true,
  //     confirmButtonText: "Yes, delete it!",
  //     cancelButtonText: "Cancel",
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       window.ajax.post(
  //         "maintenance/maintenance.php",
  //         { action: "categoryDelete", id: id },
  //         function (res) {
  //           if (typeof res === "string") res = JSON.parse(res);
  //           if (res.status_code === 200) {
  //             li.remove();
  //             NotificationManager.success("Category deleted successfully.");
  //             $("#categoryCount").text($("#categoryList li").length + " items");
  //             loadCategoryDropdown();
  //           }
  //         }
  //       );
  //     }
  //   });
  // });

  // Delete Category
  $("#categoryList").on("click", ".delete-btn", async function () {
    const li = $(this).closest("li");
    const id = li.data("id");

    if (!id) {
      NotificationManager.error("Cannot delete category: missing ID");
      return;
    }

    const confirmed = await NotificationManager.confirm(
      "You won't be able to revert this!",
      {
        type: "warning",
        confirmLabel: "Yes, delete it!",
        cancelLabel: "Cancel",
      },
    );

    if (!confirmed) return;

    window.ajax.post(
      "maintenance/maintenance.php",
      { action: "categoryDelete", id },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);

        if (res.status_code !== 200) {
          return NotificationManager.error(
            res.status_msg || "Failed to delete category",
          );
        }

        li.remove();
        NotificationManager.success("Category deleted successfully.");

        $("#categoryCount").text($("#categoryList li").length + " items");
        loadCategoryDropdown();
      },
    );
  });

  // ----------------- TYPE TAB -----------------
  window.loadCategoryDropdown = function () {
    window.ajax.post(
      "maintenance/maintenance.php",
      { action: "getCategories" },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);
        if (res.status_code === 200) {
          let dropdown = $("#typeCategoryDropdown");
          dropdown
            .empty()
            .append(
              '<option value="" disabled selected>Select Category</option>',
            );
          res.data.forEach((cat) => {
            dropdown.append(
              `<option value="${cat.id}">${cat.category_name}</option>`,
            );
          });
        }
      },
    );
  };

  let currentPage = 1;
  let itemsPerPage = 5; // Change this to how many items you want per page
  let allTypes = []; // Store all fetched data for search/pagination

  function loadTypes(searchTerm = "", page = 1) {
    window.ajax.post(
      "maintenance/maintenance.php",
      { action: "getAllTypes" },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);
        if (res.status_code === 200) {
          allTypes = res.data; // Save for search/pagination

          // Filter by search term
          let filtered = allTypes.filter((type) =>
            type.type_name.toLowerCase().includes(searchTerm.toLowerCase()),
          );

          // Pagination
          let totalPages = Math.ceil(filtered.length / itemsPerPage);
          page = Math.min(Math.max(page, 1), totalPages); // Clamp page
          let start = (page - 1) * itemsPerPage;
          let end = start + itemsPerPage;
          let paginated = filtered.slice(start, end);

          // Render list
          let list = $("#typeList");
          list.empty();

          paginated.forEach((type) => {
            let li = $(`
            <li class="p-3 bg-gray-100 rounded-lg flex justify-between items-center" data-id="${type.id}">
              <div>
                <span class="type-name font-medium">${type.type_name}</span>
                <span class="text-sm text-gray-500 ml-2">(${type.category_name})</span>
              </div>
              <div class="flex gap-2">
                <button class="update-type-btn text-blue-500 hover:text-blue-700">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="delete-type-btn text-red-500 hover:text-red-700">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </li>
          `);
            list.append(li);
          });

          // Update count
          $("#typeCount").text(`${filtered.length} items`);

          // Render pagination controls
          let pagination = $("#typePagination");
          pagination.empty();
          for (let i = 1; i <= totalPages; i++) {
            let btn = $(
              `<button class="px-3 py-1 border rounded ${
                i === page ? "bg-blue-500 text-white" : "bg-white text-black"
              }">${i}</button>`,
            );
            btn.on("click", () => loadTypes(searchTerm, i));
            pagination.append(btn);
          }
        }
      },
    );
  }

  // Search input
  $("#typeSearch").on("input", function () {
    let searchTerm = $(this).val();
    loadTypes(searchTerm, 1); // Reset to page 1 on search
  });

  // Initial load
  loadTypes();

  // Add Type
  $("#addTypeBtn").on("click", function () {
    let categoryId = $("#typeCategoryDropdown").val();
    let typeName = $("#newTypeInput").val().trim();
    let categoryName = $("#typeCategoryDropdown option:selected").text();

    if (!categoryId)
      return NotificationManager.info("Please select a category");
    if (!typeName)
      return NotificationManager.warning("Please enter a type name");

    // 🔍 CLIENT duplicate check
    if (typeExistsLocally(typeName, categoryName)) {
      return NotificationManager.warning(
        "Type already exists in this category",
      );
    }

    window.ajax.post(
      "maintenance/maintenance.php",
      { action: "typeInsert", category_id: categoryId, type_name: typeName },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);
        if (res.status_code === 200) {
          $("#newTypeInput").val("");
          $("#typeCategoryDropdown").val("");
          NotificationManager.success("Type added successfully.");
          loadTypes();
        }
      },
    );
  });

  // Update Type
  $("#typeList").on("click", ".update-type-btn", function () {
    let li = $(this).closest("li"),
      typeId = li.data("id"),
      currentTypeName = li.find(".type-name").text(),
      currentCategoryName = li
        .find("span.text-gray-500")
        .text()
        .replace(/[()]/g, "")
        .trim();

    // Step 1: Update Type Name
    Swal.fire({
      title: "Update Type",
      html: `<input id="swalTypeName" class="swal2-input" value="${currentTypeName}">`,
      showCancelButton: true,
      confirmButtonText: "Next",
      preConfirm: () => {
        let val = $("#swalTypeName").val().trim();
        if (!val) {
          Swal.showValidationMessage("Type name cannot be empty");
          return false;
        }
        // 🔍 No change
        if (val === currentTypeName) {
          Swal.showValidationMessage("No changes detected");
          return false;
        }
        return val;
      },
    }).then((result) => {
      if (!result.isConfirmed) return;

      let newTypeName = result.value;

      // Step 2: Select Category
      window.ajax.post(
        "maintenance/maintenance.php",
        { action: "getCategories" },
        function (res) {
          if (typeof res === "string") res = JSON.parse(res);

          let optionsHtml = res.data
            .map(
              (cat) =>
                `<option value="${cat.id}" ${
                  cat.category_name === currentCategoryName ? "selected" : ""
                }>${cat.category_name}</option>`,
            )
            .join("");

          Swal.fire({
            title: "Select Category",
            html: `<select id="swalCategorySelect" class="swal2-select">${optionsHtml}</select>`,
            showCancelButton: true,
            confirmButtonText: "Update",
            preConfirm: () => {
              let newCategoryId = $("#swalCategorySelect").val();
              let newCategoryName = $(
                "#swalCategorySelect option:selected",
              ).text();

              // 🔍 Duplicate
              if (typeExistsLocally(newTypeName, newCategoryName)) {
                Swal.showValidationMessage(
                  "This type already exists in the selected category",
                );
                return false;
              }

              return newCategoryId;
            },
          }).then((finalRes) => {
            if (!finalRes.isConfirmed) return;

            window.ajax.post(
              "maintenance/maintenance.php",
              {
                action: "typeUpdate",
                id: typeId,
                type_name: newTypeName,
                category_id: finalRes.value,
              },
              function (res) {
                if (typeof res === "string") res = JSON.parse(res);

                if (res.status_code === 200) {
                  NotificationManager.success("Type updated successfully.");
                  loadTypes();
                } else {
                  Swal.fire(
                    "Error",
                    res.message || "Failed to update type",
                    "error",
                  );
                }
              },
            );
          });
        },
      );
    });
  });

  // // Delete Type
  // $("#typeList").on("click", ".delete-type-btn", function () {
  //   let li = $(this).closest("li"),
  //     id = li.data("id");

  //   Swal.fire({
  //     title: "Are you sure?",
  //     text: "You won't be able to revert this!",
  //     icon: "warning",
  //     showCancelButton: true,
  //     confirmButtonText: "Yes, delete it!",
  //     cancelButtonText: "Cancel",
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       window.ajax.post(
  //         "maintenance/maintenance.php",
  //         { action: "typeDelete", id: id },
  //         function (res) {
  //           if (typeof res === "string") res = JSON.parse(res);
  //           if (res.status_code === 200) {
  //             li.remove();
  //             NotificationManager.success("Type deleted successfully.");
  //             $("#typeTab span").text($("#typeList li").length + " items");
  //             loadTypes();
  //           }
  //         }
  //       );
  //     }
  //   });
  // });
  // Delete Type
  $("#typeList").on("click", ".delete-type-btn", async function () {
    const li = $(this).closest("li");
    const id = li.data("id");

    if (!id) {
      NotificationManager.error("Cannot delete type: missing ID");
      return;
    }

    const confirmed = await NotificationManager.confirm(
      "You won't be able to revert this!",
      {
        type: "warning",
        confirmLabel: "Yes, delete it!",
        cancelLabel: "Cancel",
      },
    );

    if (!confirmed) return;

    window.ajax.post(
      "maintenance/maintenance.php",
      { action: "typeDelete", id },
      function (res) {
        if (typeof res === "string") res = JSON.parse(res);

        if (res.status_code !== 200) {
          return NotificationManager.error(
            res.status_msg || "Failed to delete type",
          );
        }

        li.remove();
        NotificationManager.success("Type deleted successfully.");
        $("#typeTab span").text($("#typeList li").length + " items");
        loadTypes();
      },
    );
  });
});
