<?php
require_once 'connection.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $sql = "SELECT * FROM users WHERE Email='$email'";
  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['name'] = $row['name'];
      header("Location: dashboard.php");
      exit();
    } else {
      $error = "Incorrect password";
    }
  } else {
    $error = "User not found";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - Pet Nirvana</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body, html {
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    #bgVideo {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    .header {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(0, 0, 0, 0.6);
      padding: 18px 40px;
      position: relative;
      z-index: 2;
    }

    .logo {
      font-size: 2rem;
      font-weight: bold;
      color: #ee2677;
      text-decoration: none;
      font-family: "Aclonica", sans-serif;
      transition: color 0.3s;
    }

    .logo:hover {
      color: #00bcd4;
    }

    .header-right a {
      color: #fff;
      margin-left: 25px;
      text-decoration: none;
      font-size: 18px;
    }

    .header-right a:hover {
      color: #00bcd4;
    }

    .content {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
      min-height: 70vh;
    }

    .form-box {
      background: rgba(0, 0, 0, 0.75);
      padding: 40px 32px;
      border-radius: 15px;
      box-shadow: 0 6px 32px rgba(0, 0, 0, 0.3);
      color: #fff;
      max-width: 400px;
      width: 100%;
    }

    .form-box h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 2em;
    }

    .form-box form {
      display: flex;
      flex-direction: column;
    }

    .form-box input[type="email"],
    .form-box input[type="password"] {
      padding: 10px 12px;
      margin-bottom: 12px;
      border: none;
      border-radius: 7px;
      font-size: 1em;
      outline: none;
    }

    .form-box input[type="submit"] {
      width: 100%;
      padding: 12px;
      border-radius: 7px;
      border: none;
      background: #00bcd4;
      color: #fff;
      font-weight: bold;
      font-size: 1.1em;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
    }

    .form-box input[type="submit"]:hover {
      background: #ee2677;
      transform: translateY(-2px) scale(1.03);
    }

    .form-box .message {
      font-size: 0.95em;
      text-align: center;
      margin-bottom: 15px;
    }

    .form-box .error {
      color: #ff6c6c;
    }

    .form-box .valid {
      color: #8ef58f;
    }

    .form-box .toggle-password {
      text-align: right;
      margin-top: -10px;
      margin-bottom: 2px;
      font-size: 0.85em;
      color: #00bcd4;
      cursor: pointer;
    }

    .form-box p {
      margin-top: 10px;
      text-align: center;
    }

    .form-box a {
      color: #00bcd4;
      text-decoration: none;
    }

    .form-box a:hover {
      color: #ee2677;
    }
.form-box a {
  color: #00bcd4;
  text-decoration: none;
  font-weight: 500;
}

.form-box a:hover {
  color: #ee2677;
}
.password-wrapper {
  position: relative;
  width: 100%;
  display: flex;
  align-items: center;
}

.password-wrapper input {
  width: 100%;
  padding: 10px 12px;
  padding-right: 80px; /* enough space for toggle */
  border-radius: 7px;
  border: none;
  font-size: 1em;
  box-sizing: border-box;
}

.toggle-password {
  position: absolute;
  right: 15px;
  font-size: 0.85em;
  color: #00bcd4;
  cursor: pointer;
  user-select: none;
}

    .footer {
      background: rgba(0, 0, 0, 0.6);
      color: #fff;
      text-align: center;
      padding: 20px 0;
      font-family: 'Poppins', sans-serif;
      box-shadow: 0 -2px 12px rgba(0, 0, 0, 0.06);
    }

    .footer h3 {
      margin-bottom: 10px;
      color: #ee2677;
      font-size: 1.4em;
    }

    .footer p {
      color: #fff7f0;
      font-size: 1.1em;
    }

    @media (max-width: 700px) {
      .header, .footer {
        flex-direction: column;
        text-align: center;
        padding: 15px 10px;
      }

      .header-right {
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>
  <video id="bgVideo" autoplay muted loop>
    <source src="./Video/dggo25.mp4" type="video/mp4">
  </video>

  <div class="header">
    <a href="index.php" class="logo">🐾PetNirvana</a>
    <div class="header-right">
      <a href="./HomePage.html">Home</a>
      <a href="./FifthPage.html">Doctor</a>
      <a href="./ContactUS.html">Contact</a>
      <a href="./WhyUs.html">Why Us</a>
    </div>
  </div>

  <div class="content">
    <div class="form-box">
      <h2>Login</h2>
      <?php if ($error) echo "<div class='message error'>$error</div>"; ?>
      <form method="post" id="loginForm">
        <input type="email" name="email" placeholder="Email" required id="email">
        <small id="emailError" class="message"></small>

        <div class="password-wrapper">
  <input type="password" name="password" placeholder="Password" required id="passwordField">
  <span class="toggle-password" onclick="togglePassword()">Show</span>
</div>
<small id="passwordError" class="message"></small>


        <input type="submit" value="Login">
      </form>
<p><a href="forgotPassword.php">Forgot Password?</a></p>
<p>New user? <a href="register.php">Create account</a></p>
<p><a href="index.php">Back to Home</a></p>

    </div>
  </div>

  <div class="footer">
    <div class="col3">
      <h3>Contact</h3>
      <p>Email: info@petnirvana.com</p>
    </div>
  </div>

  <!-- JS: Show/Hide Password & Validation -->
  <script>
    function togglePassword() {
      const field = document.getElementById("passwordField");
      const toggle = document.querySelector(".toggle-password");
      if (field.type === "password") {
        field.type = "text";
        toggle.textContent = "Hide Password";
      } else {
        field.type = "password";
        toggle.textContent = "Show Password";
      }
    }

    document.getElementById("email").addEventListener("input", function () {
      const pattern = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;
      const msg = document.getElementById("emailError");
      if (!pattern.test(this.value)) {
        msg.textContent = "Invalid email format.";
        msg.classList.remove("valid");
      } else {
        msg.textContent = "Email looks good!";
        msg.classList.add("valid");
      }
    });

    document.getElementById("passwordField").addEventListener("input", function () {
      const msg = document.getElementById("passwordError");
      if (this.value.length < 6) {
        msg.textContent = "Password must be at least 6 characters.";
        msg.classList.remove("valid");
      } else {
        msg.textContent = "Strong enough!";
        msg.classList.add("valid");
      }
    });
  </script>
</body>
</html>
