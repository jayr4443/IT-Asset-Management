$(function () {
  $("#startDate").on("change", function () {
    const startDate = new Date($(this).val());
    const today = new Date();

    if (!isNaN(startDate)) {
      let years = today.getFullYear() - startDate.getFullYear();
      let months = today.getMonth() - startDate.getMonth();

      if (months < 0) {
        years--;
        months += 12;
      }

      let tenureText = "";

      if (years > 0) {
        tenureText += years + " year" + (years > 1 ? "s " : " ");
      }
      if (months > 0) {
        tenureText += months + " month" + (months > 1 ? "s" : "");
      }

      if (tenureText === "") {
        tenureText = "Less than a month";
      }

      $("#tenureField").val(tenureText);
    }
  });

  function resetForm() {
    $("#employeeForm")[0].reset();

    $(".btn_save_employee").attr("data-mode", "insert").removeAttr("data-id");

    $(
      ".txt_company, .txt_empid, .txt_firstname, .txt_middlename, .txt_lastname, .txt_email, .txt_datehired, .txt_department, .txt_position, .txt_status",
    ).val("");
  }

  function loadEmployees() {
    window.ajax.post(
      "masterlist/masterlist.php",
      { action: "getEmployeeData" },
      function (res) {
        let data = typeof res === "string" ? JSON.parse(res) : res;
        const employees = data?.data || [];

        if ($.fn.DataTable.isDataTable("#employeeTable")) {
          $("#employeeTable").DataTable().destroy();
        }

        $("#tableBodyEmployee").empty();

        employees.forEach((emp) => {
          $("#tableBodyEmployee").append(`
            <tr data-id="${emp.id}">
              <td hidden>${emp.id}</td>
              <td>${emp.company ?? ""}</td>
              <td>${emp.empid ?? ""}</td>
              <td>${emp.firstname ?? ""}</td>
              <td>${emp.middlename ?? ""}</td>
              <td>${emp.lastname ?? ""}</td>
              <td>${emp.status ?? ""}</td>
              <td>${emp.department ?? ""}</td>
              <td>${emp.position ?? ""}</td>
              <td>${emp.email ?? ""}</td>
              <td>${emp.datehired ?? ""}</td>
              <td>${emp.tenure ?? ""}</td>
              <td class="text-center">
                <button class="btn btn-sm btn-warning btn_edit me-1">
                  <i class="fa fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger btn_delete">
                  <i class="fa fa-trash"></i>
                </button>
              </td>
            </tr>
          `);
        });

        $("#employeeTable").DataTable({
          paging: true,
          searching: true,
          ordering: true,
        });
      },
    );
  }

  loadEmployees();

  // ================= SAVE (INSERT + UPDATE) =================
  $(document).on("click", ".btn_save_employee", function () {
    let mode = $(this).attr("data-mode") || "insert";
    let action = mode === "update" ? "updateEmployee" : "insertEmployee";

    let id = $(this).attr("data-id"); // ? FIXED

    let txt_company = $(".txt_company").val()?.trim();
    let txt_empid = $(".txt_empid").val()?.trim();
    let txt_firstname = $(".txt_firstname").val()?.trim();
    let txt_middlename = $(".txt_middlename").val()?.trim();
    let txt_lastname = $(".txt_lastname").val()?.trim();
    let txt_email = $(".txt_email").val()?.trim();
    let txt_datehired = $(".txt_datehired").val()?.trim();
    let txt_department = $(".txt_department").val()?.trim();
    let txt_position = $(".txt_position").val()?.trim();
    let txt_status = $(".txt_status").val()?.trim();

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (
      !txt_company ||
      !txt_empid ||
      !txt_firstname ||
      !txt_lastname ||
      !txt_email
    ) {
      return NotificationManager.show(
        "Info",
        "Please fill required fields.",
        "info",
      );
    }

    if (!emailPattern.test(txt_email)) {
      return NotificationManager.show("Info", "Invalid email format.", "info");
    }

    if (!txt_datehired) {
      return NotificationManager.show(
        "Info",
        "Start date is required.",
        "info",
      );
    }

    if (!txt_status) {
      return NotificationManager.show("Info", "Please select status.", "info");
    }

    window.ajax.post(
      "masterlist/masterlist.php",
      {
        action: action,
        id: id, // ? FIXED
        company: txt_company,
        empid: txt_empid,
        firstname: txt_firstname,
        middlename: txt_middlename,
        lastname: txt_lastname,
        email: txt_email,
        datehired: txt_datehired,
        department: txt_department,
        position: txt_position,
        status: txt_status,
      },
      function (res) {
        let data = typeof res === "string" ? JSON.parse(res) : res;

        if (data.status_code === 200) {
          let emp = data.data || {};

          let fullName = `${emp.firstname || txt_firstname} ${
            emp.middlename ? emp.middlename + " " : ""
          }${emp.lastname || txt_lastname}`;

          NotificationManager.show(
            "Success",
            mode === "update"
              ? `Employee updated: ${fullName} (${emp.empid || txt_empid})`
              : `Employee added: ${fullName} (${emp.empid || txt_empid})`,
            "success",
          );

          $("#employeeModal").addClass("hidden");
          resetForm();
          loadEmployees();
        } else {
          NotificationManager.show("Error", data.message, "error");
        }
      },
    );
  });

  // ================= EDIT =================
$(document).on("click", ".btn_edit", function () {

    let row = $(this).closest("tr");
    let id = row.data("id");

    const cells = row.find("td");

    // FIXED COLUMN INDEXES
    $(".txt_company").val($(cells[1]).text().trim());
    $(".txt_empid").val($(cells[2]).text().trim());
    $(".txt_firstname").val($(cells[3]).text().trim());
    $(".txt_middlename").val($(cells[4]).text().trim());
    $(".txt_lastname").val($(cells[5]).text().trim());

    // STATUS FIX
    $(".txt_status").val($(cells[6]).text().trim());

    $(".txt_department").val($(cells[7]).text().trim());
    $(".txt_position").val($(cells[8]).text().trim());
    $(".txt_email").val($(cells[9]).text().trim());

    // DATE FIX
    let rawDate = $(cells[10]).text().trim();

    if (rawDate) {

        let dateObj = new Date(rawDate);

        if (!isNaN(dateObj.getTime())) {

            let formatted =
                dateObj.toISOString().split("T")[0];

            $(".txt_datehired").val(formatted);

        }
    }

    $(".btn_save_employee")
        .attr("data-mode", "update")
        .attr("data-id", id);

    $("#employeeModal").removeClass("hidden");

});
  // ================= MODAL CONTROLS =================
  $("#addEmployeeBtn").on("click", function () {
    $("#employeeModal").removeClass("hidden");
    resetForm();
  });

  $("#closeModalBtn, #cancelBtn").on("click", function () {
    $("#employeeModal").addClass("hidden");
    resetForm();
  });

  // ================= DELETE =================
  $(document).on("click", ".btn_delete", function () {
    let row = $(this).closest("tr");
    let id = row.data("id");

    if (!id) return;

    if (!confirm("Are you sure you want to delete this employee?")) return;

    window.ajax.post(
      "masterlist/masterlist.php",
      {
        action: "deleteEmployee",
        id: id,
      },
      function (res) {
        let data = typeof res === "string" ? JSON.parse(res) : res;

        if (data.status_code === 200) {
          NotificationManager.show(
            "Success",
            "Employee deleted successfully",
            "success",
          );

          loadEmployees(); // reload table
        } else {
          NotificationManager.show("Error", data.message, "error");
        }
      },
    );
  });
});
