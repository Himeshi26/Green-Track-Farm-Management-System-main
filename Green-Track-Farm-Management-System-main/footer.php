<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GreenTrack - Footer</title>
  <link rel="stylesheet" href="https://demos.creative-tim.com/notus-js/assets/styles/tailwind.css">
  <link rel="stylesheet" href="https://demos.creative-tim.com/notus-js/assets/vendor/@fortawesome/fontawesome-free/css/all.min.css">
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
    body {
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1;
    }
    footer {
      width: 100%;
      flex-shrink: 0;
      
    }
    .footer-content {
      background-color:rgb(207, 244, 237); /* Matching the blueGray-200 color */
    }
    .social-btn {
      transition: all 0.3s ease;
    }
    .social-btn:hover {
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <!-- Your main content here -->
  <main>
    <!-- This is where your page content would go -->
  </main>

  <!-- Footer -->
  <footer class="footer-content">
    
      <div class="flex flex-wrap text-left lg:text-left">
        <div class="w-full lg:w-6/12 px-4">
          <h4 class="text-3xl font-semibold text-gray-700">Let's keep in touch!</h4>
          <h5 class="text-lg mt-0 mb-2 text-gray-600">
            Find us on any of these platforms, we respond 1-2 business days.
          </h5>
          <div class="mt-6 lg:mb-0 mb-6">
            <button class="social-btn bg-white text-blue-400 shadow-lg font-normal h-10 w-10 items-center justify-center align-center rounded-full outline-none focus:outline-none mr-2" type="button">
              <i class="fab fa-twitter"></i>
            </button>
            <button class="social-btn bg-white text-blue-600 shadow-lg font-normal h-10 w-10 items-center justify-center align-center rounded-full outline-none focus:outline-none mr-2" type="button">
              <i class="fab fa-facebook-square"></i>
            </button>
            <button class="social-btn bg-white text-pink-400 shadow-lg font-normal h-10 w-10 items-center justify-center align-center rounded-full outline-none focus:outline-none mr-2" type="button">
              <i class="fab fa-instagram"></i>
            </button>
            <button class="social-btn bg-white text-blue-700 shadow-lg font-normal h-10 w-10 items-center justify-center align-center rounded-full outline-none focus:outline-none mr-2" type="button">
              <i class="fab fa-linkedin"></i>
            </button>
          </div>
        </div>
        <div class="w-full lg:w-6/12 px-4">
          <div class="flex flex-wrap items-top mb-6">
            <div class="w-full lg:w-4/12 px-4 ml-auto">
              <span class="block uppercase text-gray-500 text-sm font-semibold mb-2">Useful Links</span>
              <ul class="list-unstyled">
                <li>
                  <a class="text-gray-600 hover:text-gray-800 font-semibold block pb-2 text-sm" href="index.php">Home</a>
                </li>
                <li>
                  <a class="text-gray-600 hover:text-gray-800 font-semibold block pb-2 text-sm" href="products.php">Products</a>
                </li>
                <li>
                  <a class="text-gray-600 hover:text-gray-800 font-semibold block pb-2 text-sm" href="terms.php">Terms & Conditions</a>
                </li>
              </ul>
            </div>
            <div class="w-full lg:w-4/12 px-4">
              <span class="block uppercase text-gray-500 text-sm font-semibold mb-2">Customer Service</span>
              <ul class="list-unstyled">
                <li>
                  <a class="text-gray-600 hover:text-gray-800 font-semibold block pb-2 text-sm" href="about.php">About Us</a>
                </li>
                <li>
                  <a class="text-gray-600 hover:text-gray-800 font-semibold block pb-2 text-sm" href="terms.php">Terms & Conditions</a>
                </li>
                <li>
                  <a class="text-gray-600 hover:text-gray-800 font-semibold block pb-2 text-sm" href="contact.php">Contact Us</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <hr class="my-6 border-gray-300">
      <div class="flex flex-wrap items-center md:justify-between justify-center">
        <div class="w-full md:w-4/12 px-4 mx-auto text-center">
          <div class="text-sm text-gray-500 font-semibold py-1">
            Copyright © <span id="get-current-year">2025</span> <a href="#" class="text-gray-500 hover:text-gray-800">GreenTrack</a>.
            <a href="#" class="text-gray-500 hover:text-gray-800">All Rights Reserved.</a>
          </div>
        </div>
      </div>
    
  </footer>

  <script>
    // Update copyright year automatically
    document.getElementById('get-current-year').textContent = new Date().getFullYear();
  </script>
</body>
</html>