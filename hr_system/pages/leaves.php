<?php
require_once __DIR__ . '/../config/config.php';
require_login();
if (isset($_POST['request_leave'])) {
    $employee_id = (int)$_POST['employee_id'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = trim($_POST['reason']);
    $pdo->prepare("INSERT INTO leaves(employee_id, from_date, to_date, reason, status) VALUES (?,?,?,?, 'Pending')")
        ->execute([$employee_id, $from_date, $to_date, $reason]);
    header("Location: /hr_system/pages/leaves.php?msg=requested");
    exit;
}
if (isset($_GET['action']) && in_array($_GET['action'], ['approve','reject'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['action'] === 'approve' ? 'Approved' : 'Rejected';
    $pdo->prepare("UPDATE leaves SET status=? WHERE id=?")->execute([$status, $id]);
    header("Location: /hr_system/pages/leaves.php?msg=updated");
    exit;
}
$employees = $pdo->query("SELECT id,name FROM employees ORDER BY name")->fetchAll();
$all = $pdo->query("SELECT l.*, e.name AS emp FROM leaves l JOIN employees e ON l.employee_id=e.id ORDER BY l.id DESC")->fetchAll();
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/navbar.php';
?>
<div class="container py-4">
  <h3 class="mb-3">Leave Management</h3>
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card p-3">
        <h5 class="mb-3">Request Leave</h5>
        <form method="post">
          <input type="hidden" name="request_leave" value="1">
          <div class="mb-3">
            <label class="form-label">Employee</label>
            <select name="employee_id" class="form-select" required>
              <option value="">-- choose --</option>
              <?php foreach ($employees as $e): ?>
                <option value="<?=$e['id']?>"><?=htmlspecialchars($e['name'])?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">From</label><input type="date" name="from_date" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">To</label><input type="date" name="to_date" class="form-control" required></div>
          </div>
          <div class="mt-3"><label class="form-label">Reason</label><textarea name="reason" class="form-control" rows="2"></textarea></div>
          <button class="btn btn-primary mt-3">Submit</button>
        </form>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="card p-3">
        <h5 class="mb-3">All Requests</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Employee</th><th>From</th><th>To</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($all as $l): ?>
                <tr>
                  <td><?=$l['id']?></td>
                  <td><?=htmlspecialchars($l['emp'])?></td>
                  <td><?=$l['from_date']?></td>
                  <td><?=$l['to_date']?></td>
                  <td><span class="badge <?= $l['status']=='Pending'?'bg-warning':($l['status']=='Approved'?'bg-success':'bg-danger')?>"><?=$l['status']?></span></td>
                  <td>
                    <?php if ($l['status']=='Pending'): ?>
                      <a class="btn btn-sm btn-outline-success" href="/hr_system/pages/leaves.php?action=approve&id=<?=$l['id']?>">Approve</a>
                      <a class="btn btn-sm btn-outline-danger" href="/hr_system/pages/leaves.php?action=reject&id=<?=$l['id']?>">Reject</a>
                    <?php endif; ?>
                  </td>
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
