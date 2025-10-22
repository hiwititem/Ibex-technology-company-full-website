<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <!-- jQuery (keep it if other plugins need it) -->
<script src="js/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <section style="margin-top: 90px;">
  
<!-- Bootstrap 5 Bundle (includes Popper) -->

    <header class="header_section" style="background-color: white; width: 100%; box-shadow: 0 2px 8px #2C3681; padding: 15px 0; position: fixed; top: 0; left: 0; z-index: 1000;">
  <div class="container">
    <nav class="navbar navbar-expand-lg custom_nav-container">
      <!-- White rectangle container with fixed size -->
<div style="background: white; width: 100px; height: 50px; display: flex; align-items: center; justify-content: center;">
  <!-- Logo image inside -->
<a href="/">  <img src="img/ibexlogo.jpg" alt="IBEX Logo" style="height: 80px;"></a>
</div>


      <!-- Mobile toggle -->
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
  <span class="navbar-toggler-icon"></span>
</button>

<!-- Nav links and right side -->
<div class="collapse navbar-collapse" id="navbarSupportedContent">
  <ul class="navbar-nav mx-auto">

    <!-- About IBEX (no dropdown) -->
<li class="nav-item">
  <a class="nav-link" href="about" style="color: #2C3681;">
    About IBEX
  </a>
</li>


    <!-- Services with dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#services" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #2C3681;">
        Services
      </a>
      <ul class="dropdown-menu" aria-labelledby="servicesDropdown" style="color: #2C3681;">
        <li><a class="dropdown-item" href="/services/ibexcard" style="color: #2C3681;>Ibex Icard</a></li>
        <li><a class="dropdown-item" href="/services/mobile" style="color: #2C3681;>Mobile App Development</a></li>
        <li><a class="dropdown-item" href="/services/system">System Development</a></li>
        <li><a class="dropdown-item" href="/services/website">Website Development</a></li>
        <li><a class="dropdown-item" href="/services/elearning">E-Learning</a></li>
        <li><a class="dropdown-item" href="/services/price">Price</a></li>
      </ul>
    </li>

    <!-- Portfolio with dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link " href="porti" id="portfolioDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #2C3681;">
        Portfolio
      </a>
      <ul class="dropdown-menu" aria-labelledby="portfolioDropdown">
    <li><a class="dropdown-item" href="{{ route('portis.index') }}#website">Website</a></li>
    <li><a class="dropdown-item" href="{{ route('portis.index') }}#app">App</a></li>
    <li><a class="dropdown-item" href="{{ route('portis.index') }}#system">System</a></li>
</ul>

    </li>

    <!-- Blog with dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="blog" id="blogDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #2C3681;">
        Blog
      </a>
      <ul class="dropdown-menu" aria-labelledby="blogDropdown">
    <li><a class="dropdown-item" href="/blogs#technology">Technology</a></li>
    <li><a class="dropdown-item" href="/blogs#SaSS">SaSS</a></li>
    <li><a class="dropdown-item" href="/blogs#Visits">Visits</a></li>
    <li><a class="dropdown-item" href="/blogs#PR">PR</a></li>
</ul>

    </li>
  </ul>

  <!-- Right side -->
  <div class="d-flex align-items-center gap-3">
    <!-- Language Dropdown -->
    <div class="dropdown">
      <button class="btn btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
        English
      </button>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="#">አማርኛ</a></li>
      </ul>
    </div>

    <!-- Search Icon -->
    <a href="#" class="nav-link"><i class="fa fa-search"></i></a>
  </div>
</div>
</nav>
</div>
</header>
<a href="contact" class="contact-us-btn" style="
  position: fixed;
  bottom: 30px;
  left: 30px;
  width: 70px;
  height: 70px;
  background-color: #2C3681;
  color: white;
  text-align: center;
  line-height: 70px;
  font-weight: bold;
  border-radius: 50%;
  z-index: 9999;
  text-decoration: none;
  font-size: 11px;
  box-shadow: 0 4px 6px #2C3681;
  transition: background-color 0.3s ease;">Contact Us</a>

<!-- Floating WhatsApp Chat -->
<a href="https://wa.me/251900000000" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp" style="
  position: fixed;
  bottom: 30px;
  right: 30px;
  background-color: #2C3681; /* blue background */
  border: 1px solid #2C3681; /* blue border to match */
  padding: 10px 20px;
  border-radius: 30px;
  display: flex;
  align-items: center;
  box-shadow: 0 0 10px #2C3681;
  z-index: 9999;
  font-weight: bold;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  text-decoration: none;
  color: white; /* white text */
">
<!-- Official WhatsApp SVG icon -->
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#25D366" viewBox="0 0 24 24" style="margin-right: 10px;">
    <path d="M20.52 3.48A11.828 11.828 0 0012 0C5.373 0 0 5.373 0 12a11.92 11.92 0 001.848 6.183L0 24l5.955-1.851A11.898 11.898 0 0012 24c6.627 0 12-5.373 12-12 0-3.197-1.247-6.206-3.48-8.52zm-8.52 17.28a9.698 9.698 0 01-5.225-1.504l-.375-.225-3.536 1.099 1.078-3.45-.243-.363A9.657 9.657 0 012.52 12c0-5.376 4.375-9.75 9.75-9.75 2.602 0 5.045 1.015 6.875 2.846a9.68 9.68 0 012.875 6.9c0 5.375-4.374 9.75-9.75 9.75zm5.4-7.392c-.3-.15-1.75-.863-2.025-.963-.275-.1-.475-.15-.675.15-.2.3-.775.963-.95 1.163-.175.2-.35.225-.65.075-.3-.15-1.263-.462-2.406-1.475-.888-.792-1.488-1.767-1.663-2.067-.175-.3-.019-.462.131-.613.135-.134.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.675-1.63-.925-2.238-.243-.588-.488-.51-.675-.52l-.575-.01c-.2 0-.525.075-.8.375s-1.05 1.025-1.05 2.5 1.075 2.9 1.225 3.1c.15.2 2.125 3.25 5.15 4.55.719.31 1.28.495 1.715.63.72.23 1.375.2 1.89.12.575-.09 1.75-.715 2-1.4.25-.7.25-1.3.175-1.4-.075-.1-.275-.15-.575-.3z"/>
  </svg>
  Let’s Chat
</a>
</body>
</html>