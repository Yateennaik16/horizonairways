<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Airline Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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

    h2 {
      font-size: 3rem;
      font-weight: bold;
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
    <h2 class="text-center mb-4">Book Your Flight</h2>
    <div class="card p-4 shadow">
      <form id="bookingForm" method="POST" action="flights.php">
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="from" class="form-label">From</label>
            <select class="form-select" id="from" name="source" required>
              <option value="">Select Departure</option>
              <option value="New York">New York</option>
              <option value="London">London</option>
              <option value="Paris">Paris</option>
              <option value="Tokyo">Tokyo</option>
              <option value="Dubai">Dubai</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="to" class="form-label">To</label>
            <select class="form-select" id="to" name="destination" required>
              <option value="">Select Destination</option>
              <option value="Los Angeles">Los Angeles</option>
              <option value="Mumbai">Mumbai</option>
              <option value="Spain">Spain</option>
              <option value="Italy">Italy</option>
              <option value="Germany">Germany</option>
            </select>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="departure" class="form-label">Departure Date</label>
            <input type="date" class="form-control" id="departure" name="departure_date" required>
          </div>
          <div class="col-md-6">
            <label for="return" class="form-label">Return Date (Optional)</label>
            <input type="date" class="form-control" id="return" name="return_date">
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="passengers" class="form-label">Passengers</label>
            <select class="form-select" id="passengers" name="passengers" required>
              <option value="1">1 Passenger</option>
              <option value="2">2 Passengers</option>
              <option value="3">3 Passengers</option>
              <option value="4">4+ Passengers</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="payment" class="form-label">Payment Method</label>
            <select class="form-select" id="payment" name="payment_method" required>
              <option value="cash">Cash</option>
              <option value="credit">Credit Card</option>
              <option value="debit">Debit Card</option>
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Search Flights</button>
      </form>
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
