<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$pdo = get_pdo();

// Basic metrics: fixed vs pending, avg resolution time (Resolved -> Closed not tracked; using Open->Resolved)
$fixed = (int)$pdo->query("SELECT COUNT(*) FROM bugs WHERE status IN ('Resolved','Closed')")->fetchColumn();
$pending = (int)$pdo->query("SELECT COUNT(*) FROM bugs WHERE status IN ('Open','In Progress')")->fetchColumn();

// Average time from created_at to updated_at when status is Resolved
$avgHours = (float)$pdo->query("SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) FROM bugs WHERE status='Resolved'")->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>
<h3>Reports & Analytics</h3>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <div class="h6">Fixed (Resolved/Closed)</div>
        <div class="display-6"><?php echo $fixed; ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <div class="h6">Pending (Open/In Progress)</div>
        <div class="display-6"><?php echo $pending; ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <div class="h6">Avg Resolution Time (hours)</div>
        <div class="display-6"><?php echo number_format($avgHours ?: 0, 1); ?></div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>


