<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$today = date('Y-m-d');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance'])) {
    foreach ($_POST['attendance'] as $empId => $status) {
        $stmt = $pdo->prepare("INSERT INTO attendance(employee_id, date, status) VALUES (?, ?, ?)
                               ON DUPLICATE KEY UPDATE status=VALUES(status)");
        $stmt->execute([$empId, $today, $status]);
    }
    header("Location: /hr_system/pages/attendance.php?msg=saved");
    exit;
}
$employee_id = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : null;
$month = $_GET['month'] ?? date('Y-m');
$report = [];
if ($employee_id) {
    $stmt = $pdo->prepare("SELECT * FROM attendance WHERE employee_id=? AND DATE_FORMAT(date,'%Y-%m')=? ORDER BY date");
    $stmt->execute([$employee_id, $month]);
    $report = $stmt->fetchAll();
}
$employees = $pdo->query("SELECT id, name FROM employees ORDER BY name")->fetchAll();
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/navbar.php';
?>
<div class="container py-4">
  <h3 class="mb-3">Attendance</h3>
  <div class="card p-3 mb-4">
    <h5 class="mb-3">Mark Today (<?=$today?>)</h5>
    <form method="post">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead><tr><th>#</th><th>Name</th><th>Present</th><th>Absent</th></tr></thead>
          <tbody>
            <?php foreach ($employees as $e): ?>
              <tr>
                <td><?=$e['id']?></td>
                <td><?=htmlspecialchars($e['name'])?></td>
                <td><input type="radio" name="attendance[<?=$e['id']?>]" value="Present" checked></td>
                <td><input type="radio" name="attendance[<?=$e['id']?>]" value="Absent"></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <button class="btn btn-primary">Save Attendance</button>
    </form>
  </div>
  <div class="card p-3">
    <h5 class="mb-3">Monthly Report</h5>
    <form class="row g-3 mb-3" method="get">
      <div class="col-md-4">
        <label class="form-label">Employee</label>
        <select name="employee_id" class="form-select" required>
          <option value="">-- choose --</option>
          <?php foreach ($employees as $e): ?>
            <option value="<?=$e['id']?>" <?=($employee_id==$e['id'])?'selected':''?>><?=htmlspecialchars($e['name'])?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Month</label>
        <input type="month" name="month" class="form-control" value="<?=$month?>">
      </div>
      <div class="col-md-3 align-self-end">
        <button class="btn btn-secondary">View</button>
      </div>
    </form>
    <?php if ($employee_id): ?>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead><tr><th>Date</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($report as $r): ?>
              <tr><td><?=$r['date']?></td><td><?=$r['status']?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
