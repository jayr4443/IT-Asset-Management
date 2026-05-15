<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="../../assets/images/digital-asset-management.png">
  <title>ITAMS</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    /* Smooth gradient background */
    .gradient-bg {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    /* Floating label styles */
    .form-group {
      position: relative;
      margin-bottom: 1.5rem;
    }
    
    .form-input {
      width: 100%;
      padding: 1rem 3rem 1rem 1rem;
      border: 2px solid #e5e7eb;
      border-radius: 0.75rem;
      outline: none;
      transition: all 0.3s ease;
      font-size: 1rem;
      background-color: #f9fafb;
    }
    
    .form-input:focus {
      border-color: #667eea;
      background-color: #ffffff;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .form-label {
      position: absolute;
      top: 1rem;
      left: 1rem;
      color: #6b7280;
      pointer-events: none;
      transition: all 0.3s ease;
      background-color: transparent;
      padding: 0 0.25rem;
    }
    
    .form-input:focus + .form-label,
    .form-input:not(:placeholder-shown) + .form-label {
      top: -0.5rem;
      left: 0.75rem;
      font-size: 0.75rem;
      color: #667eea;
      background-color: #ffffff;
      padding: 0 0.5rem;
    }
    
    /* Icon styles */
    .input-icon {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      pointer-events: none;
      transition: color 0.3s ease;
    }
    
    .form-input:focus ~ .input-icon {
      color: #667eea;
    }
    
    /* Password toggle */
    .password-toggle {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      cursor: pointer;
      transition: color 0.3s ease;
    }
    
    .password-toggle:hover {
      color: #667eea;
    }
    
    /* Animations */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .animate-fade-in {
      animation: fadeIn 0.6s ease-out;
    }
    
    /* Button hover effect */
    .btn-login {
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
    }
    
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }
    
    /* Responsive image overlay */
    .image-overlay {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
    }
  </style>
</head>
<body class="bg-gray-50">

  <div class="flex min-h-screen">
    <!-- Left Side: Branding with gradient overlay -->
    <div class="hidden lg:flex w-1/2 relative overflow-hidden">
  <!-- <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=1200"
     alt="Asset Management System"
     class="object-cover h-full w-full"> -->
<!-- <div class="relative h-full w-full">
  <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=1200"
       class="object-cover h-full w-full">
  <div class="absolute inset-0 bg-black/40"></div>
</div> -->
<!-- <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=1200"
     alt="Futuristic Asset Management System"
     class="object-cover h-full w-full"> -->
<!-- <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=1200"
     alt="Digital Network Technology"
     class="object-cover h-full w-full"> -->
<div class="relative h-full w-full">
  <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=1200"
       class="object-cover h-full w-full">
  <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/60"></div>
</div>

      <div class="image-overlay absolute inset-0 flex items-center justify-center">
        <div class="text-center text-white p-8 animate-fade-in">
          <i class="bi bi-box-seam text-7xl mb-6"></i>
          <h2 class="text-4xl font-bold mb-4">IT Asset Management</h2>
          <p class="text-xl opacity-90">Manage your organization's assets efficiently</p>
        </div>
      </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="flex w-full lg:w-1/2 items-center justify-center p-6 sm:p-8">
      <div class="bg-white p-8 sm:p-12 rounded-2xl shadow-2xl w-full max-w-md animate-fade-in">
        
        <!-- Logo & Title -->
<div class="mb-10 text-center">
  <div class="relative inline-flex items-center justify-center w-20 h-20 mb-5">
    <!-- Glow -->
    <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-purple-500 via-indigo-500 to-cyan-500 blur-lg opacity-70"></div>

    <!-- Icon container -->
    <div class="relative inline-flex items-center justify-center w-16 h-16
                bg-gradient-to-br from-purple-600 to-indigo-700
                rounded-2xl shadow-lg">
      <i class="bi bi-hdd-stack text-2xl text-white"></i>
    </div>
  </div>

  <!-- <h4 class="text-4xl sm:text-5xl font-extrabold tracking-tight
             bg-gradient-to-r from-purple-600 via-indigo-600 to-cyan-500
             bg-clip-text text-transparent">
    ITAMS
  </h4> -->

  <p class="mt-3 text-sm tracking-wide text-gray-500 uppercase">
    Secure Asset Management System
  </p>
</div>


        <!-- Login Form -->
        <form id="loginForm" class="space-y-6">
          
          <!-- Username Field -->
          <div class="form-group">
            <input id="username" 
                   type="text" 
                   placeholder=" " 
                   required 
                   class="form-input"
                   autocomplete="username">
            <label for="username" class="form-label">Username</label>
            <i class="bi bi-person input-icon"></i>
          </div>

          <!-- Password Field -->
          <div class="form-group">
            <input id="password" 
                   type="password" 
                   placeholder=" " 
                   required 
                   class="form-input"
                   autocomplete="current-password">
            <label for="password" class="form-label">Password</label>
            <i class="bi bi-eye password-toggle" id="togglePassword"></i>
          </div>

          <!-- Remember Me & Forgot Password -->
          <div class="flex items-center justify-between text-sm">
            <label class="flex items-center cursor-pointer">
              <input type="checkbox" id="rememberMe" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
              <span class="ml-2 text-gray-600">Remember me</span>
            </label>
            <!-- <a href="#" class="text-purple-600 hover:text-purple-700 font-medium">Forgot password?</a> -->
          </div>

          <!-- Login Button -->
          <button type="submit"
                  class="btn-login w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3.5 rounded-xl hover:from-purple-700 hover:to-indigo-700 transition-all font-semibold text-lg shadow-lg">
            <i class="bi bi-box-arrow-in-right mr-2"></i>
            Login
          </button>

          <!-- Divider -->
          <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
              <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center text-sm">
              <!-- <span class="px-4 bg-white text-gray-500">Or continue with</span> -->
            </div>
          </div>

          <!-- Social Login Buttons -->
          <!-- <div class="grid grid-cols-2 gap-4">
            <button type="button" class="flex items-center justify-center gap-2 px-4 py-3 border-2 border-gray-300 rounded-xl hover:border-purple-500 hover:bg-purple-50 transition-all">
              <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
              </svg>
              <span class="text-gray-700 font-medium">Google</span>
            </button>
            <button type="button" class="flex items-center justify-center gap-2 px-4 py-3 border-2 border-gray-300 rounded-xl hover:border-purple-500 hover:bg-purple-50 transition-all">
              <svg class="w-5 h-5" fill="#1877F2" viewBox="0 0 24 24">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
              <span class="text-gray-700 font-medium">Facebook</span>
            </button>
          </div> -->

        </form>

        <!-- Sign Up Link -->
        <!-- <p class="text-center text-sm text-gray-600 mt-8">
          Don't have an account? 
          <a href="#" class="text-purple-600 hover:text-purple-700 font-semibold">Sign up</a>
        </p> -->

      </div>
    </div>
  </div>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../../assets/js/ajaxManager.js"></script>
<script src="../../assets/js/notificationManager.js"></script>
<script src="../../assets/js/ajax-global.js"></script>
<script src="../../assets/js/user/login.js"></script>

</body>
</html>