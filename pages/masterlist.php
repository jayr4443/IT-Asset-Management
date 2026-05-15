<?php include 'includes/header.php'; ?>
<!-- MAIN CONTENT -->
<main class="md:ml-64 pt-20 px-4 sm:px-6 lg:px-8 pb-24"> <!-- md:ml-64 to account for sidebar, pt-20 for fixed navbar, pb-24 for footer -->
    
    <!-- Header Section -->
<!-- Header Section -->
<div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    
    <!-- Title -->
    <div>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800">
            Employee Master List
        </h1>
        <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">
            Overview of all employees and their information
        </p>
    </div>

    <!-- Add Employee Button -->
    <div>
        <button 
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 transition" id="addEmployeeBtn">
            Add Employee
        </button>
    </div>

</div>

  <!-- IT Assets Table -->
<div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 overflow-x-auto">
  <table id="employeeTable" class="min-w-full table-auto text-sm w-full">
    <thead class="bg-gray-50 border-b border-gray-200">
      <tr>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider" hidden>ID</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Company</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee ID</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">First name</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Middle name</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Last name</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Position</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date Hired</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tenure</th>
        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Manage</th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200" id="tableBodyEmployee"></tbody>
  </table>
</div>

</main>

<!-- ADD EMPLOYEE MODAL -->
<!-- ADD EMPLOYEE MODAL -->
<div id="employeeModal"
     class="fixed inset-0 flex items-center justify-center bg-black/50 backdrop-blur-sm z-50 hidden">

  <div class="bg-white w-full max-w-2xl rounded-lg shadow-lg overflow-hidden relative">

    <!-- Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
      <div>
        <h2 class="text-base font-semibold text-gray-800">Add new employee</h2>
      </div>
      <button id="closeModalBtn"
        class="w-7 h-7 rounded-full border border-gray-200 text-gray-400 hover:text-gray-600 flex items-center justify-center text-lg leading-none">
        &times;
      </button>
    </div>

    <!-- Form Body -->
    <form id="employeeForm" class="px-6 py-5 flex flex-col gap-6">

      <!-- Organization -->
      <div>
        <p class="text-xs font-medium tracking-widest text-gray-400 uppercase mb-2">Organization</p>
        <div class="grid grid-cols-2 gap-3">

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">Company<span class="text-red-500">*</span></label>
            <input type="text" name="company" placeholder="HBI"
              class="txt_company border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">Employee ID<span class="text-red-500">*</span></label>
            <input type="text" name="empid" placeholder="HBI00200"
              class="txt_empid border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

        </div>
      </div>

      <!-- Personal Info -->
      <div>
        <p class="text-xs font-medium tracking-widest text-gray-400 uppercase mb-2">Personal info</p>

        <div class="grid grid-cols-3 gap-3 mb-3">

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">First name<span class="text-red-500">*</span></label>
            <input type="text" name="firstname" placeholder="Juan"
              class="txt_firstname border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">Middle name</label>
            <input type="text" name="middlename" placeholder="Agustin"
              class="txt_middlename border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">Last name<span class="text-red-500">*</span></label>
            <input type="text" name="lastname" placeholder="Dela Cruz"
              class="txt_lastname border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

        </div>

        <div class="grid grid-cols-3 gap-3">

          <div class="flex flex-col gap-1 col-span-2">
            <label class="text-xs text-gray-500">Email<span class="text-red-500">*</span></label>
            <input type="email" name="email" placeholder="juandelacruz@cobankiat.com.ph"
              class="txt_email border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">Start date<span class="text-red-500">*</span></label>
            <input type="date" name="datehired"
              class="txt_datehired border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

        </div>
      </div>

      <!-- Role -->
      <div>
        <p class="text-xs font-medium tracking-widest text-gray-400 uppercase mb-2">Role</p>

        <div class="grid grid-cols-3 gap-3">

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">Department<span class="text-red-500">*</span></label>
            <input type="text" name="department" placeholder="e.g. Accounting"
              class="txt_department border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">Position<span class="text-red-500">*</span></label>
            <input type="text" name="position" placeholder="Junior Accountant"
              class="txt_position border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" />
          </div>

          <div class="flex flex-col gap-1">
            <label class="text-xs text-gray-500">Status<span class="text-red-500">*</span></label>
            <select name="status"
              class="txt_status border border-gray-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
              <option value="" disabled selected>Select...</option>
              <option value="Probationary">Probationary</option>
              <option value="Regular">Regular</option>
            </select>
          </div>

        </div>
      </div>

    </form>

    <!-- Footer -->
    <div class="px-6 py-4 border-t border-red-200 bg-white flex justify-end gap-2">

      <button type="button" id="cancelBtn"
        class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
        Cancel
      </button>

      <button type="button"
        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-all flex items-center gap-2 shadow-sm hover:shadow-md btn_save_employee">
        Save Employee
      </button>


    </div>

  </div>
</div>
<?php include 'includes/footer.php'; ?>
