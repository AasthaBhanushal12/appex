<?php
include("../config/auth.php");
include("../config/db.php");
$pageTitle = "Issue Book";

$success = $error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['issue'])) {
  $student_id = (int)$_POST['student_id'];
  $book_id    = (int)$_POST['book_id'];
  $due_date   = mysqli_real_escape_string($conn, $_POST['due_date']);

  // Check availability
  $book = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM books WHERE id=$book_id"));
  if(!$book) {
    $error = "Book not found.";
  } elseif($book['available'] < 1) {
    $error = "No copies of this book are currently available.";
  } else {
    // Check if student already has this book
    $already = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM transactions WHERE student_id=$student_id AND book_id=$book_id AND status='issued'"));
    if($already) {
      $error = "This student already has this book issued.";
    } else {
      mysqli_query($conn,"INSERT INTO transactions (student_id,book_id,issue_date,due_date,status) VALUES ($student_id,$book_id,CURDATE(),'$due_date','issued')");
      mysqli_query($conn,"UPDATE books SET available=available-1 WHERE id=$book_id");
      $success = "Book issued successfully! Due date: <strong>".date('d M Y', strtotime($due_date))."</strong>";
    }
  }
}

$students_q = mysqli_query($conn,"SELECT id,name,roll_no,department FROM users WHERE role='student' ORDER BY name");
$books_q    = mysqli_query($conn,"SELECT id,title,author,available FROM books WHERE available>0 ORDER BY title");

// Recent issues
$recent_q = mysqli_query($conn,"
  SELECT t.*, b.title, u.name as sname, u.roll_no
  FROM transactions t
  JOIN books b ON t.book_id=b.id
  JOIN users u ON t.student_id=u.id
  WHERE t.status='issued'
  ORDER BY t.issue_date DESC LIMIT 10
");

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main">
  <div class="topbar">
    <div class="page-title">Issue Book</div>
    <div class="topbar-right">
      <a href="return_book.php" class="btn btn-outline btn-sm"><i class="bi bi-arrow-left-circle"></i> Return Book</a>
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
        <div class="card-header"><span class="card-title">Issue a Book</span></div>
        <div class="card-body">
          <form method="POST">
            <div class="form-group">
              <label class="form-label">Select Student *</label>
              <select name="student_id" class="form-control" required>
                <option value="">— Choose Student —</option>
                <?php while($s = mysqli_fetch_assoc($students_q)): ?>
                <option value="<?= $s['id'] ?>" <?= (isset($_POST['student_id']) && $_POST['student_id']==$s['id'])?'selected':'' ?>>
                  <?= htmlspecialchars($s['name']) ?><?= $s['roll_no'] ? ' ('.$s['roll_no'].')' : '' ?>
                </option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Select Book *</label>
              <select name="book_id" class="form-control" required>
                <option value="">— Choose Available Book —</option>
                <?php
                mysqli_data_seek($books_q, 0);
                while($b = mysqli_fetch_assoc($books_q)): ?>
                <option value="<?= $b['id'] ?>" <?= (isset($_POST['book_id']) && $_POST['book_id']==$b['id'])?'selected':'' ?>>
                  <?= htmlspecialchars($b['title']) ?> — <?= htmlspecialchars($b['author']) ?> (<?= $b['available'] ?> available)
                </option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Due Date *</label>
              <input type="date" name="due_date" class="form-control"
                min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                value="<?= htmlspecialchars($_POST['due_date'] ?? date('Y-m-d', strtotime('+14 days'))) ?>"
                required>
              <div class="text-sm text-muted mt-1">Default is 14 days from today.</div>
            </div>
            <button type="submit" name="issue" class="btn btn-gold"><i class="bi bi-arrow-right-circle"></i> Issue Book</button>
          </form>
        </div>
      </div>

      <!-- Currently Issued -->
      <div class="card">
        <div class="card-header"><span class="card-title">Currently Issued (<?= mysqli_num_rows($recent_q) ?>)</span></div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Student</th><th>Book</th><th>Due</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php
              if(mysqli_num_rows($recent_q) > 0):
                mysqli_data_seek($recent_q, 0);
                while($r = mysqli_fetch_assoc($recent_q)):
                  $overdue = strtotime($r['due_date']) < time();
              ?>
              <tr>
                <td>
                  <div style="font-weight:500;font-size:0.85rem;"><?= htmlspecialchars($r['sname']) ?></div>
                  <div class="text-sm text-muted"><?= htmlspecialchars($r['roll_no']) ?></div>
                </td>
                <td style="font-size:0.85rem;"><?= htmlspecialchars(strlen($r['title'])>25?substr($r['title'],0,25).'…':$r['title']) ?></td>
                <td style="font-size:0.82rem;color:<?= $overdue?'var(--danger)':'inherit' ?>;"><?= date('d M', strtotime($r['due_date'])) ?></td>
                <td><?= $overdue ? '<span class="badge badge-danger">Overdue</span>' : '<span class="badge badge-warning">Issued</span>' ?></td>
              </tr>
              <?php endwhile; else: ?>
              <tr><td colspan="4" style="text-align:center;padding:30px;color:var(--text-muted);">No active issues</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>