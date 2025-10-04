<?php
require_once __DIR__ . '/config/config.php';
require_login();
$totalEmployees = $pdo->query("SELECT COUNT(*) as c FROM employees")->fetch()['c'] ?? 0;
$totalDepartments = $pdo->query("SELECT COUNT(*) as c FROM departments")->fetch()['c'] ?? 0;
$pendingLeaves = $pdo->query("SELECT COUNT(*) as c FROM leaves WHERE status='Pending'")->fetch()['c'] ?? 0;
$recentEmployees = $pdo->query("SELECT e.id, e.name, d.name as dept FROM employees e LEFT JOIN departments d ON e.department_id=d.id ORDER BY e.id DESC LIMIT 5")->fetchAll();
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';
?>
<div class="container py-4">
  <div class="stats mb-4">
    <div class="card p-4 text-center"><div class="h6 text-muted">Employees</div><div class="display-6"><?=$totalEmployees?></div></div>
    <div class="card p-4 text-center"><div class="h6 text-muted">Departments</div><div class="display-6"><?=$totalDepartments?></div></div>
    <div class="card p-4 text-center"><div class="h6 text-muted">Pending Leaves</div><div class="display-6"><?=$pendingLeaves?></div></div>
  </div>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card p-3">
        <h5 class="mb-3">Recent Employees</h5>
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead><tr><th>#</th><th>Name</th><th>Department</</th></tr></thead>
            <tbody>
              <?php foreach ($recentEmployees as $r): ?>
              <tr><td><?=$r['id']?></td><td><?=htmlspecialchars($r['name'])?></td><td><?=htmlspecialchars($r['dept'] ?? '-')?></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card p-3">
        <h5 class="mb-3">Quick Actions</h5>
        <a href="/hr_system/pages/employees.php?action=create" class="btn btn-primary mb-2 w-100">Add Employee</a>
        <a href="/hr_system/pages/departments.php?action=create" class="btn btn-outline-primary mb-2 w-100">Add Department</a>
        <a href="/hr_system/pages/attendance.php" class="btn btn-outline-secondary w-100">Mark Attendance</a>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
