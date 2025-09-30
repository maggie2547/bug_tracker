<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$pdo = get_pdo();

// Filters
$q = trim($_GET['q'] ?? '');
$projectId = (int)($_GET['project_id'] ?? 0);
$severity = $_GET['severity'] ?? '';
$status = $_GET['status'] ?? '';

// Create new bug
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $project = (int)($_POST['project_id'] ?? 0);
    $sev = $_POST['severity'] ?? 'Low';
    $assignedTo = (int)($_POST['assigned_to'] ?? 0);
    $reporter = current_user()['user_id'];

    if ($title !== '' && $project > 0) {
        $stmt = $pdo->prepare('INSERT INTO bugs (project_id, reported_by, assigned_to, title, description, severity, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$project, $reporter, $assignedTo ?: null, $title, $desc, $sev, 'Open']);
        header('Location: /bug_tracker/public/bugs.php');
        exit;
    }
}

// Build query with filters
$where = [];
$params = [];
if ($q !== '') { $where[] = '(b.title LIKE ? OR b.description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($projectId) { $where[] = 'b.project_id = ?'; $params[] = $projectId; }
if ($severity) { $where[] = 'b.severity = ?'; $params[] = $severity; }
if ($status) { $where[] = 'b.status = ?'; $params[] = $status; }
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$sql = "SELECT b.bug_id, b.title, b.severity, b.status, p.project_name, u.name AS assigned_name
        FROM bugs b
        JOIN projects p ON p.project_id=b.project_id
        LEFT JOIN users u ON u.user_id=b.assigned_to
        $whereSql
        ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bugs = $stmt->fetchAll();

$projects = $pdo->query('SELECT project_id, project_name FROM projects ORDER BY project_name')->fetchAll();
$developers = $pdo->query("SELECT user_id, name FROM users WHERE role='Developer' ORDER BY name")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Bugs</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBug">Report Bug</button>
  </div>

<form class="row g-2 mb-3" method="get">
  <div class="col-md-3"><input class="form-control" name="q" placeholder="Search title/description" value="<?php echo htmlspecialchars($q); ?>"></div>
  <div class="col-md-2">
    <select class="form-select" name="project_id">
      <option value="">All Projects</option>
      <?php foreach ($projects as $p): ?>
        <option value="<?php echo (int)$p['project_id']; ?>" <?php if ($projectId===(int)$p['project_id']) echo 'selected'; ?>><?php echo htmlspecialchars($p['project_name']); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <select class="form-select" name="severity">
      <option value="">All Severities</option>
      <?php foreach (['Low','Medium','High','Critical'] as $sev): ?>
        <option <?php if ($severity===$sev) echo 'selected'; ?>><?php echo $sev; ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <select class="form-select" name="status">
      <option value="">All Statuses</option>
      <?php foreach (['Open','In Progress','Resolved','Closed'] as $st): ?>
        <option <?php if ($status===$st) echo 'selected'; ?>><?php echo $st; ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>

<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr><th>Title</th><th>Project</th><th>Severity</th><th>Status</th><th>Assigned To</th></tr></thead>
    <tbody>
      <?php foreach ($bugs as $b): ?>
        <tr>
          <td><a href="/bug_tracker/public/bug_view.php?id=<?php echo (int)$b['bug_id']; ?>"><?php echo htmlspecialchars($b['title']); ?></a></td>
          <td><?php echo htmlspecialchars($b['project_name']); ?></td>
          <td><?php echo htmlspecialchars($b['severity']); ?></td>
          <td><?php echo htmlspecialchars($b['status']); ?></td>
          <td><?php echo htmlspecialchars($b['assigned_name'] ?? 'Unassigned'); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="createBug" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Report Bug</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Title</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Project</label>
              <select class="form-select" name="project_id" required>
                <option value="">Select project</option>
                <?php foreach ($projects as $p): ?>
                  <option value="<?php echo (int)$p['project_id']; ?>"><?php echo htmlspecialchars($p['project_name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" rows="4"></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">Severity</label>
              <select class="form-select" name="severity">
                <?php foreach (['Low','Medium','High','Critical'] as $sev): ?>
                  <option><?php echo $sev; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label">Assign To</label>
              <select class="form-select" name="assigned_to">
                <option value="">Unassigned</option>
                <?php foreach ($developers as $d): ?>
                  <option value="<?php echo (int)$d['user_id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Create</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>


