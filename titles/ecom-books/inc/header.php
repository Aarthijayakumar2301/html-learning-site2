<!-- header.php -->
<?php require_once('inc/session.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Online Bookstore</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link rel="stylesheet" href="assets/css/style.css">
  
</head>
<body>
  
   <header style="display: flex; align-items: center; justify-content: space-between; padding: 10px 20px;">

  <!-- Logo and Title -->
  <div style="display: flex; align-items: center; gap: 15px;">
    <img src="uploads/book_covers/logo.webp" alt="Bookstore Logo" style="height: 40px; border-radius: 50%;">
    <h1 style="margin: 10px;">Bookstore</h1>
  </div>

  <!-- Navigation Bar -->
  <nav style="display: flex; gap: 25px; align-items: center;">
    <a href="index.php">Home</a>
    <a href="catalog.php">Catalog</a>
    <?php if(isset($_SESSION['user'])): ?>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
    <?php endif; ?>
    <a href="#" onclick="toggleCart()">Cart (<span id="cartCount">0</span>)</a>
  </nav>



   

  </header>
 <aside id="cartSidebar" class="cart-sidebar" style="display:none;">
  <h2>Your Cart</h2>
  <div id="cartItems" class="cart-items"></div>
  <div class="cart-footer">
    <div class="cart-total">Total: ₹<span id="cartTotal">0.00</span></div>
    <button class="btn-primary" onclick="alert('Checkout not implemented yet!')">Checkout</button>
  </div>
</aside>