<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$pdo = get_pdo();

// Handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role(['Admin']);
    $name = trim($_POST['project_name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($name !== '') {
        $stmt = $pdo->prepare('INSERT INTO projects (project_name, description) VALUES (?, ?)');
        $stmt->execute([$name, $desc]);
        header('Location: /bug_tracker/public/projects.php');
        exit;
    }
}

// Fetch
$projects = $pdo->query('SELECT project_id, project_name, description FROM projects ORDER BY project_name')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Projects</h3>
  <?php if (current_user()['role'] === 'Admin'): ?>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProject">New Project</button>
  <?php endif; ?>
</div>

<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr><th>Name</th><th>Description</th></tr></thead>
    <tbody>
      <?php foreach ($projects as $p): ?>
        <tr>
          <td><?php echo htmlspecialchars($p['project_name']); ?></td>
          <td><?php echo htmlspecialchars($p['description']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="createProject" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Create Project</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Project Name</label>
            <input type="text" class="form-control" name="project_name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description"></textarea>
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


