
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Horizon Airways - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(rgba(4,144,139,0.4), rgba(40,15,229,0.4)), url('background.jpg') no-repeat center center/cover;
      color: white;
    }

    body {
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    nav {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 50px;
      position: relative;
    }

    .logo {
      position: absolute;
      left: 50px;
      font-size: 1.8rem;
      font-weight: bold;
      text-decoration: none;
      color: white;
    }

    .nav-center {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
    }

    .nav-center ul {
      list-style: none;
      display: flex;
      gap: 20px;
      padding: 0;
      margin: 0;
    }

    .nav-center ul li a {
      text-decoration: none;
      color: white;
      font-weight: 500;
      padding: 8px 12px;
      border-radius: 6px;
      transition: 0.3s;
    }

    .nav-center ul li a:hover,
    .nav-center ul li a.active {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .nav-right {
      position: absolute;
      right: 50px;
    }

    .nav-right a {
      text-decoration: none;
      color: white;
      font-weight: 500;
      padding: 8px 12px;
      border-radius: 6px;
      transition: 0.3s;
    }

    .nav-right a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .hero {
      text-align: center;
      padding: 100px 20px;
    }

    .hero h1 {
      font-size: 3rem;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 1.2rem;
      max-width: 600px;
      margin: 0 auto 30px;
    }

    .hero .btn {
      padding: 12px 30px;
      font-size: 1rem;
      border-radius: 30px;
    }

    .content img {
      width: 550px;
      transform: rotateY(180deg);
      position: absolute;
      right: 100px;
      top: 35%;
    }

    footer {
      padding: 20px 0;
      text-align: center;
      color: white;
    }

    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: center;
        padding: 15px;
      }

      .logo {
        position: static;
        margin-bottom: 10px;
      }

      .nav-center {
        position: static;
        transform: none;
        margin-bottom: 10px;
      }

      .nav-center ul {
        flex-direction: column;
        gap: 10px;
        align-items: center;
      }

      .nav-right {
        position: static;
        margin-top: 10px;
      }

      .content img {
        display: none;
      }

      .hero h1 {
        font-size: 2.2rem;
      }

      .hero p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

  <!-- NAVIGATION -->
  <nav role="navigation">
    <a href="#" class="logo">Horizon Airways</a>

    <div class="nav-center">
      <ul>
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="myflights.php">My flights</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </div>

    <div class="nav-right">
    <a href="index.php" class="btn btn-outline-light">Logout</a>

    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main>
    <section class="hero">
      <h1>Welcome to Horizon Airways</h1>
      <p>Your trusted partner for comfortable, safe, and affordable travel across the globe.</p>
      <a href="booking.php" class="btn btn-light">Book a Flight</a>
    </section>

    <div class="content">
      <img src="plane.png" alt="Illustration of an airplane in flight">
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <p>&copy; 2025 Horizon Airways. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>
