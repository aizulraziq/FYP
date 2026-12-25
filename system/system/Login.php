<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Abey Kaybee Cafe</title>
  <link rel="stylesheet" href="login.css">
  <script>
    window.onload = function() {
          alert('Your signup was successful!');
        }
  </script>
</head>
<body>
  <h1 class="title">Abey Kaybee Cafe</h1>
  <div class="login-container">
    <h2>Login</h2>
    <form action="login_process.php" method="POST">
      <input type="text" name="Username" placeholder="Username" required>
      <input type="PhoneNumber" name="PhoneNumber" placeholder="PhoneNumber" required>
      <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="signup.php">Sign up</a></p>
  </div>
</body>
</html>
