
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Abey Kaybee Cafe</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <h1 class="title">Abey Kaybee Cafe</h1>
  <div class="login-container">
    <h2>Sign Up</h2>
    <form action="SignUp.inc.php" method="POST">
      <input type="text" name="username" placeholder="username" required>
      <input type="text" name="phonenumber" placeholder="phonenumber" required>
      <button type="submit" name="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="Login.php">Login</a></p>
  </div>
</body>
</html>
