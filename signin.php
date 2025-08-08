<?php 
require 'adminFunctions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = signinAdmin($email, $password);

    if ($result['success']) {
        header("Location: admindashboard.php");
        exit;
    } else {
        $error = $result['error'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In | InfinityWaves</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./assets/styles.css">
</head>
<body>
  <div class="container">
        <div class="logo">InfinityWaves</div>
        
        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to continue shopping</p>

        <form method="POST" action="signin.php">
             <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="your@gmail.com">
            </div>
             
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••••">
            </div>
             <div class="forgot-password">
                <a href="#">Forgot Password?</a>
            </div>
              
            <button type="submit" class="sign-in-btn">Sign In</button>
        </form>

        <div class="divider">
            <span>or continue with</span>
        </div>
         
  
   </div>
</body>
</html>
