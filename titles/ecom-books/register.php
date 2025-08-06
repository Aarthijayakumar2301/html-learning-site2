<?php include('inc/header.php'); include('inc/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $conn->query("INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$pass')");
  echo "<p>Registered! <a href='login.php'>Login</a></p>";
}
?>

<div class="login-container"> <!-- same class reused -->
  <h2>Register</h2>
  <form method="POST">
    <label for="username">Username</label>
    <input name="username" id="username" required>

    <label for="email">Email</label>
    <input name="email" id="email" required>

    <label for="password">Password</label>
    <input name="password" id="password" type="password" required>

    <button type="submit">Register</button>
  </form>
</div>

<?php include('inc/footer.php'); ?>
