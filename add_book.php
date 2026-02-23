<?php
include("../config/auth.php");
include("../config/db.php");
$pageTitle = "Add Book";

$success = $error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
  $title    = mysqli_real_escape_string($conn, trim($_POST['title']));
  $author   = mysqli_real_escape_string($conn, trim($_POST['author']));
  $isbn     = mysqli_real_escape_string($conn, trim($_POST['isbn']));
  $genre    = mysqli_real_escape_string($conn, trim($_POST['genre']));
  $qty      = (int)$_POST['quantity'];
  $year     = (int)$_POST['year'];
  $publisher= mysqli_real_escape_string($conn, trim($_POST['publisher']));
  $desc     = mysqli_real_escape_string($conn, trim($_POST['description']));

  if(empty($title) || empty($author)) {
    $error = "Title and Author are required.";
  } else {
    $chk = mysqli_query($conn,"SELECT id FROM books WHERE isbn='$isbn' AND isbn != ''");
    if(mysqli_num_rows($chk) > 0) {
      $error = "A book with this ISBN already exists.";
    } else {
      mysqli_query($conn,"INSERT INTO books (title,author,isbn,genre,quantity,available,year,publisher,description)
        VALUES ('$title','$author','$isbn','$genre',$qty,$qty,$year,'$publisher','$desc')");
      $success = "Book <strong>".htmlspecialchars($title)."</strong> added successfully!";
    }
  }
}

// Get genres from existing books for suggestions
$genres_q = mysqli_query($conn,"SELECT DISTINCT genre FROM books WHERE genre != '' ORDER BY genre");

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main">
  <div class="topbar">
    <div class="page-title">Add New Book</div>
    <div class="topbar-right">
      <a href="manage_books.php" class="btn btn-outline btn-sm"><i class="bi bi-arrow-left"></i> Back to Books</a>
    </div>
  </div>

  <div class="page-content">
    <?php if($success): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= $success ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $error ?></div>
    <?php endif; ?>

    <div class="grid grid-2" style="align-items:start;">
      <div class="card">
        <div class="card-header">
          <span class="card-title">Book Information</span>
        </div>
        <div class="card-body">
          <form method="POST">
            <div class="grid grid-2">
              <div class="form-group" style="grid-column:1/-1;">
                <label class="form-label">Book Title *</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. The Great Gatsby" required value="<?= htmlspecialchars($_POST['title']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Author *</label>
                <input type="text" name="author" class="form-control" placeholder="e.g. F. Scott Fitzgerald" required value="<?= htmlspecialchars($_POST['author']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control" placeholder="e.g. 978-0-061-96436-9" value="<?= htmlspecialchars($_POST['isbn']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Genre</label>
                <input type="text" name="genre" class="form-control" placeholder="e.g. Fiction" list="genre-list" value="<?= htmlspecialchars($_POST['genre']??'') ?>">
                <datalist id="genre-list">
                  <?php while($g = mysqli_fetch_assoc($genres_q)): ?>
                  <option value="<?= htmlspecialchars($g['genre']) ?>">
                  <?php endwhile; ?>
                  <option value="Fiction"><option value="Non-Fiction"><option value="Science">
                  <option value="History"><option value="Biography"><option value="Technology">
                  <option value="Mathematics"><option value="Literature"><option value="Philosophy">
                </datalist>
              </div>
              <div class="form-group">
                <label class="form-label">Publisher</label>
                <input type="text" name="publisher" class="form-control" placeholder="Publisher name" value="<?= htmlspecialchars($_POST['publisher']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Publication Year</label>
                <input type="number" name="year" class="form-control" min="1800" max="<?= date('Y') ?>" placeholder="<?= date('Y') ?>" value="<?= htmlspecialchars($_POST['year']??'') ?>">
              </div>
              <div class="form-group" style="grid-column:1/-1;">
                <label class="form-label">Quantity / Copies *</label>
                <input type="number" name="quantity" class="form-control" min="1" value="<?= htmlspecialchars($_POST['quantity']??1) ?>" required>
              </div>
              <div class="form-group" style="grid-column:1/-1;">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Brief description..."><?= htmlspecialchars($_POST['description']??'') ?></textarea>
              </div>
            </div>
            <button type="submit" name="add_book" class="btn btn-gold"><i class="bi bi-plus-circle"></i> Add Book to Library</button>
          </form>
        </div>
      </div>

      <!-- Preview Card -->
      <div class="card" style="border:2px dashed var(--border); background: #faf9f6;">
        <div class="card-header" style="background:transparent;border-bottom:1px dashed var(--border);">
          <span class="card-title" style="color:var(--text-muted);">Tips & Guidelines</span>
        </div>
        <div class="card-body">
          <div style="display:flex;flex-direction:column;gap:16px;">
            <div style="display:flex;gap:12px;align-items:flex-start;">
              <div style="width:36px;height:36px;background:var(--gold-dim);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">📖</div>
              <div>
                <div style="font-weight:600;font-size:0.88rem;margin-bottom:3px;">Title & Author</div>
                <div class="text-sm text-muted">Use the full official title and author name as printed on the book.</div>
              </div>
            </div>
            <div style="display:flex;gap:12px;align-items:flex-start;">
              <div style="width:36px;height:36px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🔢</div>
              <div>
                <div style="font-weight:600;font-size:0.88rem;margin-bottom:3px;">ISBN</div>
                <div class="text-sm text-muted">Include the 13-digit ISBN for accurate cataloging and search.</div>
              </div>
            </div>
            <div style="display:flex;gap:12px;align-items:flex-start;">
              <div style="width:36px;height:36px;background:#f0fdf4;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">📦</div>
              <div>
                <div style="font-weight:600;font-size:0.88rem;margin-bottom:3px;">Quantity</div>
                <div class="text-sm text-muted">Enter the total number of physical copies available in the library.</div>
              </div>
            </div>
          </div>

          <div style="margin-top:24px;padding:16px;background:white;border-radius:12px;border:1px solid var(--border);">
            <div style="font-weight:600;margin-bottom:8px;font-size:0.9rem;">📊 Library Stats</div>
            <?php $total_copies = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(quantity) as t, SUM(available) as a FROM books")); ?>
            <div class="text-sm text-muted">Total copies: <strong style="color:var(--text);"><?= $total_copies['t'] ?? 0 ?></strong></div>
            <div class="text-sm text-muted mt-1">Available: <strong style="color:var(--success);"><?= $total_copies['a'] ?? 0 ?></strong></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>