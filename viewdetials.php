<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Booking Details</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Custom CSS (blended with booking.html) -->
  <style>
    body {
      background-image: linear-gradient(rgba(4,144,139,0.4), rgba(40,15,229,0.4)), url('background.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      color: white;
      font-family: 'Segoe UI', sans-serif;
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

    h2 {
      font-size: 3rem;
      font-weight: bold;
      text-align: center;
    }

    .container {
      flex: 1;
      margin-top: 40px;
      margin-bottom: 80px;
    }

    .card {
      background: rgba(255, 255, 255, 0.85);
      border-radius: 10px;
      color: #000;
    }

    .list-group-item {
      font-weight: 500;
    }

    footer {
      color: white;
      padding: 20px 0;
      text-align: center;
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

      .nav-center ul {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>
  <!-- HEADER -->
  <nav>
    <a href="#" class="logo">Horizon Airways</a>
    <div class="nav-center">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="viewdetails.php" class="active">View Details</a></li>
      </ul>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <div class="container">
    <h2 class="mb-4">Booking Details</h2>
    <div class="card p-4 shadow-sm">
        <li class="list-group-item"><strong>From:</strong> <span id="from"></span></li>
        <li class="list-group-item"><strong>To:</strong> <span id="to"></span></li>
        <li class="list-group-item"><strong>Departure Date:</strong> <span id="departure"></span></li>
        <li class="list-group-item"><strong>Return Date:</strong> <span id="return"></span></li>
        <li class="list-group-item"><strong>Passengers:</strong> <span id="passengers"></span></li>
        <li class="list-group-item"><strong>Payment Method:</strong> <span id="payment"></span></li>        
      </ul>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <p>&copy; 2025 Horizon Airways. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>
