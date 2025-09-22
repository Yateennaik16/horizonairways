<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About - Horizon Airways</title>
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
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    body {
      background: linear-gradient(rgba(4,144,139,0.4), rgba(40,15,229,0.4)), url('background.jpg') no-repeat center center/cover;
      color: white;
      font-family: 'Segoe UI', sans-serif;
    }

    nav {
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
      display: flex;
      gap: 10px;
    }

    main {
      flex: 1;
      padding: 60px 20px;
      text-align: center;
    }

    h1 {
      font-size: 3rem;
      margin-bottom: 20px;
    }

    p {
      font-size: 1.1rem;
      max-width: 800px;
      margin: 0 auto 30px;
      line-height: 1.8;
    }

    .mission {
      font-size: 1.2rem;
      font-style: italic;
      margin-top: 40px;
    }

    footer {
      color: white;
    }

    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: center;
        padding: 15px;
      }

      .logo, .nav-center, .nav-right {
        position: static;
        transform: none;
        margin-bottom: 10px;
        text-align: center;
      }

      .nav-center ul {
        flex-direction: column;
        gap: 10px;
      }

      .nav-right {
        flex-direction: column;
        align-items: center;
      }

      .nav-right .btn {
        width: 100%;
        max-width: 200px;
      }
    }
  </style>
</head>
<body>

  <nav>
    <a href="#" class="logo">Horizon Airways</a>

    <div class="nav-center">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="about.php" class="active">About</a></li>
      </ul>
    </div>

    <div class="nav-right">
      <button onclick="location.href='signin.php'" class="btn btn-outline-light">
        <i class='bx bxs-log-in'></i> Login
      </button>
      <button onclick="location.href='signup.php'" class="btn btn-light text-primary">
        <i class='bx bxs-user-plus'></i> Signup
      </button>
    </div>
  </nav>

  <main>
    <h1>About Us</h1>
    <p>Welcome to Horizon Airways, your trusted partner in the skies. Since 2025, we’ve been dedicated to offering safe, comfortable, and affordable air travel across a growing network of destinations.
    </p>
    <p>With a modern fleet and a team of experienced pilots and crew, we ensure every flight is smooth, secure, and enjoyable. Whether you're traveling for work or leisure, Horizon Airways is here to make your journey exceptional from start to finish. Customer satisfaction is at the core of everything we do. From seamless booking to reliable service and timely departures, we strive to exceed your expectations.
    </p>
    <p> Thank you for choosing us — we’re proud to be a part of your journey.</p>
    <p class="mission">“Connecting people, places, and possibilities — one flight at a time.”</p>
  </main>

  <footer class="py-3 text-center">
    <div class="container d-flex flex-wrap justify-content-center align-items-center gap-3">
      <span>&copy; 2025 Horizon Airways. All rights reserved.</span>
    </div>
  </footer>

</body>
</html>
