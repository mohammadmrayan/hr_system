<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$action = $_GET['action'] ?? 'list';
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO departments(name) VALUES (?)");
        $stmt->execute([$name]);
        header("Location: /hr_system/pages/departments.php?msg=created");
        exit;
    }
}
if ($action === 'delete') {
    $id = (int)$_GET['id'];
    $pdo->prepare("DELETE FROM departments WHERE id=?")->execute([$id]);
    header("Location: /hr_system/pages/departments.php?msg=deleted");
    exit;
}
$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/navbar.php';
?>
<div class="container py-4">
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card p-3">
        <h5 class="mb-3">Add Department</h5>
        <form method="post" action="/hr_system/pages/departments.php?action=create">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" required>
          </div>
          <button class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="card p-3">
        <h5 class="mb-3">Departments</h5>
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead><tr><th>#</th><th>Name</th><th>Employees</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($departments as $d):
                $cnt = $pdo->prepare("SELECT COUNT(*) c FROM employees WHERE department_id=?");
                $cnt->execute([$d['id']]);
                $c = $cnt->fetch()['c'];
              ?>
                <tr>
                  <td><?=$d['id']?></td>
                  <td><?=htmlspecialchars($d['name'])?></td>
                  <td><span class="badge bg-secondary"><?=$c?></span></td>
                  <td><a href="/hr_system/pages/departments.php?action=delete&id=<?=$d['id']?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete department?')">Delete</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
