<?php 
// Connect to the database
$conn = new mysqli("localhost", "root", "", "horizonairways");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$from = $_POST['source'];
$to = $_POST['destination'];
$departure_date = $_POST['departure_date'];
$return_date = $_POST['return_date'];

// Fetch matching flights with aircraft and pilot info
$sql = "SELECT f.*, a.aname AS aircraft_name, p.pname AS pilot_name 
        FROM flight f 
        JOIN aircraft a ON f.aircraftid = a.aircraftid 
        JOIN pilot p ON f.pilotid = p.pilotid 
        WHERE f.source = ? AND f.destination = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Available Flights</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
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

    .container {
      flex: 1;
      margin-top: 40px;
      margin-bottom: 80px;
    }

    .card-bg {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 10px;
      padding: 20px;
      color: #000;
    }

    table th, table td {
      vertical-align: middle;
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
        <li><a href="booking.php" class="active">Booking</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <div class="container">
    <h2 class="text-center mb-4">Available Flights from <?= htmlspecialchars($from) ?> to <?= htmlspecialchars($to) ?></h2>

    <div class="card-bg shadow">
      <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>Flight Number</th>
              <th>Aircraft</th>
              <th>Pilot</th>
              <th>Departure Time</th>
              <th>Arrival Time</th>
              <th>Departure Date</th>
              <th>Return Date</th>
              <th>Price ($)</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['flightid']) ?></td>
                <td><?= htmlspecialchars($row['aircraft_name']) ?></td>
                <td><?= htmlspecialchars($row['pilot_name']) ?></td>
                <td><?= htmlspecialchars($row['departure_time']) ?></td>
                <td><?= htmlspecialchars($row['arrival_time']) ?></td>
                <td><?= htmlspecialchars($row['fdate']) ?></td>
                <td><?= htmlspecialchars($return_date) ?></td>
                <td><?= htmlspecialchars($row['price']) ?></td>
                <td>
                  <a href="bookingconfirm.php?flightid=<?= urlencode($row['flightid']) ?>&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>&departure_date=<?= urlencode($departure_date) ?>&return_date=<?= urlencode($return_date) ?>" class="btn btn-primary">Book</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="alert alert-warning">No flights found for the selected route.</p>
      <?php endif; ?>

      <a href="booking.php" class="btn btn-secondary mt-3">Back to Booking</a>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <p>&copy; 2025 Horizon Airways. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
