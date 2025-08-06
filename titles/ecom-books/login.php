<?php include('inc/header.php'); include('inc/db.php');
 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $pass = $_POST['password'];

  $res = $conn->query("SELECT * FROM users WHERE email = '$email'");
  $user = $res->fetch_assoc();

  if ($user && password_verify($pass, $user['password'])) {
    $_SESSION['user'] = $user;
    header("Location: index.php");
    exit;
  } else {
    echo "<p>Invalid login!</p>";
  }
}
?>

<div class="login-container">
  <h2>Login</h2>
  <form method="POST">
    <label for="email">Email</label>
    <input name="email" id="email" required>

    <label for="password">Password</label>
    <input name="password" id="password" type="password" required>

    <button type="submit">Login</button>
    <a href="register.php" class="register-link-button">New user? Register</a>
  </form>
</div>
<?php include('inc/footer.php'); ?>
