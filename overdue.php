<?php
include("../config/auth.php");
include("../config/db.php");
$pageTitle = "Overdue Books";

$overdue_q = mysqli_query($conn,"
  SELECT t.*, b.title as book_title, b.author,
         u.name as student_name, u.email as student_email, u.roll_no, u.phone,
         DATEDIFF(CURDATE(), t.due_date) as days_late,
         DATEDIFF(CURDATE(), t.due_date) * 2 as fine
  FROM transactions t
  JOIN books b ON t.book_id=b.id
  JOIN users u ON t.student_id=u.id
  WHERE t.status='issued' AND t.due_date < CURDATE()
  ORDER BY days_late DESC
");

$total_fine = 0;
$rows = [];
while($r = mysqli_fetch_assoc($overdue_q)) {
  $total_fine += $r['fine'];
  $rows[] = $r;
}

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main">
  <div class="topbar">
    <div class="page-title">Overdue Books</div>
    <div class="topbar-right">
      <a href="return_book.php" class="btn btn-outline btn-sm"><i class="bi bi-arrow-left-circle"></i> Process Returns</a>
    </div>
  </div>

  <div class="page-content">
    <?php if(count($rows) === 0): ?>
    <div class="card" style="text-align:center;padding:60px;">
      <div style="font-size:3rem;margin-bottom:16px;">🎉</div>
      <div style="font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--navy);margin-bottom:8px;">No Overdue Books!</div>
      <div class="text-muted">All books have been returned on time.</div>
    </div>
    <?php else: ?>

    <div class="grid grid-3 mb-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:#fff1f2;">⚠️</div>
        <div>
          <div class="stat-label">Overdue Books</div>
          <div class="stat-value" style="color:var(--danger);"><?= count($rows) ?></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:#fefce8;">💰</div>
        <div>
          <div class="stat-label">Total Pending Fines</div>
          <div class="stat-value" style="color:var(--warning);">₹<?= $total_fine ?></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:#eff6ff;">📅</div>
        <div>
          <div class="stat-label">Avg Days Late</div>
          <div class="stat-value"><?= count($rows) > 0 ? round(array_sum(array_column($rows,'days_late')) / count($rows)) : 0 ?></div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <span class="card-title">Overdue Transactions (₹2/day fine)</span>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Student</th><th>Book</th><th>Due Date</th><th>Days Late</th><th>Fine (₹)</th><th>Action</th></tr>
          </thead>
          <tbody>
            <?php foreach($rows as $i => $r): ?>
            <tr>
              <td class="text-muted"><?= $i+1 ?></td>
              <td>
                <div style="font-weight:600;font-size:0.88rem;"><?= htmlspecialchars($r['student_name']) ?></div>
                <div class="text-sm text-muted"><?= htmlspecialchars($r['roll_no']) ?></div>
                <?php if($r['phone']): ?>
                <div class="text-sm text-muted"><?= htmlspecialchars($r['phone']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div style="font-weight:500;font-size:0.88rem;"><?= htmlspecialchars($r['book_title']) ?></div>
                <div class="text-sm text-muted"><?= htmlspecialchars($r['author']) ?></div>
              </td>
              <td style="color:var(--danger);font-size:0.85rem;"><?= date('d M Y', strtotime($r['due_date'])) ?></td>
              <td>
                <span class="badge badge-danger"><?= $r['days_late'] ?> day<?= $r['days_late']!=1?'s':'' ?></span>
              </td>
              <td style="color:var(--danger);font-weight:700;">₹<?= $r['fine'] ?></td>
              <td>
                <a href="return_book.php?return_id=<?= $r['id'] ?>" class="btn btn-primary btn-sm" onclick="return confirm('Mark as returned?')">
                  <i class="bi bi-arrow-left-circle"></i> Return
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>