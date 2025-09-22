<?php
session_start();

if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] !== true) {
    echo "<script>
        alert('Please login first.');
        window.location.href = 'index.php';
    </script>";
    exit;
}
$userId = $_SESSION['user_id'];
$flightid = $_GET['flightid'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$departure_date = $_GET['departure_date'] ?? '';
$return_date = $_GET['return_date'] ?? '';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Confirm Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-image: linear-gradient(rgba(4,144,139,0.4), rgba(40,15,229,0.4)), url('background.jpg') ;
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      color: white;
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    nav {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px 50px;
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

    .container {
      max-width: 700px;
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 10px;
      padding: 30px;
      margin-top: 40px;
      margin-bottom: 40px;
      color: #000;
    }

    .flight-summary {
      background-color: #f0f0f0;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 25px;
    }

    .flight-summary h5 {
      margin-bottom: 10px;
    }

    footer {
  background-color: #f8f9fa;
  text-align: center;
  padding: 20px;
  border-radius: 0; /* Remove rounded corners */
  width: 100%;      /* Make it stretch across the page */
  margin: 0;        /* Remove margins */
}


    @media (max-width: 768px) {
      nav {
        flex-direction: column;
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
        <li><a href="booking.php" class="active">Booking</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </div>
  </nav>

  <!-- BOOKING CONFIRMATION -->
  <div class="container shadow">
    <h2 class="text-center mb-4">Confirm Your Booking</h2>

    <!-- FLIGHT DETAILS SUMMARY -->
    <div class="flight-summary">
      <h5>Flight Details</h5>
      <p><strong>Flight ID:</strong> <?= htmlspecialchars($flightid) ?></p>
      <p><strong>From:</strong> <?= htmlspecialchars($from) ?></p>
      <p><strong>To:</strong> <?= htmlspecialchars($to) ?></p>
      <p><strong>Departure Date:</strong> <?= htmlspecialchars($departure_date) ?></p>
      <p><strong>Return Date:</strong> <?= htmlspecialchars($return_date) ?></p>
    </div>

    <!-- BOOKING FORM -->
    <form action="bookingconfirmed.php" method="POST">
      <input type="hidden" name="flightid" value="<?= htmlspecialchars($flightid) ?>">
      <input type="hidden" name="from" value="<?= htmlspecialchars($from) ?>">
      <input type="hidden" name="to" value="<?= htmlspecialchars($to) ?>">
      <input type="hidden" name="departure_date" value="<?= htmlspecialchars($departure_date) ?>">
      <input type="hidden" name="return_date" value="<?= htmlspecialchars($return_date) ?>">

      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" name="name" id="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone Number</label>
        <input type="text" name="phone" id="phone" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="passengers" class="form-label">Number of Passengers</label>
        <input type="number" name="passengers" id="passengers" class="form-control" required min="1">
      </div>

      <div class="mb-3">
        <label for="payment_method" class="form-label">Payment Method</label>
        <select name="payment_method" id="payment_method" class="form-select" required>
          <option value="">Select Payment Method</option>
          <option value="Credit Card">Credit Card</option>
          <option value="UPI">UPI</option>
          <option value="PayPal">PayPal</option>
          <option value="Net Banking">Net Banking</option>
          <option value="Cash">Cash</option>
        </select>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Confirm Booking</button>
      </div>
    </form>
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <p>&copy; <?= date('Y') ?> Horizon Airways. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
