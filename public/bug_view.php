<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$pdo = get_pdo();
$bugId = (int)($_GET['id'] ?? 0);
if ($bugId <= 0) { http_response_code(400); echo 'Invalid bug id'; exit; }

// Handle status update, assignment, comments
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update') {
        $status = $_POST['status'] ?? 'Open';
        $assignedTo = (int)($_POST['assigned_to'] ?? 0);
        $stmt = $pdo->prepare('UPDATE bugs SET status = ?, assigned_to = ?, updated_at = NOW() WHERE bug_id = ?');
        $stmt->execute([$status, $assignedTo ?: null, $bugId]);
    } elseif ($action === 'comment') {
        $comment = trim($_POST['comment'] ?? '');
        if ($comment !== '') {
            $stmt = $pdo->prepare('INSERT INTO comments (bug_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())');
            $stmt->execute([$bugId, current_user()['user_id'], $comment]);
        }
    }
    header('Location: /bug_tracker/public/bug_view.php?id=' . $bugId);
    exit;
}

// Load bug
$stmt = $pdo->prepare("SELECT b.*, p.project_name, r.name as reporter_name, a.name as assignee_name
                       FROM bugs b
                       JOIN projects p ON p.project_id=b.project_id
                       JOIN users r ON r.user_id=b.reported_by
                       LEFT JOIN users a ON a.user_id=b.assigned_to
                       WHERE b.bug_id=?");
$stmt->execute([$bugId]);
$bug = $stmt->fetch();
if (!$bug) { http_response_code(404); echo 'Bug not found'; exit; }

$developers = $pdo->query("SELECT user_id, name FROM users WHERE role='Developer' ORDER BY name")->fetchAll();

// Comments
$comments = $pdo->prepare('SELECT c.comment_id, c.comment, c.created_at, u.name FROM comments c JOIN users u ON u.user_id=c.user_id WHERE c.bug_id=? ORDER BY c.created_at DESC');
$comments->execute([$bugId]);
$comments = $comments->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3><?php echo htmlspecialchars($bug['title']); ?></h3>
  <a class="btn btn-outline-secondary" href="/bug_tracker/public/bugs.php">Back</a>
</div>

<div class="row g-3">
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-body">
        <div class="mb-2"><strong>Project:</strong> <?php echo htmlspecialchars($bug['project_name']); ?></div>
        <div class="mb-2"><strong>Reported by:</strong> <?php echo htmlspecialchars($bug['reporter_name']); ?> on <?php echo htmlspecialchars($bug['created_at']); ?></div>
        <div class="mb-2"><strong>Severity:</strong> <?php echo htmlspecialchars($bug['severity']); ?></div>
        <div class="mb-2"><strong>Status:</strong> <?php echo htmlspecialchars($bug['status']); ?></div>
        <div class="mb-2"><strong>Assigned to:</strong> <?php echo htmlspecialchars($bug['assignee_name'] ?? 'Unassigned'); ?></div>
        <hr>
        <p><?php echo nl2br(htmlspecialchars($bug['description'])); ?></p>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Comments</div>
      <div class="card-body">
        <form method="post" class="mb-3">
          <input type="hidden" name="action" value="comment">
          <div class="mb-2"><textarea class="form-control" name="comment" rows="3" placeholder="Add a comment..."></textarea></div>
          <button class="btn btn-primary btn-sm">Post Comment</button>
        </form>
        <?php foreach ($comments as $c): ?>
          <div class="mb-3">
            <div class="small text-muted"><?php echo htmlspecialchars($c['name']); ?> • <?php echo htmlspecialchars($c['created_at']); ?></div>
            <div><?php echo nl2br(htmlspecialchars($c['comment'])); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">Update</div>
      <div class="card-body">
        <form method="post">
          <input type="hidden" name="action" value="update">
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <?php foreach (['Open','In Progress','Resolved','Closed'] as $st): ?>
                <option <?php if ($bug['status']===$st) echo 'selected'; ?>><?php echo $st; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Assign To</label>
            <select class="form-select" name="assigned_to">
              <option value="">Unassigned</option>
              <?php foreach ($developers as $d): ?>
                <option value="<?php echo (int)$d['user_id']; ?>" <?php if ((int)$bug['assigned_to']===(int)$d['user_id']) echo 'selected'; ?>><?php echo htmlspecialchars($d['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>


