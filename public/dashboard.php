<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$pdo = get_pdo();

// Fetch summary counts
$counts = [
  'total' => 0,
  'open' => 0,
  'in_progress' => 0,
  'resolved' => 0,
  'closed' => 0,
];
$stmt = $pdo->query("SELECT status, COUNT(*) as c FROM bugs GROUP BY status");
foreach ($stmt as $row) {
  $counts['total'] += (int)$row['c'];
  $statusKey = strtolower(str_replace(' ', '_', $row['status']));
  if (isset($counts[$statusKey])) {
    $counts[$statusKey] = (int)$row['c'];
  }
}

// Severity distribution
$severity = [
  'Low' => 0,
  'Medium' => 0,
  'High' => 0,
  'Critical' => 0,
];
$stmt = $pdo->query("SELECT severity, COUNT(*) as c FROM bugs GROUP BY severity");
foreach ($stmt as $row) {
  if (isset($severity[$row['severity']])) {
    $severity[$row['severity']] = (int)$row['c'];
  }
}

include __DIR__ . '/../includes/header.php';
?>
<h3>Dashboard</h3>
<div class="row g-3 mb-4">
  <?php
  $cards = [
    ['title' => 'Total Bugs', 'value' => $counts['total'], 'class' => 'bg-secondary'],
    ['title' => 'Open', 'value' => $counts['open'], 'class' => 'bg-danger'],
    ['title' => 'In Progress', 'value' => $counts['in_progress'], 'class' => 'bg-warning text-dark'],
    ['title' => 'Resolved', 'value' => $counts['resolved'], 'class' => 'bg-info'],
    ['title' => 'Closed', 'value' => $counts['closed'], 'class' => 'bg-success'],
  ];
  foreach ($cards as $c): ?>
  <div class="col-md-2">
    <div class="card text-white <?php echo $c['class']; ?>">
      <div class="card-body">
        <div class="h6"><?php echo htmlspecialchars($c['title']); ?></div>
        <div class="display-6"><?php echo (int)$c['value']; ?></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-header">Severity Distribution</div>
      <div class="card-body">
        <ul class="list-group">
          <?php foreach ($severity as $sev => $count): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <?php echo htmlspecialchars($sev); ?>
              <span class="badge bg-primary rounded-pill"><?php echo (int)$count; ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-header">Recent Bugs</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm">
            <thead><tr><th>Title</th><th>Project</th><th>Severity</th><th>Status</th></tr></thead>
            <tbody>
            <?php
              $stmt = $pdo->query("SELECT b.bug_id, b.title, b.severity, b.status, p.project_name FROM bugs b JOIN projects p ON p.project_id=b.project_id ORDER BY b.created_at DESC LIMIT 10");
              foreach ($stmt as $row): ?>
                <tr>
                  <td><a href="/bug_tracker/public/bug_view.php?id=<?php echo (int)$row['bug_id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></td>
                  <td><?php echo htmlspecialchars($row['project_name']); ?></td>
                  <td><?php echo htmlspecialchars($row['severity']); ?></td>
                  <td><?php echo htmlspecialchars($row['status']); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>


