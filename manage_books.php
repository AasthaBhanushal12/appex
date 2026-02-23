<?php
include("../config/auth.php");
include("../config/db.php");
$pageTitle = "Manage Students";

$success = $error = '';

if(isset($_GET['delete'])) {
  $del = (int)$_GET['delete'];
  $active = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM transactions WHERE student_id=$del AND status='issued'"));
  if($active) {
    $error = "Cannot delete — this student has active book issues.";
  } else {
    mysqli_query($conn,"DELETE FROM users WHERE id=$del AND role='student'");
    $success = "Student deleted successfully.";
  }
}

$search = mysqli_real_escape_string($conn, $_GET['q'] ?? '');
$dept_f = mysqli_real_escape_string($conn, $_GET['dept'] ?? '');
$where = "WHERE role='student'";
if($search) $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR roll_no LIKE '%$search%')";
if($dept_f) $where .= " AND department='$dept_f'";

$students_q = mysqli_query($conn,"SELECT u.*, (SELECT COUNT(*) FROM transactions WHERE student_id=u.id AND status='issued') as active_books FROM users u $where ORDER BY name");
$depts_q = mysqli_query($conn,"SELECT DISTINCT department FROM users WHERE role='student' AND department!='' ORDER BY department");

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main">
  <div class="topbar">
    <div class="page-title">Manage Students</div>
    <div class="topbar-right">
      <a href="add_student.php" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Add Student</a>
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
        <span class="card-title">Students (<?= mysqli_num_rows($students_q) ?>)</span>
        <form method="GET" style="display:flex;gap:10px;align-items:center;">
          <input type="text" name="q" class="form-control" placeholder="Search name, email, roll…" style="width:220px;" value="<?= htmlspecialchars($search) ?>">
          <select name="dept" class="form-control" style="width:160px;">
            <option value="">All Departments</option>
            <?php while($d = mysqli_fetch_assoc($depts_q)): ?>
            <option value="<?= htmlspecialchars($d['department']) ?>" <?= $dept_f===$d['department']?'selected':'' ?>><?= htmlspecialchars($d['department']) ?></option>
            <?php endwhile; ?>
          </select>
          <button type="submit" class="btn btn-outline btn-sm"><i class="bi bi-search"></i></button>
          <?php if($search||$dept_f): ?><a href="manage_students.php" class="btn btn-outline btn-sm"><i class="bi bi-x"></i></a><?php endif; ?>
        </form>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Name</th><th>Roll No.</th><th>Department</th><th>Email</th><th>Active Books</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            mysqli_data_seek($students_q, 0);
            if(mysqli_num_rows($students_q) > 0):
              while($s = mysqli_fetch_assoc($students_q)): ?>
            <tr>
              <td class="text-muted"><?= $i++ ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:10px;">
                  <div style="width:32px;height:32px;border-radius:50%;background:var(--gold-dim);color:var(--gold);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.82rem;flex-shrink:0;"><?= strtoupper(substr($s['name'],0,1)) ?></div>
                  <strong style="font-size:0.88rem;"><?= htmlspecialchars($s['name']) ?></strong>
                </div>
              </td>
              <td class="text-sm text-muted"><?= htmlspecialchars($s['roll_no'] ?: '—') ?></td>
              <td><?= $s['department'] ? '<span class="badge badge-info">'.htmlspecialchars($s['department']).'</span>' : '—' ?></td>
              <td class="text-sm text-muted"><?= htmlspecialchars($s['email']) ?></td>
              <td>
                <?php if($s['active_books'] > 0): ?>
                <span class="badge badge-warning"><?= $s['active_books'] ?> book<?= $s['active_books']!=1?'s':'' ?></span>
                <?php else: ?>
                <span class="text-muted text-sm">None</span>
                <?php endif; ?>
              </td>
              <td>
                <div style="display:flex;gap:6px;">
                  <a href="manage_students.php?delete=<?= $s['id'] ?>" class="btn btn-danger-soft btn-sm" onclick="return confirm('Delete this student?')"><i class="bi bi-trash"></i></a>
                </div>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="7" style="text-align:center;padding:50px;color:var(--text-muted);">
              <div style="font-size:2rem;margin-bottom:10px;">🎓</div>
              No students found.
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