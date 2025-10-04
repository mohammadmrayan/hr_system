<?php ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="/hr_system/index.php">My HR Portal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <?php if (isset($_SESSION['user'])): ?>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/hr_system/index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/hr_system/pages/employees.php">Employees</a></li>
        <li class="nav-item"><a class="nav-link" href="/hr_system/pages/departments.php">Departments</a></li>
        <li class="nav-item"><a class="nav-link" href="/hr_system/pages/attendance.php">Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="/hr_system/pages/leaves.php">Leaves</a></li>
        <li class="nav-item"><a class="nav-link" href="/hr_system/pages/payroll.php">Payroll</a></li>
        <li class="nav-item"><a class="nav-link" href="/hr_system/pages/reports.php">Reports</a></li>
      </ul>
      <div class="d-flex"><span class="navbar-text me-3">Hello, <?=htmlspecialchars($_SESSION['user']['name'])?></span>
        <a href="/hr_system/auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a></div>
      <?php else: ?>
        <div class="ms-auto"><a href="/hr_system/auth/login.php" class="btn btn-outline-light btn-sm">Login</a></div>
      <?php endif; ?>
    </div>
  </div>
</nav>
