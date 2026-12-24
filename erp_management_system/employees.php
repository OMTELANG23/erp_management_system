<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$page_title='Employees'; $message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$pdo->prepare("INSERT INTO employees (`employee_code`, `full_name`, `email`, `phone`, `department`, `job_title`, `joining_date`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->execute([$_POST['employee_code'] ?? '', $_POST['full_name'] ?? '', $_POST['email'] ?? '', $_POST['phone'] ?? '', $_POST['department'] ?? '', $_POST['job_title'] ?? '', $_POST['joining_date'] ?? '', $_POST['status'] ?? '']); $message='Employees record saved successfully.';
}
$rowsData=$pdo->query("SELECT * FROM employees ORDER BY id DESC LIMIT 200")->fetchAll();
require 'includes/header.php';
?>
<h1>Employees</h1>
<?php if($message): ?><p class="notice"><?= h($message) ?></p><?php endif; ?>
<div class="panel"><h2>Add Employee</h2><form method="post" class="grid2"><div><label>Employee Code</label><input type="text" name="employee_code" required></div>
<div><label>Full Name</label><input type="text" name="full_name" required></div>
<div><label>Email</label><input type="email" name="email" ></div>
<div><label>Phone</label><input type="text" name="phone" ></div>
<div><label>Department</label><input type="text" name="department" ></div>
<div><label>Job Title</label><input type="text" name="job_title" ></div>
<div><label>Joining Date</label><input type="date" name="joining_date" ></div>
<div><label>Status</label><input type="text" name="status" ></div><div><button type="submit">Save Record</button></div></form></div>
<div class="panel" style="margin-top:18px"><h2>Employees List</h2><table><thead><tr><th>Employee Code</th><th>Full Name</th><th>Department</th><th>Job Title</th><th>Joining Date</th><th>Status</th></tr></thead><tbody>
<?php foreach($rowsData as $row): ?><tr><td><?= h($row['employee_code']) ?></td>, <td><?= h($row['full_name']) ?></td>, <td><?= h($row['department']) ?></td>, <td><?= h($row['job_title']) ?></td>, <td><?= h($row['joining_date']) ?></td>, <td><?= h($row['status']) ?></td></tr><?php endforeach; ?>
<?php if(!$rowsData): ?><tr><td colspan="6">No records found.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require 'includes/footer.php'; ?>
