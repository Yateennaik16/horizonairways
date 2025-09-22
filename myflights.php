<?php
// Start session to retrieve user data if necessary (assuming user is logged in)
session_start();
$userId = $_SESSION['user_id'] ?? '';

// Database connection
$conn = new mysqli("localhost", "root", "", "horizonairways");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch all booked flights by the user
$sql = "SELECT b.booking_id, b.flight_id, b.source, b.destination, b.customer_name, b.customer_email, b.customer_phone, b.passengers, b.payment_method, b.booking_date
        FROM bookings b WHERE b.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Booked Flights</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom Styles */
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
            max-width: 900px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            padding: 30px;
            margin-top: 40px;
            margin-bottom: 40px;
            color: #000;
        }

        footer {
      color: white;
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

<!-- MY FLIGHTS -->
<div class="container shadow">
    <h2 class="text-center mb-4">My Booked Flights</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($flight = $result->fetch_assoc()): ?>
            <div class="flight-summary">
                <h5>Flight Details</h5>
                <p><strong>Flight ID:</strong> <?= htmlspecialchars($flight['flight_id']) ?></p>
                <p><strong>From:</strong> <?= htmlspecialchars($flight['source']) ?></p>
                <p><strong>To:</strong> <?= htmlspecialchars($flight['destination']) ?></p>
                <p><strong>Customer Name:</strong> <?= htmlspecialchars($flight['customer_name']) ?></p>
                <p><strong>Customer Email:</strong> <?= htmlspecialchars($flight['customer_email']) ?></p>
                <p><strong>Customer Phone:</strong> <?= htmlspecialchars($flight['customer_phone']) ?></p>
                <p><strong>Passengers:</strong> <?= htmlspecialchars($flight['passengers']) ?></p>
                <p><strong>Payment Method:</strong> <?= htmlspecialchars($flight['payment_method']) ?></p>
                <p><strong>Booking Date:</strong> <?= htmlspecialchars($flight['booking_date']) ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="alert alert-warning">You have not booked any flights yet.</p>
    <?php endif; ?>
    
    <div class="text-center">
        <a href="index.php" class="btn btn-primary">Back to Home</a>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center">
    <div class="container d-flex flex-wrap justify-content-center align-items-center gap-3">
      <span>&copy; 2025 Horizon Airways. All rights reserved.</span>
    </div>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
