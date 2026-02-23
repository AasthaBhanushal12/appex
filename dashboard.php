<?php
include("../config/auth.php");
include("../config/db.php");

$pageTitle = "Dashboard";

$books    = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books"));
$students = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='student'"));
$issued   = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM transactions WHERE status='issued'"));
$overdue  = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM transactions WHERE status='issued' AND due_date < CURDATE()"));

// Recent transactions
$recent_q = mysqli_query($conn,"
  SELECT t.*, b.title as book_title, u.name as student_name
  FROM transactions t
  JOIN books b ON t.book_id=b.id
  JOIN users u ON t.student_id=u.id
  ORDER BY t.issue_date DESC LIMIT 8
");

// Monthly issued chart data
$months = [];
$counts = [];
for($i=5; $i>=0; $i--) {
  $m = date('Y-m', strtotime("-$i months"));
  $label = date('M', strtotime("-$i months"));
  $cnt = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM transactions WHERE DATE_FORMAT(issue_date,'%Y-%m')='$m'"));
  $months[] = $label;
  $counts[] = $cnt;
}

// Top books
$top_books_q = mysqli_query($conn,"
  SELECT b.title, COUNT(t.id) as cnt
  FROM transactions t JOIN books b ON t.book_id=b.id
  GROUP BY t.book_id ORDER BY cnt DESC LIMIT 5
");

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main">
  <div class="topbar">
    <div class="page-title">Dashboard</div>
    <div class="topbar-right">
      <span class="topbar-date"><i class="bi bi-calendar3"></i> <?= date('l, d F Y') ?></span>
    </div>
  </div>

  <div class="page-content">
    <!-- Stat Cards -->
    <div class="grid grid-4">
      <div class="stat-card">
        <div class="stat-icon" style="background:#eff6ff;">📚</div>
        <div>
          <div class="stat-label">Total Books</div>
          <div class="stat-value"><?= $books ?></div>
          <div class="stat-change"><i class="bi bi-arrow-up-short"></i> In catalog</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:#f0fdf4;">🎓</div>
        <div>
          <div class="stat-label">Students</div>
          <div class="stat-value"><?= $students ?></div>
          <div class="stat-change"><i class="bi bi-arrow-up-short"></i> Registered</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:#fefce8;">📤</div>
        <div>
          <div class="stat-label">Issued Books</div>
          <div class="stat-value"><?= $issued ?></div>
          <div class="stat-change" style="color:#d97706;"><i class="bi bi-dot"></i> Currently out</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:#fff1f2;">⚠️</div>
        <div>
          <div class="stat-label">Overdue</div>
          <div class="stat-value" style="color:<?= $overdue>0?'#dc2626':'inherit' ?>"><?= $overdue ?></div>
          <div class="stat-change" style="color:<?= $overdue>0?'#dc2626':'#16a34a' ?>;">
            <?= $overdue > 0 ? '<i class="bi bi-exclamation-circle"></i> Needs attention' : '<i class="bi bi-check-circle"></i> All on time' ?>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-2 mt-3">
      <!-- Chart -->
      <div class="card">
        <div class="card-header">
          <span class="card-title">Book Issues — Last 6 Months</span>
        </div>
        <div class="card-body">
          <canvas id="issueChart" height="200"></canvas>
        </div>
      </div>

      <!-- Top Books -->
      <div class="card">
        <div class="card-header">
          <span class="card-title">Most Borrowed Books</span>
        </div>
        <div class="card-body" style="padding-top:12px;">
          <?php if(mysqli_num_rows($top_books_q) > 0):
            $rank = 1;
            while($tb = mysqli_fetch_assoc($top_books_q)): ?>
          <div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #f0ece4;">
            <div style="width:28px;height:28px;border-radius:8px;background:var(--gold-dim);color:var(--gold);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.82rem;flex-shrink:0;"><?= $rank++ ?></div>
            <div style="flex:1;min-width:0;">
              <div style="font-weight:500;font-size:0.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($tb['title']) ?></div>
            </div>
            <div class="badge badge-gold"><?= $tb['cnt'] ?> times</div>
          </div>
          <?php endwhile; else: ?>
          <p class="text-muted text-sm">No data yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Recent Transactions -->
    <div class="card mt-3">
      <div class="card-header">
        <span class="card-title">Recent Transactions</span>
        <a href="issue_book.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Issue Book</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Book</th>
              <th>Student</th>
              <th>Issue Date</th>
              <th>Due Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            if(mysqli_num_rows($recent_q) > 0):
              while($row = mysqli_fetch_assoc($recent_q)):
                $isOverdue = ($row['status'] === 'issued' && strtotime($row['due_date']) < time());
            ?>
            <tr>
              <td class="text-muted"><?= $i++ ?></td>
              <td><strong><?= htmlspecialchars($row['book_title']) ?></strong></td>
              <td><?= htmlspecialchars($row['student_name']) ?></td>
              <td><?= date('d M Y', strtotime($row['issue_date'])) ?></td>
              <td><?= date('d M Y', strtotime($row['due_date'])) ?></td>
              <td>
                <?php if($row['status'] === 'returned'): ?>
                  <span class="badge badge-success"><i class="bi bi-check"></i> Returned</span>
                <?php elseif($isOverdue): ?>
                  <span class="badge badge-danger"><i class="bi bi-exclamation"></i> Overdue</span>
                <?php else: ?>
                  <span class="badge badge-warning"><i class="bi bi-clock"></i> Issued</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);">No transactions found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
new Chart(document.getElementById('issueChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($months) ?>,
    datasets: [{
      label: 'Books Issued',
      data: <?= json_encode($counts) ?>,
      backgroundColor: 'rgba(201,168,76,0.2)',
      borderColor: '#c9a84c',
      borderWidth: 2,
      borderRadius: 8,
      borderSkipped: false,
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false },
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: { stepSize: 1 },
        grid: { color: '#f0ece4' }
      },
      x: {
        grid: { display: false }
      }
    }
  }
});
</script>
</body>
</html>