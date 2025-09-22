<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Passenger Search - Airline Staff</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="stylestaff.css" />
</head>
<body>
  <nav>
    <a href="#" class="logo">Horizon Airways</a>
    <div class="nav-center">
      <ul>
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="booking.php">Booking</a></li>
      </ul>
    </div>
  </nav>

  <main class="flex-grow-1 container py-4">
    <h2 class="text-center">Staff Lookup</h2>

    <!-- 🔍 Search Bar -->
    <form id="searchForm" class="d-flex">
      <input type="text" class="form-control me-2" id="passengerIdInput" placeholder="Enter Passenger ID (e.g. P001)" />
      <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <!-- 🔽 Table Result -->
    <div class="table-container">
      <table id="resultTable" class="table table-striped table-bordered">
        <thead class="table-dark">
          <tr>
            <th>PNR Number</th>
            <th>Date</th>
            <th>Aircraft</th>
            <th>Crew</th>
            <th>Flight</th>
            <th>Pilot</th>
          </tr>
        </thead>
        <tbody>
          <!-- Dynamic rows inserted here -->
        </tbody>
      </table>
    </div>
  </main>

  <!-- Footer at the bottom -->
  <footer class="py-3 text-center mt-auto">
    <div class="container d-flex flex-wrap justify-content-center align-items-center gap-3">
      <span>&copy; 2025 Horizon Airways. All rights reserved.</span>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script src="scriptstaff.js"></script>
</body>
</html>
