$(function () {
  // Password toggle functionality
  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("password");

  togglePassword.addEventListener("click", function () {
    const type =
      passwordInput.getAttribute("type") === "password" ? "text" : "password";
    passwordInput.setAttribute("type", type);

    // Toggle icon
    this.classList.toggle("bi-eye");
    this.classList.toggle("bi-eye-slash");
  });

  $(document).ready(function () {
    // Load RememberMe state and username from localStorage
    if (localStorage.getItem("rememberMe") === "1") {
      $("#rememberMe").prop("checked", true);
      $("#username").val(localStorage.getItem("savedUsername") || "");
    }

    $(".btn-login").on("click", function (e) {
      e.preventDefault();

      let username = $("#username").val().trim();
      let password = $("#password").val().trim();
      let rememberMe = $("#rememberMe").is(":checked") ? 1 : 0;
      let $btn = $(this);

      if (!username) {
        NotificationManager.info("Please enter your username.");
        return;
      } else if (!password) {
        NotificationManager.info("Please enter your password.");
        return;
      }

      $btn.prop("disabled", true).text("Logging in...");

      window.ajax.post(
        "../../../backend/user/query_login.php",
        {
          action: "ldapAndLogin",
          un: username,
          up: password,
          rememberMe: rememberMe,
        },
        function (response) {
          if (response.status_code === 200) {
            // Save RememberMe locally
            if (rememberMe) {
              localStorage.setItem("rememberMe", 1);
              localStorage.setItem("savedUsername", username);
            } else {
              localStorage.removeItem("rememberMe");
              localStorage.removeItem("savedUsername");
            }

            // Save returned user data
            localStorage.setItem("userData", JSON.stringify(response.data));

            NotificationManager.success("Login successful! Redirecting...");

            setTimeout(() => {
              window.location.href = "../../structure.php?page=dashboard.view";
            }, 2000);
          } else {
            NotificationManager.error("Error: " + response.status_msg);
            $btn.prop("disabled", false).text("Login");
          }
        },
        function () {
          NotificationManager.error("An error occurred during login.");
          $btn.prop("disabled", false).text("Login");
        },
      );
    });
  });
});
