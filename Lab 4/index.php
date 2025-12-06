<?php
  session_start();

  if(isset($_SESSION['username'])){
    header("Location: home.php");
    exit;
  }
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 4 - Login & Registeration</title>
  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="top"></div>
    <div class="bottom"></div>

    <div class="center">
      <h2 id="form-title">Login</h2>
      <form id="auth-form" method="POST" action="login.php" autocomplete="off" novalidate>
        <div id="username-field" style="display:none; width:100%">
          <input type="text" id="username" name="username" placeholder="Username">
        </div>

        <input type="email" id="email" name="email" placeholder="Email">
        <input type="password" id="password" name="password" placeholder="Password">
        <div id="confirm-field" style="display:none; width:100%">
          <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm Password">
        </div>

        <div style="width:100%; text-align:center; margin-top:10px">
          <button type="submit" id="submit-btn">Login</button>
          <button type="button" id="toggle-btn" class="toggle-link">Register</button>
        </div>
      </form>


      <div id="message" style="margin-top:10px; color:#b00"></div>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>
</html>
