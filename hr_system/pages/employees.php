<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$action = $_GET['action'] ?? 'list';
$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department_id = $_POST['department_id'] ?: null;
    $salary = $_POST['salary'] ?: null;
    if ($name && $email) {
        $stmt = $pdo->prepare("INSERT INTO employees(name,email,phone,department_id,salary) VALUES (?,?,?,?,?)");
        $stmt->execute([$name,$email,$phone,$department_id,$salary]);
        header("Location: /hr_system/pages/employees.php?msg=created");
        exit;
    }
}
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_GET['id'];
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department_id = $_POST['department_id'] ?: null;
    $salary = $_POST['salary'] ?: null;
    $stmt = $pdo->prepare("UPDATE employees SET name=?, email=?, phone=?, department_id=?, salary=? WHERE id=?");
    $stmt->execute([$name,$email,$phone,$department_id,$salary,$id]);
    header("Location: /hr_system/pages/employees.php?msg=updated");
    exit;
}
if ($action === 'delete') {
    $id = (int)$_GET['id'];
    $pdo->prepare("DELETE FROM employees WHERE id=?")->execute([$id]);
    header("Location: /hr_system/pages/employees.php?msg=deleted");
    exit;
}
$list = $pdo->query("SELECT e.*, d.name AS dept FROM employees e LEFT JOIN departments d ON e.department_id=d.id ORDER BY e.id DESC")->fetchAll();
$single = null;
if ($action === 'edit') {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE id=?");
    $stmt->execute([$id]);
    $single = $stmt->fetch();
}
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/navbar.php';
?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="m-0">Employees</h3>
    <a href="/hr_system/pages/employees.php?action=create" class="btn btn-primary">Add Employee</a>
  </div>
  <?php if ($action === 'create' || $action === 'edit'): ?>
    <div class="card p-3 mb-4">
      <h5 class="mb-3"><?=$action==='create'?'Add New':'Edit'?> Employee</h5>
      <form method="post">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="<?=htmlspecialchars($single['name'] ?? '')?>" required></div>
          <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?=htmlspecialchars($single['email'] ?? '')?>" required></div>
          <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?=htmlspecialchars($single['phone'] ?? '')?>"></div>
          <div class="col-md-4">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-select">
              <option value="">-- None --</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?=$d['id']?>" <?=(isset($single['department_id']) && $single['department_id']==$d['id'])?'selected':''?>><?=htmlspecialchars($d['name'])?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2"><label class="form-label">Basic Salary</label><input type="number" step="0.01" name="salary" class="form-control" value="<?=htmlspecialchars($single['salary'] ?? '')?>"></div>
        </div>
        <div class="mt-3">
          <button class="btn btn-success">Save</button>
          <a href="/hr_system/pages/employees.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  <?php endif; ?>
  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</</th><th>Salary</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($list as $e): ?>
            <tr>
              <td><?=$e['id']?></td>
              <td><?=htmlspecialchars($e['name'])?></td>
              <td><?=htmlspecialchars($e['email'])?></td>
              <td><?=htmlspecialchars($e['phone'])?></td>
              <td><?=htmlspecialchars($e['dept'] ?? '-')?></td>
              <td><?=number_format((float)$e['salary'],2)?></td>
              <td>
                <a href="/hr_system/pages/employees.php?action=edit&id=<?=$e['id']?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <a href="/hr_system/pages/employees.php?action=delete&id=<?=$e['id']?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete employee?')">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
