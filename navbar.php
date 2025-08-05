<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
  <link rel="stylesheet" href="navbar.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <div class="navbar-container">
      <div class="logo">Law & Co.</div>
      <nav class="nav-links" id="navLinks">
        <a href="index.php" class="nav-item">Home</a>
        <a href="lawyer.php"class="nav-item">Lawyers</a>
        <a href="about.php" class="nav-item">About</a>
        <a href="contact.php" class="nav-item">Contact</a>
      </nav>
      <div class="menu-icon" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </header>
  <script src="navbar.js"></script>
</body>
</html>