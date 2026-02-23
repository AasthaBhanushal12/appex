<div class="sidebar">
    <h3 style="color:white;text-align:center;">Library</h3>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_book.php">Add Book</a>
    <a href="manage_books.php">Manage Books</a>
    <a href="add_student.php">Add Student</a>
    <a href="issue_book.php">Issue Book</a>
    <a href="return_book.php">Return Book</a>
    <a href="../logout.php">Logout</a>
</div><?php
$current = basename($_SERVER['PHP_SELF']);
function navItem($file, $icon, $label, $current) {
    $active = ($current === $file) ? 'active' : '';
    return "<a href='{$file}' class='nav-item {$active}'><i class='bi {$icon}'></i><span>{$label}</span></a>";
}
?>
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">📚</div>
    <div>
      <div class="brand-name">Smart Library</div>
      <div class="brand-sub">Management System</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-title">Main</div>
    <?= navItem('dashboard.php','bi-grid-1x2','Dashboard',$current) ?>
    <?= navItem('analytics.php','bi-graph-up-arrow','Analytics',$current) ?>

    <div class="nav-section-title">Catalog</div>
    <?= navItem('add_book.php','bi-plus-circle','Add Book',$current) ?>
    <?= navItem('manage_books.php','bi-journals','Manage Books',$current) ?>

    <div class="nav-section-title">Students</div>
    <?= navItem('add_student.php','bi-person-plus','Add Student',$current) ?>
    <?= navItem('manage_students.php','bi-people','Manage Students',$current) ?>

    <div class="nav-section-title">Circulation</div>
    <?= navItem('issue_book.php','bi-arrow-right-circle','Issue Book',$current) ?>
    <?= navItem('return_book.php','bi-arrow-left-circle','Return Book',$current) ?>
    <?= navItem('overdue.php','bi-exclamation-triangle','Overdue Books',$current) ?>
  </nav>

  <div class="sidebar-footer">
    <div class="admin-info">
      <div class="admin-avatar"><?= strtoupper(substr($_SESSION['name'] ?? 'A', 0, 1)) ?></div>
      <div>
        <div class="admin-name"><?= htmlspecialchars($_SESSION['name'] ?? 'Admin') ?></div>
        <div class="admin-role">Administrator</div>
      </div>
    </div>
    <a href="../logout.php" class="btn-logout"><i class="bi bi-box-arrow-right"></i></a>
  </div>
</aside>