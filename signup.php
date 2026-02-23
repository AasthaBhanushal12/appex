<?php
session_start();

$conn = @mysqli_connect("localhost", "root", "", "smart_library");
if (!$conn) { header("Location: login.php"); exit(); }

if (isset($_SESSION['user_id'])) { header("Location: admin/dashboard.php"); exit(); }

$error = $success = '';

if (isset($_POST['signup'])) {
    $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $role     = $_POST['role'];
    $phone    = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $roll     = mysqli_real_escape_string($conn, trim($_POST['roll_no']));
    $dept     = mysqli_real_escape_string($conn, trim($_POST['department']));
    $secret   = $_POST['admin_secret'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Name, email, and password are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif ($role === 'admin' && $secret !== 'library@admin') {
        $error = "Invalid admin secret key.";
    } else {
        $chk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE email='$email'"));
        if ($chk) {
            $error = "An account with this email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (name,email,password,role,phone,roll_no,department)
                VALUES ('$name','$email','$hash','$role','$phone','$roll','$dept')");
            $success = "Account created successfully! You can now <a href='login.php'>Sign In</a>.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Library — Create Account</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--navy:#0d1b2a;--navy3:#1e3050;--gold:#c9a84c;--gl:#e8c97a;--gd:rgba(201,168,76,.15);--cream:#f7f4ef;--text:#1a2535;--muted:#6b7a8d;--border:#e8e4dc;--success:#16a34a;--danger:#dc2626}
body{min-height:100vh;background:var(--cream);display:flex;font-family:'DM Sans',sans-serif}
.lp{width:45%;background:linear-gradient(135deg,#0d1b2a,#1a2f4a,#0f2137);display:flex;flex-direction:column;justify-content:center;align-items:center;padding:60px;position:relative;overflow:hidden}
.lp::before{content:'';position:absolute;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.13),transparent 70%);top:-100px;left:-100px;animation:pulse 6s ease-in-out infinite}
.lp::after{content:'';position:absolute;width:350px;height:350px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.08),transparent 70%);bottom:-60px;right:-60px;animation:pulse 6s ease-in-out infinite 3s}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.15)}}
.gbg{position:absolute;inset:0;background-image:repeating-linear-gradient(90deg,transparent,transparent 60px,rgba(201,168,76,.03) 60px,rgba(201,168,76,.03) 61px),repeating-linear-gradient(0deg,transparent,transparent 60px,rgba(201,168,76,.03) 60px,rgba(201,168,76,.03) 61px)}
.lc{position:relative;z-index:2;text-align:center}
.logo{width:80px;height:80px;background:linear-gradient(135deg,var(--gold),var(--gl));border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:38px;margin:0 auto 26px;box-shadow:0 20px 60px rgba(201,168,76,.35)}
.lc h1{font-family:'Playfair Display',serif;font-size:2.4rem;color:#fff;line-height:1.2;margin-bottom:13px}
.lc h1 span{color:var(--gold)}
.lc p{color:rgba(255,255,255,.5);font-size:.9rem;line-height:1.7;max-width:320px;margin:0 auto 28px}
.features{display:flex;flex-direction:column;gap:12px;width:100%;max-width:300px}
.feat{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:11px;padding:12px 16px}
.feat-ic{width:36px;height:36px;background:var(--gd);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.feat-text{color:rgba(255,255,255,.75);font-size:.83rem;line-height:1.4}
.feat-text strong{color:#fff;display:block;font-size:.86rem;margin-bottom:2px}
.rp{width:55%;display:flex;align-items:center;justify-content:center;background:var(--cream);padding:40px 50px;overflow-y:auto}
.box{width:100%;max-width:480px}
.box h2{font-family:'Playfair Display',serif;font-size:1.9rem;color:var(--navy);margin-bottom:5px}
.sub{color:var(--muted);font-size:.88rem;margin-bottom:24px}
.alert-s{background:#dcfce7;border:1px solid #bbf7d0;color:var(--success);padding:13px 16px;border-radius:11px;font-size:.86rem;margin-bottom:18px;display:flex;align-items:center;gap:8px}
.alert-e{background:#fff0f0;border:1px solid #fca5a5;color:#b91c1c;padding:13px 16px;border-radius:11px;font-size:.86rem;margin-bottom:18px;display:flex;align-items:center;gap:8px}
.alert-s a,.alert-e a{font-weight:700;color:inherit}
.role-tabs{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:22px}
.role-tab{padding:14px;border:2px solid var(--border);border-radius:12px;cursor:pointer;text-align:center;transition:.2s;background:#fff}
.role-tab input[type=radio]{display:none}
.role-tab .rt-icon{font-size:24px;margin-bottom:6px;display:block}
.role-tab .rt-label{font-size:.85rem;font-weight:600;color:var(--muted)}
.role-tab .rt-sub{font-size:.73rem;color:#bbb;margin-top:2px}
.role-tab:has(input:checked){border-color:var(--gold);background:var(--gd)}
.role-tab:has(input:checked) .rt-label{color:var(--navy)}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fg{margin-bottom:16px}
.fg label{display:block;font-size:.76rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--navy);margin-bottom:7px}
.iw{position:relative}
.iw .ico{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#bbb;font-size:16px;pointer-events:none}
.iw input,.iw select{width:100%;padding:12px 12px 12px 40px;border:2px solid var(--border);border-radius:11px;font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--text);background:#fff;outline:none;transition:.2s}
.iw input:focus,.iw select:focus{border-color:var(--gold);box-shadow:0 0 0 4px rgba(201,168,76,.12)}
.eye{position:absolute;right:13px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#bbb;font-size:16px}
.admin-secret-box{background:#fff8e7;border:1px solid #fde68a;border-radius:11px;padding:13px 16px;margin-bottom:16px;font-size:.82rem;color:#92400e}
.admin-secret-box strong{display:block;margin-bottom:4px}
.btn-sub{width:100%;padding:14px;background:var(--navy);color:#fff;border:none;border-radius:11px;font-size:.95rem;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;margin-top:4px;transition:.25s}
.btn-sub:hover{background:linear-gradient(135deg,var(--gold),var(--gl));color:var(--navy)}
.sw{text-align:center;margin-top:18px;font-size:.86rem;color:var(--muted)}
.sw a{color:var(--gold);font-weight:600;text-decoration:none}
.sw a:hover{text-decoration:underline}
.fn{text-align:center;color:#bbb;font-size:.73rem;margin-top:14px}
.full{grid-column:1/-1}
#admin-fields{display:none}
@media(max-width:768px){body{flex-direction:column}.lp{width:100%;padding:40px 30px;min-height:40vh}.rp{width:100%;padding:30px 24px}.grid2{grid-template-columns:1fr}}
</style>
</head>
<body>

<div class="lp">
  <div class="gbg"></div>
  <div class="lc">
    <div class="logo">📚</div>
    <h1>Join <span>Smart</span><br>Library</h1>
    <p>Create your account and get access to the complete library management system.</p>
    <div class="features">
      <div class="feat">
        <div class="feat-ic">📖</div>
        <div class="feat-text"><strong>Browse Books</strong>Search and discover thousands of titles</div>
      </div>
      <div class="feat">
        <div class="feat-ic">🔄</div>
        <div class="feat-text"><strong>Issue &amp; Return</strong>Track your borrowed books easily</div>
      </div>
      <div class="feat">
        <div class="feat-ic">📊</div>
        <div class="feat-text"><strong>Full Dashboard</strong>Analytics and reports at a glance</div>
      </div>
    </div>
  </div>
</div>

<div class="rp">
  <div class="box">
    <h2>Create Account</h2>
    <p class="sub">Fill in your details to get started</p>

    <?php if ($success): ?>
    <div class="alert-s"><i class="bi bi-check-circle"></i> <?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert-e"><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

      <!-- Role Selection -->
      <div style="margin-bottom:18px;">
        <div style="font-size:.76rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--navy);margin-bottom:10px;">I am a</div>
        <div class="role-tabs">
          <label class="role-tab">
            <input type="radio" name="role" value="student" checked onchange="toggleAdminFields(this.value)">
            <span class="rt-icon">🎓</span>
            <div class="rt-label">Student</div>
            <div class="rt-sub">Borrow &amp; track books</div>
          </label>
          <label class="role-tab">
            <input type="radio" name="role" value="admin" onchange="toggleAdminFields(this.value)">
            <span class="rt-icon">👨‍💼</span>
            <div class="rt-label">Admin</div>
            <div class="rt-sub">Manage the library</div>
          </label>
        </div>
      </div>

      <div class="grid2">
        <!-- Full Name -->
        <div class="fg full">
          <label>Full Name *</label>
          <div class="iw">
            <i class="bi bi-person ico"></i>
            <input type="text" name="name" placeholder="Your full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>
        </div>

        <!-- Email -->
        <div class="fg full">
          <label>Email Address *</label>
          <div class="iw">
            <i class="bi bi-envelope ico"></i>
            <input type="email" name="email" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
        </div>

        <!-- Password -->
        <div class="fg">
          <label>Password *</label>
          <div class="iw">
            <i class="bi bi-lock ico"></i>
            <input type="password" name="password" id="pw1" placeholder="Min 6 characters" required>
            <button type="button" class="eye" onclick="togglePw('pw1','eye1')"><i class="bi bi-eye" id="eye1"></i></button>
          </div>
        </div>

        <!-- Confirm Password -->
        <div class="fg">
          <label>Confirm Password *</label>
          <div class="iw">
            <i class="bi bi-lock-fill ico"></i>
            <input type="password" name="confirm_password" id="pw2" placeholder="Repeat password" required>
            <button type="button" class="eye" onclick="togglePw('pw2','eye2')"><i class="bi bi-eye" id="eye2"></i></button>
          </div>
        </div>

        <!-- Phone -->
        <div class="fg">
          <label>Phone Number</label>
          <div class="iw">
            <i class="bi bi-telephone ico"></i>
            <input type="tel" name="phone" placeholder="+91 9876543210" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
          </div>
        </div>

        <!-- Roll No -->
        <div class="fg">
          <label>Roll / Student ID</label>
          <div class="iw">
            <i class="bi bi-card-text ico"></i>
            <input type="text" name="roll_no" placeholder="e.g. CS2024001" value="<?= htmlspecialchars($_POST['roll_no'] ?? '') ?>">
          </div>
        </div>

        <!-- Department -->
        <div class="fg full">
          <label>Department</label>
          <div class="iw">
            <i class="bi bi-building ico"></i>
            <select name="department">
              <option value="">Select your department</option>
              <?php foreach(['Computer Science','Electrical','Mechanical','Civil','Electronics','Mathematics','Physics','Chemistry','Biology','Commerce','Arts','Library Science'] as $d): ?>
              <option value="<?= $d ?>" <?= ($_POST['department'] ?? '') === $d ? 'selected' : '' ?>><?= $d ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <!-- Admin Secret Key -->
      <div id="admin-fields">
        <div class="admin-secret-box">
          <strong>🔐 Admin Secret Key Required</strong>
          Enter the secret key to register as an administrator. Contact your system administrator if you don't have it.<br>
          <em style="font-size:.78rem;opacity:.7;">(Default secret: <code>library@admin</code>)</em>
        </div>
        <div class="fg">
          <label>Admin Secret Key</label>
          <div class="iw">
            <i class="bi bi-shield-lock ico"></i>
            <input type="password" name="admin_secret" id="sk" placeholder="Enter admin secret key">
            <button type="button" class="eye" onclick="togglePw('sk','eye3')"><i class="bi bi-eye" id="eye3"></i></button>
          </div>
        </div>
      </div>

      <button type="submit" name="signup" class="btn-sub">Create My Account</button>
    </form>

    <div class="sw">Already have an account? <a href="login.php">Sign In</a></div>
    <p class="fn">© <?= date('Y') ?> Smart Library System. All rights reserved.</p>
  </div>
</div>

<script>
function togglePw(id, iconId) {
  const inp = document.getElementById(id);
  const icon = document.getElementById(iconId);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  icon.className = inp.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
function toggleAdminFields(val) {
  document.getElementById('admin-fields').style.display = val === 'admin' ? 'block' : 'none';
}
</script>
</body>
</html>