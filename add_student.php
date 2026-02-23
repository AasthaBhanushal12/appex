<?php
include("../config/auth.php");
include("../config/db.php");
$pageTitle = "Add Student";

$success = $error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
  $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
  $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
  $phone   = mysqli_real_escape_string($conn, trim($_POST['phone']));
  $roll    = mysqli_real_escape_string($conn, trim($_POST['roll_no']));
  $dept    = mysqli_real_escape_string($conn, trim($_POST['department']));
  $rawpw   = $_POST['password'];

  if(empty($name) || empty($email) || empty($rawpw)) {
    $error = "Name, Email, and Password are required.";
  } else {
    $chk = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM users WHERE email='$email'"));
    if($chk) {
      $error = "A user with this email already exists.";
    } else {
      $hashed = password_hash($rawpw, PASSWORD_DEFAULT);
      mysqli_query($conn,"INSERT INTO users (name,email,password,phone,roll_no,department,role)
        VALUES ('$name','$email','$hashed','$phone','$roll','$dept','student')");
      $success = "Student <strong>".htmlspecialchars($name)."</strong> registered successfully!";
    }
  }
}

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main">
  <div class="topbar">
    <div class="page-title">Add Student</div>
    <div class="topbar-right">
      <a href="manage_students.php" class="btn btn-outline btn-sm"><i class="bi bi-arrow-left"></i> All Students</a>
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
          <span class="card-title">Student Details</span>
        </div>
        <div class="card-body">
          <form method="POST">
            <div class="grid grid-2">
              <div class="form-group" style="grid-column:1/-1;">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" placeholder="Student's full name" required value="<?= htmlspecialchars($_POST['name']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" placeholder="student@college.edu" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" placeholder="+91 9876543210" value="<?= htmlspecialchars($_POST['phone']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Roll / Student ID</label>
                <input type="text" name="roll_no" class="form-control" placeholder="e.g. CS2024001" value="<?= htmlspecialchars($_POST['roll_no']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Department</label>
                <select name="department" class="form-control">
                  <option value="">Select Department</option>
                  <?php foreach(['Computer Science','Electrical','Mechanical','Civil','Electronics','Mathematics','Physics','Chemistry','Biology','Commerce','Arts'] as $dept): ?>
                  <option value="<?= $dept ?>" <?= ($_POST['department']??'')===$dept?'selected':'' ?>><?= $dept ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group" style="grid-column:1/-1;">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" placeholder="Set a login password" required>
              </div>
            </div>
            <button type="submit" name="add_student" class="btn btn-gold"><i class="bi bi-person-plus"></i> Register Student</button>
          </form>
        </div>
      </div>

      <div class="card" style="border:2px dashed var(--border);background:#faf9f6;">
        <div class="card-header" style="background:transparent;border-bottom:1px dashed var(--border);">
          <span class="card-title" style="color:var(--text-muted);">Student Overview</span>
        </div>
        <div class="card-body">
          <?php
          $total_students = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM users WHERE role='student'"));
          $depts_q = mysqli_query($conn,"SELECT department, COUNT(*) as cnt FROM users WHERE role='student' AND department != '' GROUP BY department ORDER BY cnt DESC LIMIT 5");
          ?>
          <div style="text-center;margin-bottom:20px;">
            <div style="font-family:'Playfair Display',serif;font-size:2.5rem;color:var(--navy);text-align:center;"><?= $total_students ?></div>
            <div class="text-muted text-sm" style="text-align:center;">Total students registered</div>
          </div>
          <div style="margin-top:20px;">
            <div style="font-weight:600;font-size:0.85rem;margin-bottom:12px;">Top Departments</div>
            <?php while($d = mysqli_fetch_assoc($depts_q)): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f0ece4;">
              <span class="text-sm"><?= htmlspecialchars($d['department']) ?></span>
              <span class="badge badge-gold"><?= $d['cnt'] ?></span>
            </div>
            <?php endwhile; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>