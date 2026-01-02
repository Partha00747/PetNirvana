<?php
require_once 'connection.php';
$step = 1;
$error = $success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $check = "SELECT * FROM users WHERE Email='$email'";
    $result = $conn->query($check);
    if ($result->num_rows > 0) {
      $step = 2; // move to password reset form
    } else {
      $error = "Email not found!";
    }
  }

  if (isset($_POST['new_password']) && isset($_POST['reset_email'])) {
    $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $email = $_POST['reset_email'];
    $sql = "UPDATE users SET Password='$newPassword' WHERE Email='$email'";
    if ($conn->query($sql) === TRUE) {
      $success = "Password updated successfully. <a href='login.php'>Login here</a>";
      $step = 1;
    } else {
      $error = "Failed to update password.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Forgot Password - Pet Nirvana</title>
  <style>
     @import url('https://fonts.googleapis.com/css2?family=Aclonica&family=Agu+Display&family=Benne&family=Bona+Nova+SC:ital,wght@0,400;0,700;1,400&family=Edu+AU+VIC+WA+NT+Arrows:wght@400..700&family=Encode+Sans+SC:wght@100..900&family=Fresca&family=Fugaz+One&family=Gabriela&family=Gafata&family=Iceland&family=Lacquer&family=Mali:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&family=Marko+One&family=Montserrat+Alternates:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=MuseoModerno:ital,wght@0,100..900;1,100..900&family=Nabla&family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&family=RocknRoll+One&family=Rubik:ital,wght@0,300..900;1,300..900&family=Snowburst+One&family=Source+Code+Pro:ital,wght@0,200..900;1,200..900&family=Space+Grotesk:wght@300..700&family=Uncial+Antiqua&family=Varela+Round&family=Vibes&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      font-family: Arial, sans-serif;
      color: #333;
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

    header {
      background: rgba(0, 0, 0, 0.6);
      padding: 12px 20px;
      color: #fff;
      font-weight: bold;
    }
    header h3{
        text-align: center;
        margin-top: -20px;
        font-family: "Aclonica", sans-serif;
        font-size: 1.5em;
    }
    header a {
      color: #00bcd4;
      text-decoration: none;
      font-size: 0.95em;
    }

    header a:hover {
      color: #ee2677;
    }

    .form-box {
      background: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 10px;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
      margin: 60px auto;
      margin-top: 130px;
    }

    .form-box h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .form-box input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 1em;
    }

    .form-box input[type="submit"] {
      background: #00bcd4;
      color: #fff;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
    }

    .form-box input[type="submit"]:hover {
      background: #ee2677;
      transform: scale(1.03);
    }

    .form-box p {
      text-align: center;
      margin-top: 10px;
    }

    .message {
      text-align: center;
      font-size: 0.95em;
      margin-bottom: 10px;
    }

    .success {
      color: green;
    }

    .error {
      color: red;
    }

    footer {
      position: fixed;
      bottom: 0;
      width: 100%;
      background: rgba(0, 0, 0, 0.6);
      color: #fff7f0;
      text-align: center;
      padding: 10px;
      font-size: 0.9em;
    }
  </style>
</head>
<body>

  <!-- Background video -->
  <video id="bgVideo" autoplay muted loop>
    <source src="./Video/vd5.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- Header -->
  <header>
    <a href="javascript:history.back()">← Back</a>
    &nbsp;&nbsp;|&nbsp;&nbsp;
    <h3>🐾PetNirvana</h3>
  </header>

  <!-- Main Form -->
  <div class="form-box">
    <h2>Forgot Password ?</h2>
    <?php if ($error) echo "<div class='message error'>$error</div>"; ?>
    <?php if ($success) echo "<div class='message success'>$success</div>"; ?>

    <?php if ($step === 1): ?>
      <form method="POST">
        <input type="email" name="email" placeholder="Enter your registered email" required />
        <input type="submit" value="Next" />
      </form>
    <?php elseif ($step === 2): ?>
      <form method="POST">
        <input type="hidden" name="reset_email" value="<?= htmlspecialchars($email) ?>" />
        <input type="password" name="new_password" placeholder="Enter new password" required />
        <input type="submit" value="Reset Password" />
      </form>
      <p><a href="login.php">Cancel</a></p>
    <?php endif; ?>
  </div>

  <!-- Footer -->
  <footer>
    © 2025 Pet Nirvana | Created by Partha ❤️
  </footer>

</body>
</html>
