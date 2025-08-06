<?php
include('inc/header.php'); // ✅ Make sure CSS is linked here
include('inc/db.php');

// Fetch latest 4 books
$books = $conn->query("SELECT * FROM books ORDER BY id DESC LIMIT 4");
?>

<!-- Main layout with sidebar + content -->
<div style="display: flex; min-height: 100vh;">

  <!-- Sidebar -->
  <aside class="sidebar" style="width: 250px; background-color: #f4f4f4; padding: 20px;">
  <h3>Categories</h3>
  <ul style="list-style: none; padding-left: 0;">
    <li><a href="catalog.php?category=1">Fiction</a></li>
    <li><a href="catalog.php?category=2">Non-Fiction</a></li>
    <li><a href="catalog.php?category=3">Science</a></li>
    <li><a href="catalog.php?category=4">Web Technology</a></li>
    <li><a href="catalog.php?category=5">Computer Networks</a></li>
  </ul>
</aside>

  <!-- Book Grid -->
  <div class="book-grid" style="flex-grow: 1; padding: 10px;">
   


    <?php while($book = $books->fetch_assoc()): ?>
      <div class="book-card">
        <img src="uploads/book_covers/<?= $book['image'] ?>" alt="<?= $book['title'] ?>" width="100">
        <h4><?= $book['title'] ?></h4>
        <p>₹<?= $book['price'] ?></p>
      </div>
    <?php endwhile; ?>
  </div>

</div>

<?php include('inc/footer.php'); ?>
