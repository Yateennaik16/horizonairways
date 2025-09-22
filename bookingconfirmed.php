<?php
session_start(); // Needed to access session variables

// Check if the necessary data is available in the POST (form submission)
$flightid = $_POST['flightid'] ?? '';
$userId = $_SESSION['user_id'] ?? '';
$fromdest = $_POST['from'] ?? '';
$todest = $_POST['to'] ?? '';
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$passengers = $_POST['passengers'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';

// Database connection
$conn = new mysqli("localhost", "root", "", "horizonairways");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert the booking into the database
$insertQuery = "INSERT INTO bookings (flight_id, user_id, source, destination, customer_name, customer_email, customer_phone, passengers, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($insertQuery);
$stmt->bind_param("sssssssis", $flightid, $userId, $fromdest, $todest, $name, $email, $phone, $passengers, $payment_method);
$stmt->execute();
$stmt->close(); // Close after first use

// Fetch the flight details for confirmation
$sql = "SELECT f.flightid, f.source, f.destination, f.departure_time, f.arrival_time, f.fdate, f.price, a.aname AS aircraft_name, p.pname AS pilot_name
        FROM flight f
        JOIN aircraft a ON f.aircraftid = a.aircraftid
        JOIN pilot p ON f.pilotid = p.pilotid
        WHERE f.flightid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $flightid);
$stmt->execute();
$result = $stmt->get_result();
$flight_details = $result->fetch_assoc();
$stmt->close();

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Confirmed</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-image: linear-gradient(rgba(4,144,139,0.4), rgba(40,15,229,0.4)), url('background.jpg');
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

    footer {
      margin-top: auto;
      background-color: rgba(0, 0, 0, 0.5);
      padding: 20px 0;
      text-align: center;
      color: #fff;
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
        <li><a href="booking.php">Booking</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </div>
  </nav>

  <!-- BOOKING CONFIRMATION -->
  <div class="container shadow">
    <h2 class="text-center mb-4">Booking Confirmed</h2>

    <!-- FLIGHT DETAILS SUMMARY -->
    <div class="flight-summary">
      <h5>Flight Details</h5>
      <p><strong>Flight ID:</strong> <?= htmlspecialchars($flight_details['flightid']) ?></p>
      <p><strong>From:</strong> <?= htmlspecialchars($flight_details['source']) ?></p>
      <p><strong>To:</strong> <?= htmlspecialchars($flight_details['destination']) ?></p>
      <p><strong>Departure Time:</strong> <?= htmlspecialchars($flight_details['departure_time']) ?></p>
      <p><strong>Arrival Time:</strong> <?= htmlspecialchars($flight_details['arrival_time']) ?></p>
      <p><strong>Flight Date:</strong> <?= htmlspecialchars($flight_details['fdate']) ?></p>
      <p><strong>Aircraft:</strong> <?= htmlspecialchars($flight_details['aircraft_name']) ?></p>
      <p><strong>Pilot:</strong> <?= htmlspecialchars($flight_details['pilot_name']) ?></p>
      <p><strong>Price:</strong> $<?= number_format($flight_details['price'], 2) ?></p>
    </div>

    <div class="text-center">
      <p class="alert alert-success">Your booking has been successfully confirmed! You will receive a confirmation email shortly.</p>
    </div>

    <div class="text-center">
      <a href="index.php" class="btn btn-primary">Back to Home</a>
    </div>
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

<?php
$conn->close();
?>
