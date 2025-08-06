<?php
include('inc/header.php');
include('inc/db.php');

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Fetch category name if category is selected
if ($category_id) {
  $cat_result = $conn->query("SELECT name FROM categories WHERE id = $category_id");
  $category = $cat_result->fetch_assoc();
  $category_name = isset($category['name']) ? $category['name'] : 'Unknown';
  echo "<h2  class='section-heading'>$category_name</h2>";

  $books = $conn->query("SELECT * FROM books WHERE category_id = $category_id");
} else {
  echo "<h2 class='section-heading'>All Categories</h2>";
  $books = $conn->query("SELECT * FROM books");
}
?>

<div class="book-grid">
  <?php while($book = $books->fetch_assoc()): ?>
    <div class="book-card">
      <img src="uploads/book_covers/<?= $book['image'] ?: 'default.png' ?>" 
           alt="<?= htmlspecialchars($book['title']) ?>" 
           width="100" class="book-image"
           onerror="this.src='uploads/book_covers/default.png'">

      <h4><?= htmlspecialchars($book['title']) ?></h4>
      <p>₹<?= $book['price'] ?></p>
      <p><strong><?= htmlspecialchars($book['author']) ?></strong></p>
      <button type="button" onclick="addToCart(<?= $book['id'] ?>, '<?= addslashes($book['title']) ?>', <?= $book['price'] ?>)">
        Add to Cart
      </button>
    </div>
  <?php endwhile; ?>
</div>

<?php include('inc/footer.php'); ?>
