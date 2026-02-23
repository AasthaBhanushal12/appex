<?php
include("../config/auth.php");
include("../config/db.php");
$pageTitle = "Return Book";

$success = $error = '';

if(isset($_GET['return_id'])) {
  $tid = (int)$_GET['return_id'];
  $trans = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM transactions WHERE id=$tid AND status='issued'"));
  if($trans) {
    $days_late = max(0, floor((time() - strtotime($trans['due_date'])) / 86400));
    $fine = $days_late * 2; // ₹2 per day fine
    mysqli_query($conn,"UPDATE transactions SET status='returned', return_date=CURDATE(), fine=$fine WHERE id=$tid");
    mysqli_query($conn,"UPDATE books SET available=available+1 WHERE id={$trans['book_id']}");
    $success = "Book returned successfully!" . ($fine > 0 ? " Late fine: <strong>₹$fine</strong> ($days_late days overdue)." : "");
  } else {
    $error = "Transaction not found or already returned.";
  }
}

// Search issued books
$search = mysqli_real_escape_string($conn, $_GET['q'] ?? '');
$where = "WHERE t.status='issued'";
if($search) $where .= " AND (u.name LIKE '%$search%' OR b.title LIKE '%$search%' OR u.roll_no LIKE '%$search%')";

$issued_q = mysqli_query($conn,"
  SELECT t.*, b.title as book_title, b.author, u.name as student_name, u.roll_no, u.department
  FROM transactions t
  JOIN books b ON t.book_id=b.id
  JOIN users u ON t.student_id=u.id
  $where ORDER BY t.due_date ASC
");

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main">
  <div class="topbar">
    <div class="page-title">Return Book</div>
    <div class="topbar-right">
      <a href="issue_book.php" class="btn btn-outline btn-sm"><i class="bi bi-arrow-right-circle"></i> Issue Book</a>
    </div>
  </div>

  <div class="page-content">
    <?php if($success): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= $success ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $error ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">
        <span class="card-title">Currently Issued Books (<?= mysqli_num_rows($issued_q) ?>)</span>
        <form method="GET" style="display:flex;gap:10px;">
          <input type="text" name="q" class="form-control" placeholder="Search student or book..." style="width:250px;" value="<?= htmlspecialchars($search) ?>">
          <button type="submit" class="btn btn-outline btn-sm"><i class="bi bi-search"></i></button>
          <?php if($search): ?><a href="return_book.php" class="btn btn-outline btn-sm"><i class="bi bi-x"></i></a><?php endif; ?>
        </form>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Student</th>
              <th>Book</th>
              <th>Issue Date</th>
              <th>Due Date</th>
              <th>Days Left / Late</th>
              <th>Potential Fine</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            if(mysqli_num_rows($issued_q) > 0):
              mysqli_data_seek($issued_q, 0);
              while($r = mysqli_fetch_assoc($issued_q)):
                $days_diff = floor((strtotime($r['due_date']) - time()) / 86400);
                $is_overdue = $days_diff < 0;
                $fine = $is_overdue ? abs($days_diff) * 2 : 0;
            ?>
            <tr>
              <td class="text-muted"><?= $i++ ?></td>
              <td>
                <div style="font-weight:600;font-size:0.88rem;"><?= htmlspecialchars($r['student_name']) ?></div>
                <div class="text-sm text-muted"><?= htmlspecialchars($r['roll_no']) ?> · <?= htmlspecialchars($r['department']) ?></div>
              </td>
              <td>
                <div style="font-weight:500;font-size:0.88rem;"><?= htmlspecialchars($r['book_title']) ?></div>
                <div class="text-sm text-muted"><?= htmlspecialchars($r['author']) ?></div>
              </td>
              <td class="text-sm"><?= date('d M Y', strtotime($r['issue_date'])) ?></td>
              <td class="text-sm <?= $is_overdue?'':'';?>" style="color:<?= $is_overdue?'var(--danger)':'inherit' ?>;"><?= date('d M Y', strtotime($r['due_date'])) ?></td>
              <td>
                <?php if($is_overdue): ?>
                <span class="badge badge-danger"><i class="bi bi-exclamation"></i> <?= abs($days_diff) ?> days late</span>
                <?php elseif($days_diff <= 3): ?>
                <span class="badge badge-warning"><i class="bi bi-clock"></i> Due in <?= $days_diff ?> day<?= $days_diff!=1?'s':'' ?></span>
                <?php else: ?>
                <span class="badge badge-success"><?= $days_diff ?> days left</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if($fine > 0): ?>
                <span style="color:var(--danger);font-weight:600;">₹<?= $fine ?></span>
                <?php else: echo '<span class="text-muted">—</span>'; endif; ?>
              </td>
              <td>
                <a href="return_book.php?return_id=<?= $r['id'] ?><?= $search?"&q=$search":'' ?>" class="btn btn-primary btn-sm" onclick="return confirm('Confirm return of this book?')">
                  <i class="bi bi-arrow-left-circle"></i> Return
                </a>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="8" style="text-align:center;padding:50px;color:var(--text-muted);">
              <div style="font-size:2rem;margin-bottom:10px;">✅</div>
              <?= $search ? "No results for \"$search\"." : 'No books currently issued.' ?>
            </td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>