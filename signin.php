<?php
session_start();
include("db.php");

$_SESSION['isLoggedIn'] = false; // Default to false

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role']; // 'staff' or 'customer'

    if (!empty($email) && !empty($password)) {
        if ($role == "staff") {
            $query = "SELECT * FROM staff WHERE email = '$email'";
        } else {
            $query = "SELECT * FROM user WHERE email = '$email'";
        }

        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user_data = mysqli_fetch_assoc($result);

            // Logic split: plain text for staff, hashed for customer
            $isValid = false;

            if ($role == "staff") {
                if ($password === $user_data['password']) {
                    $isValid = true;
                }
            } else {
                if (password_verify($password, $user_data['password'])) {
                    $isValid = true;
                }
            }

            if ($isValid) {
              $_SESSION['email'] = $user_data['email'];
              $_SESSION['role'] = $role;
          
              if ($role == "staff") {
                  echo "<script>alert('Login successful as Staff'); window.location.href = 'staff.php';</script>";
              } else {
                  $_SESSION['isLoggedIn'] = true;
          
                  // Fetch and store the user ID from the 'user' table
                  $emailEscaped = mysqli_real_escape_string($con, $email);
                  $idQuery = "SELECT id FROM user WHERE email = '$emailEscaped' LIMIT 1";
                  $idResult = mysqli_query($con, $idQuery);
                  if ($idResult && mysqli_num_rows($idResult) > 0) {
                      $idData = mysqli_fetch_assoc($idResult);
                      $_SESSION['user_id'] = $idData['id']; // store the id in session
                  }
          
                  echo "<script>
                      alert('Login successful as Customer');
                      window.location.href = 'indexfcustomer.php';
                  </script>";
              }
              exit;
          }          
            } else {
                echo "<script>alert('Invalid password');</script>";
            }
        } else {
            echo "<script>alert('User not found');</script>";
        }
    } else {
        echo "<script>alert('Please fill all fields');</script>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Signin Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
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
      min-height: 100vh;
      color: white;
      font-family: 'Segoe UI', sans-serif;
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

    .login-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 100px);
    }

    .login-container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      width: 400px;
      color: white;
    }

    .form-control, .btn {
      border-radius: 5px;
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .login-container label {
      font-weight: bold;
    }

    .forgot-password {
      text-align: center;
      display: block;
      margin-top: 10px;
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

      .login-container {
        width: 90%;
      }
    }
  </style>
</head>
<body>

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

  <div class="login-wrapper">
    <div class="login-container">
      <h2>Login</h2>
      <form method="POST" action="signin.php" class="signin-form">
  <div class="mb-3">
    <label for="role" class="form-label">Role</label>
    <select name="role" id="role" class="form-select" required>
      <option value="" disabled selected>Select your role</option>
      <option value="customer">Customer</option>
      <option value="staff">Staff</option>
    </select>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input 
      type="email" 
      name="email" 
      id="email" 
      class="form-control" 
      placeholder="Enter your email" 
      required>
  </div>

  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input 
      type="password" 
      name="password" 
      id="password" 
      class="form-control" 
      placeholder="Enter your password" 
      required>
  </div>

  <button type="submit" class="btn btn-primary w-100">Login</button>

  <div class="text-center mt-3">
    <span>Don't have an account? <a href="signup.php" class="text-info">Register</a></span>
  </div>

  <div class="text-center mt-2">
    <a href="#" class="forgot-password text-light">Forgot password?</a>
  </div>
</form>


      
    </div>
  </div>
  <footer class="py-3 text-center">
    <div class="container d-flex flex-wrap justify-content-center align-items-center gap-3">
      <span>&copy; 2025 Horizon Airways. All rights reserved.</span>
    </div>
  </footer>

</body>
</html>
