<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['firstName'];
    $last_name = $_POST['lastName'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirmPassword'];

    if (!empty($email) && !empty($password) && !is_numeric($email)) {
        if ($password !== $confirm_password) {
            echo "<script>alert('Passwords do not match.');</script>";
        } else {
            // Hash password for security (recommended)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO user (firstName, lastName, dob, gender, mobile, email, password) 
                      VALUES ('$first_name', '$last_name', '$dob', '$gender', '$mobile', '$email', '$hashed_password')";

            if (mysqli_query($con, $query)) {
                echo "<script>alert('Successfully Registered! Redirecting to login...'); 
                window.location.href = 'signin.php';</script>";
                exit();
            } else {
                echo "<script>alert('Database error: " . mysqli_error($con) . "');</script>";
            }
        }
    } else {
        echo "<script>alert('Please enter valid information');</script>";
    }
}
?>










<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Signup Page</title>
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
    }

    body {
      display: flex;
      flex-direction: column;
      background: linear-gradient(rgba(4,144,139,0.4), rgba(40,15,229,0.4)), url('background.jpg') no-repeat center center/cover;
      color: white;
      font-family: 'Segoe UI', sans-serif;
    }

    nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 50px;
      position: relative;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: bold;
      text-decoration: none;
      color: white;
      position: absolute;
      left: 50px;
    }

    .nav-center {
      margin: 0 auto;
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

    main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding-top: 30px;
      padding-bottom: 30px;
    }

    .signup-container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      width: 400px;
      color: white;
    }

    .signup-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .form-control, .btn-submit {
      border-radius: 5px;
    }

    label {
      font-weight: bold;
    }

    footer {
      background-color: rgba(0, 0, 0, 0.6);
      color: white;
      padding: 20px 0;
      text-align: center;
    }

    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: center;
        padding: 20px;
      }

      .logo {
        position: static;
        margin-bottom: 10px;
      }

      .nav-center {
        margin: 0;
      }

      .nav-center ul {
        flex-direction: column;
        align-items: center;
        gap: 10px;
      }

      .signup-container {
        width: 90%;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <nav>
    <a href="#" class="logo">Horizon Airways</a>
    <div class="nav-center">
      <ul>
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </div>
  </nav>

  <!-- Main Signup Form -->
  <main>
    <div class="signup-container">
      <h2>Signup</h2>
      <form action="signup.php" method="POST">
        <div class="row mb-3">
          <div class="col">
            <label for="firstName">First Name</label>
            <input type="text" id="firstName" name="firstName" class="form-control" required>
          </div>
          <div class="col">
            <label for="lastName">Last Name</label>
            <input type="text" id="lastName" name="lastName" class="form-control" required>
          </div>
        </div>
      
        <div class="mb-3">
          <label for="dob">Date of Birth</label>
          <input type="date" id="dob" name="dob" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="gender">Gender</label>
          <select id="gender" name="gender" class="form-control" required>
            <option value="" disabled selected>Select your gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        

      
        <div class="mb-3">
          <label for="mobile">Mobile Number</label>
          <input type="tel" id="mobile" name="mobile" class="form-control" pattern="[0-9]{10}" title="Enter a 10-digit mobile number" required>
        </div>
      
        <div class="mb-3">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" class="form-control" required>
        </div>
      
        <div class="mb-3">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control" required>
        </div>
      
        <div class="mb-3">
          <label for="confirmPassword">Confirm Password</label>
          <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
        </div>
      
        <button type="submit" class="btn btn-success w-100 btn-submit">Create Account</button>
      
        <div class="text-center mt-3">
          <span>Already have an account? <a href="signin.php" class="text-info">Login</a></span>
        </div>
      </form>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p>&copy; 2025 Horizon Airways. All rights reserved.</p>
    </div>
  </footer>
  
</body>
</html>
