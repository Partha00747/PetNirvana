<?php
require_once 'connection.php';
$error = $success = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $check = "SELECT * FROM users WHERE Email='$email'";
  $result = $conn->query($check);
  if ($result->num_rows > 0) {
    $error = "Email already exists";
  } else {
    $sql = "INSERT INTO users (Name, Email, Password) VALUES ('$name', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
      $success = "Registration successful! You can now login.";
    } else {
      $error = "Error: " . $conn->error;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Pet Nirvana</title>
  <link rel="stylesheet" href="style.css">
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
      font-family: "Aclonica", sans-serif;
      font-size: 2rem;
      font-weight: bold;
      color: #ee2677;
      letter-spacing: 2px;
      text-decoration: none;
      text-shadow: 0 2px 10px rgba(238, 38, 119, 0.08);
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

    .form-box input[type="text"],
    .form-box input[type="email"],
    .form-box input[type="password"] {
      padding: 10px 12px;
      margin-bottom: 15px;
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
      transition: background 0.3s, box-shadow 0.3s;
    }

    .form-box input[type="submit"]:hover {
      background: #ee2677;
      box-shadow: 0 4px 16px rgba(238, 38, 119, 0.2);
    }

    .form-box .message {
      margin-bottom: 15px;
      font-size: 0.95em;
      text-align: center;
    }

    .message.success { color: #8ef58f; }
    .message.error { color: #ff6c6c; }

    .form-box p {
      margin-top: 15px;
      text-align: center;
    }

    .form-box a {
      color: #00bcd4;
      text-decoration: none;
    }

    .form-box a:hover {
      color: #ee2677;
    }
    .input-message {
  font-size: 0.85em;
  margin: -10px 0 10px 0;
  display: block;
  color: #ff6c6c;
  transition: color 0.3s;
}
.input-message.valid {
  color: #8ef58f;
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
        padding: 15px 10px;
        flex-direction: column;
        text-align: center;
      }

      .header-right {
        margin-top: 10px;
      }

      .form-box {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <video id="bgVideo" autoplay muted loop>
    <source src="./Video/bg/bg28.mp4" type="video/mp4">
  </video>

  <div class="header">
    <a href="index.php" class="logo">🐾PetNirvana</a>
    <div class="header-right">
      <a href="index.php">Home</a>
      <a href="#">Doctor</a>
      <a href="#">Shop</a>
      <a href="#">List</a>
    </div>
  </div>

  <div class="content">
    <div class="form-box">
      <h2>Register</h2>
      <?php
        if ($error) echo "<div class='message error'>$error</div>";
        if ($success) echo "<div class='message success'>$success</div>";
      ?>
      <form method="post" id="registerForm">
  <input type="text" name="name" placeholder="Name" required id="name">
  <small id="nameError" class="input-message"></small>

  <input type="email" name="email" placeholder="Email" required id="email">
  <small id="emailError" class="input-message"></small>

  <input type="password" name="password" placeholder="Password" required id="passwordField">
  <small id="passwordError" class="input-message"></small>

  <input type="submit" value="Register">
</form>

      <p>Already have an account? <a href="login.php">Login here</a></p>
      <p><a href="index.php">Back to Home</a></p>
    </div>
  </div>

  <div class="footer">
    <h3>Contact</h3>
    <p>Email: info@petnirvana.com</p>
  </div>
<script>
  const nameInput = document.getElementById("name");
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("passwordField");

  const nameError = document.getElementById("nameError");
  const emailError = document.getElementById("emailError");
  const passwordError = document.getElementById("passwordError");

  nameInput.addEventListener("input", () => {
    if (nameInput.value.length < 3) {
      nameError.textContent = "Name must be at least 3 characters.";
      nameError.classList.remove("valid");
    } else {
      nameError.textContent = "Looks good!";
      nameError.classList.add("valid");
    }
  });

  emailInput.addEventListener("input", () => {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!pattern.test(emailInput.value)) {
      emailError.textContent = "Please enter a valid email.";
      emailError.classList.remove("valid");
    } else {
      emailError.textContent = "Email looks valid!";
      emailError.classList.add("valid");
    }
  });

  passwordInput.addEventListener("input", () => {
    if (passwordInput.value.length < 6) {
      passwordError.textContent = "Password must be at least 6 characters.";
      passwordError.classList.remove("valid");
    } else {
      passwordError.textContent = "Strong enough!";
      passwordError.classList.add("valid");
    }
  });
</script>

  <!-- Optional JS: Add password toggle in future -->
</body>
</html>
