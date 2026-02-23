<?php
session_start();

// ── AUTO SETUP DATABASE & TABLES ─────────────────────────────────
$conn = @mysqli_connect("localhost", "root", "", "");
if ($conn) {
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS smart_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    mysqli_select_db($conn, "smart_library");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin','student') DEFAULT 'student',
        phone VARCHAR(20), roll_no VARCHAR(30), department VARCHAR(80),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS books (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL, author VARCHAR(150) NOT NULL,
        isbn VARCHAR(20), genre VARCHAR(60), publisher VARCHAR(100),
        year INT, quantity INT DEFAULT 1, available INT DEFAULT 1,
        description TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL, book_id INT NOT NULL,
        issue_date DATE NOT NULL, due_date DATE NOT NULL,
        return_date DATE, status ENUM('issued','returned') DEFAULT 'issued',
        fine DECIMAL(8,2) DEFAULT 0,
        FOREIGN KEY (student_id) REFERENCES users(id),
        FOREIGN KEY (book_id) REFERENCES books(id)
    )");

    // Create default admin if not exists
    $chk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE email='admin@library.com'"));
    if (!$chk) {
        $h = password_hash('admin123', PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO users (name,email,password,role) VALUES ('Library Admin','admin@library.com','$h','admin')");
    }

    // Seed sample books
    $bchk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM books"));
    if ($bchk['c'] == 0) {
        mysqli_query($conn, "INSERT INTO books (title,author,genre,quantity,available) VALUES
            ('The Great Gatsby','F. Scott Fitzgerald','Fiction',3,3),
            ('1984','George Orwell','Science Fiction',4,4),
            ('Sapiens','Yuval Noah Harari','History',3,3),
            ('Clean Code','Robert C. Martin','Technology',2,2),
            ('The Alchemist','Paulo Coelho','Fiction',2,2),
            ('A Brief History of Time','Stephen Hawking','Science',2,2)");
    }
}

if (isset($_SESSION['user_id'])) { header("Location: admin/dashboard.php"); exit(); }

$error = '';
if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $row      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE email='$email'"));
    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role']    = $row['role'];
        $_SESSION['name']    = $row['name'];
        header("Location: admin/dashboard.php"); exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Library — Sign In</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--navy:#0d1b2a;--navy3:#1e3050;--gold:#c9a84c;--gl:#e8c97a;--gd:rgba(201,168,76,.15);--cream:#f7f4ef;--text:#1a2535;--muted:#6b7a8d;--border:#e8e4dc;--danger:#dc2626}
body{min-height:100vh;background:var(--cream);display:flex;font-family:'DM Sans',sans-serif}
.lp{width:55%;background:linear-gradient(135deg,#0d1b2a,#1a2f4a,#0f2137);display:flex;flex-direction:column;justify-content:center;align-items:center;padding:60px;position:relative;overflow:hidden}
.lp::before{content:'';position:absolute;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.13),transparent 70%);top:-100px;left:-100px;animation:pulse 6s ease-in-out infinite}
.lp::after{content:'';position:absolute;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.08),transparent 70%);bottom:-80px;right:-80px;animation:pulse 6s ease-in-out infinite 3s}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.15)}}
.gbg{position:absolute;inset:0;background-image:repeating-linear-gradient(90deg,transparent,transparent 60px,rgba(201,168,76,.03) 60px,rgba(201,168,76,.03) 61px),repeating-linear-gradient(0deg,transparent,transparent 60px,rgba(201,168,76,.03) 60px,rgba(201,168,76,.03) 61px)}
.lc{position:relative;z-index:2;text-align:center}
.logo{width:80px;height:80px;background:linear-gradient(135deg,var(--gold),var(--gl));border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:38px;margin:0 auto 26px;box-shadow:0 20px 60px rgba(201,168,76,.35)}
.lc h1{font-family:'Playfair Display',serif;font-size:2.6rem;color:#fff;line-height:1.2;margin-bottom:13px}
.lc h1 span{color:var(--gold)}
.lc p{color:rgba(255,255,255,.5);font-size:.92rem;line-height:1.7;max-width:360px;margin:0 auto 32px}
.pills{display:flex;flex-wrap:wrap;gap:9px;justify-content:center}
.pill{background:rgba(201,168,76,.12);border:1px solid rgba(201,168,76,.25);color:var(--gl);padding:6px 15px;border-radius:50px;font-size:.78rem;font-weight:500}
.rp{width:45%;display:flex;align-items:center;justify-content:center;background:var(--cream);padding:60px 48px}
.box{width:100%;max-width:400px}
.box h2{font-family:'Playfair Display',serif;font-size:2rem;color:var(--navy);margin-bottom:5px}
.sub{color:var(--muted);font-size:.88rem;margin-bottom:24px}
.demo-box{background:linear-gradient(135deg,rgba(201,168,76,.1),rgba(201,168,76,.04));border:1px solid rgba(201,168,76,.3);border-radius:12px;padding:14px 16px;margin-bottom:20px}
.demo-title{font-size:.73rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--gold);margin-bottom:9px}
.demo-row{display:flex;justify-content:space-between;align-items:center;font-size:.82rem;margin-bottom:5px}
.demo-row span{color:var(--muted)}
.demo-row button{background:var(--gd);border:1px solid rgba(201,168,76,.3);color:var(--navy);font-size:.78rem;font-weight:600;padding:3px 10px;border-radius:6px;cursor:pointer;font-family:'DM Sans',sans-serif;transition:.2s}
.demo-row button:hover{background:var(--gold);color:#fff}
.alert-e{background:#fff0f0;border:1px solid #fca5a5;color:#b91c1c;padding:12px 16px;border-radius:11px;font-size:.85rem;margin-bottom:16px;display:flex;align-items:center;gap:8px}
.fg{margin-bottom:17px}
.fg label{display:block;font-size:.76rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--navy);margin-bottom:7px}
.iw{position:relative}
.iw .ico{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#bbb;font-size:16px;pointer-events:none}
.iw input{width:100%;padding:13px 42px;border:2px solid var(--border);border-radius:11px;font-family:'DM Sans',sans-serif;font-size:.92rem;color:var(--text);background:#fff;outline:none;transition:.2s}
.iw input:focus{border-color:var(--gold);box-shadow:0 0 0 4px rgba(201,168,76,.12)}
.eye{position:absolute;right:13px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#bbb;font-size:16px}
.btn-sub{width:100%;padding:14px;background:var(--navy);color:#fff;border:none;border-radius:11px;font-size:.95rem;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;margin-top:6px;transition:.25s}
.btn-sub:hover{background:linear-gradient(135deg,var(--gold),var(--gl));color:var(--navy)}
.sw{text-align:center;margin-top:20px;font-size:.86rem;color:var(--muted)}
.sw a{color:var(--gold);font-weight:600;text-decoration:none}
.sw a:hover{text-decoration:underline}
.fn{text-align:center;color:#bbb;font-size:.73rem;margin-top:16px}
@media(max-width:768px){body{flex-direction:column}.lp{width:100%;padding:40px 30px;min-height:40vh}.rp{width:100%;padding:40px 28px}}
</style>
</head>
<body>
<div class="lp">
  <div class="gbg"></div>
  <div class="lc">
    <div class="logo">📚</div>
    <h1>Smart <span>Library</span><br>Management</h1>
    <p>A complete solution for managing books, students, and circulation — all in one elegant dashboard.</p>
    <div class="pills">
      <span class="pill">📖 Book Catalog</span>
      <span class="pill">🎓 Student Tracking</span>
      <span class="pill">🔄 Issue &amp; Return</span>
      <span class="pill">📊 Analytics</span>
      <span class="pill">⚠️ Overdue Alerts</span>
    </div>
  </div>
</div>

<div class="rp">
  <div class="box">
    <h2>Welcome back</h2>
    <p class="sub">Sign in to your library admin account</p>

    <div class="demo-box">
      <div class="demo-title">🔑 Quick Login — Click to Fill</div>
      <div class="demo-row">
        <span>Email:</span>
        <button onclick="fill('admin@library.com','admin123')">admin@library.com</button>
      </div>
      <div class="demo-row">
        <span>Password:</span>
        <button onclick="fill('admin@library.com','admin123')">admin123 — Click to Auto Fill</button>
      </div>
    </div>

    <?php if ($error): ?>
    <div class="alert-e"><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <div class="fg">
        <label>Email Address</label>
        <div class="iw">
          <i class="bi bi-envelope ico"></i>
          <input type="email" name="email" id="email-inp" placeholder="Enter your email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
      </div>
      <div class="fg">
        <label>Password</label>
        <div class="iw">
          <i class="bi bi-lock ico"></i>
          <input type="password" name="password" id="pw" placeholder="Enter your password" required>
          <button type="button" class="eye" onclick="togglePw()"><i class="bi bi-eye" id="eye-i"></i></button>
        </div>
      </div>
      <button type="submit" name="login" class="btn-sub">Sign In to Dashboard</button>
    </form>

    <div class="sw">Don't have an account? <a href="signup.php">Create Account</a></div>
    <p class="fn">© <?= date('Y') ?> Smart Library System. All rights reserved.</p>
  </div>
</div>

<script>
function togglePw() {
  const pw = document.getElementById('pw');
  const icon = document.getElementById('eye-i');
  pw.type = pw.type === 'password' ? 'text' : 'password';
  icon.className = pw.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
function fill(email, password) {
  document.getElementById('email-inp').value = email;
  document.getElementById('pw').value = password;
}
</script>
</body>
</html>