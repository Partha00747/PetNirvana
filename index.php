<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pet Nirvana</title>
  <link rel="stylesheet" href="style.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Aclonica&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      width: 100%;
      overflow-x: hidden;
      font-family: Arial, sans-serif;
    }

    #bgVideo {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      object-fit: cover;
    }

    .header {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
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
      display: flex;
      align-items: center;
      gap: 0.5em;
      text-decoration: none;
      user-select: none;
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

    .page-wrapper {
      min-height: 100%;
      display: flex;
      flex-direction: column;
    }

    .content {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      z-index: 1;
      padding: 30px 20px;
    }

    .form-box {
      background: rgba(0, 0, 0, 0.75);
      padding: 40px 32px;
      border-radius: 15px;
      box-shadow: 0 6px 32px rgba(0, 0, 0, 0.3);
      color: #fff;
      max-width: 400px;
      width: 100%;
      text-align: center;
      position: relative;
    }

    .form-box h2 {
      margin-bottom: 20px;
      font-size: 2em;
      font-weight: 600;
    }

    .form-box a {
      display: block;
      margin-top: 15px;
    }

    .form-box button {
      width: 100%;
      padding: 12px;
      border-radius: 7px;
      border: none;
      background: #00bcd4;
      color: #fff;
      font-weight: bold;
      font-size: 1.1em;
      cursor: pointer;
      transition: background 0.3s, color 0.3s, transform 0.2s;
      box-shadow: 0 2px 8px rgba(0, 188, 212, 0.2);
    }

    .form-box button:hover {
      background: #ee2677;
      color: #fff7f0;
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 4px 16px rgba(238, 38, 119, 0.2);
    }

    .footer {
      background: rgba(0,0,0,0.6);
      color: #fff;
      padding: 20px 0;
      text-align: center;
      font-family: 'Poppins', 'Segoe UI', sans-serif;
      box-shadow: 0 -2px 12px rgba(0,0,0,0.06);
    }

    .footer h3 {
      margin-bottom: 10px;
      color: #ee2677;
      font-size: 1.4em;
    }

    .footer p {
      margin: 0;
      font-size: 1.1em;
      color: #fff7f0;
    }

    .footer a {
      color: #ee2677;
      text-decoration: none;
    }

    .footer a:hover {
      color: #fff;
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

      .header-right a {
        margin-left: 10px;
        font-size: 16px;
      }
    }
  </style>
</head>
<body>
  <video id="bgVideo" autoplay muted loop>
    <source src="./Video/bg/bg22.mp4" type="video/mp4">
  </video>

  <div class="header">
    <a href="index.php" class="logo">🐾PetNirvana</a>
    <div class="header-right">
      <a href="./HomePage.html">Home</a>
      <a href="./FifthPage.html">Doctor</a>
      <a href="./Exotic.html">Exotics</a>
      <a href="./forgotPassword.php">Forgot Password</a>
    </div>
  </div>

  <div class="page-wrapper">
    <div class="content">
      <div class="form-box">
        <h2>Welcome!</h2>
        <a href="login.php"><button>Login</button></a>
        <a href="register.php"><button>Register</button></a>
      </div>
    </div>

    <div class="footer">
      <h3>Contact</h3>
      <p>Email: info@petnirvana.com</p>
    </div>
  </div>
</body>
</html>
