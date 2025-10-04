<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$rows = $pdo->query("SELECT d.name AS dept, e.name AS emp, e.email FROM employees e LEFT JOIN departments d ON e.department_id=d.id ORDER BY d.name, e.name")->fetchAll();
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/navbar.php';
?>
<div class="container py-4">
  <h3 class="mb-3">Reports</h3>
  <div class="card p-3">
    <h5 class="mb-3">Employees by Department</h5>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr><th>Department</th><th>Employee</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr><td><?=htmlspecialchars($r['dept'] ?? '-')?></td><td><?=htmlspecialchars($r['emp'])?></td><td><?=htmlspecialchars($r['email'])?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
