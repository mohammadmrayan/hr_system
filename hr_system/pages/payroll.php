<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$employees = $pdo->query("SELECT id,name,salary FROM employees ORDER BY name")->fetchAll();
$employee_id = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : null;
$month = $_GET['month'] ?? date('Y-m');
$payslip = null;
if ($employee_id) {
    $stmt = $pdo->prepare("SELECT SUM(status='Present') AS present_days, COUNT(*) AS total_days FROM attendance WHERE employee_id=? AND DATE_FORMAT(date,'%Y-%m')=?");
    $stmt->execute([$employee_id, $month]);
    $row = $stmt->fetch() ?: ['present_days'=>0, 'total_days'=>0];
    $emp = $pdo->prepare("SELECT * FROM employees WHERE id=?");
    $emp->execute([$employee_id]);
    $emp = $emp->fetch();
    $base = (float)($emp['salary'] ?? 0);
    $present_days = (int)($row['present_days'] ?? 0);
    $total_days = max(1, (int)($row['total_days'] ?? 0));
    $pro_rated = $total_days ? ($base * ($present_days / $total_days)) : 0;
    $payslip = ['emp'=>$emp, 'month'=>$month, 'present_days'=>$present_days, 'total_days'=>$total_days, 'base'=>$base, 'net'=>$pro_rated];
}
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/navbar.php';
?>
<div class="container py-4">
  <h3 class="mb-3">Payroll</h3>
  <div class="card p-3 mb-4">
    <form class="row g-3" method="get">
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
        <button class="btn btn-secondary">Generate</button>
      </div>
    </form>
  </div>
  <?php if ($payslip): ?>
    <div class="card p-4">
      <div class="d-flex justify-content-between">
        <div>
          <h5 class="mb-1">Payslip - <?=$payslip['month']?></h5>
          <div class="text-muted"><?=htmlspecialchars($payslip['emp']['name'])?> (ID: <?=$payslip['emp']['id']?>)</div>
        </div>
        <div><span class="badge badge-soft">Basic Salary: <?=number_format($payslip['base'],2)?></span></div>
      </div>
      <hr>
      <div class="row">
        <div class="col-md-4"><strong>Present Days:</strong> <?=$payslip['present_days']?></div>
        <div class="col-md-4"><strong>Total Days:</strong> <?=$payslip['total_days']?></div>
        <div class="col-md-4"><strong>Net Pay:</strong> <?=number_format($payslip['net'],2)?></div>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
