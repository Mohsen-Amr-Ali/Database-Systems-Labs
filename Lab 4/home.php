<?php
  session_start();

  if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
  }
  
  
  $username = $_SESSION['username'];
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 4 - Home</title>
  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    
    .center {
      opacity: 1 !important;
    }
    
    
    .container .top:before,
    .container .top:after,
    .container .bottom:before,
    .container .bottom:after {
      margin-left: 200px;
      transform-origin: -200px 50%;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="top"></div>
    <div class="bottom"></div>

    <div class="center">
      <h2>Hello, <?php echo htmlspecialchars($username); ?>!</h2>
      
      <div style="margin-top:30px; text-align:center;">
        <form action="logout.php" method="POST" style="display:inline;">
          <button type="submit">Logout</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
