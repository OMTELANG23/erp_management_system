<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$page_title='Customers'; $message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$pdo->prepare("INSERT INTO customers (`customer_name`, `email`, `phone`, `address`) VALUES (?, ?, ?, ?)");
  $stmt->execute([$_POST['customer_name'] ?? '', $_POST['email'] ?? '', $_POST['phone'] ?? '', $_POST['address'] ?? '']); $message='Customers record saved successfully.';
}
$rowsData=$pdo->query("SELECT * FROM customers ORDER BY id DESC LIMIT 200")->fetchAll();
require 'includes/header.php';
?>
<h1>Customers</h1>
<?php if($message): ?><p class="notice"><?= h($message) ?></p><?php endif; ?>
<div class="panel"><h2>Add Customer</h2><form method="post" class="grid2"><div><label>Customer Name</label><input type="text" name="customer_name" required></div>
<div><label>Email</label><input type="email" name="email" required></div>
<div><label>Phone</label><input type="text" name="phone" ></div>
<div><label>Address</label><input type="text" name="address" ></div><div><button type="submit">Save Record</button></div></form></div>
<div class="panel" style="margin-top:18px"><h2>Customers List</h2><table><thead><tr><th>Customer Name</th><th>Email</th><th>Phone</th><th>Address</th></tr></thead><tbody>
<?php foreach($rowsData as $row): ?><tr><td><?= h($row['customer_name']) ?></td>, <td><?= h($row['email']) ?></td>, <td><?= h($row['phone']) ?></td>, <td><?= h($row['address']) ?></td></tr><?php endforeach; ?>
<?php if(!$rowsData): ?><tr><td colspan="4">No records found.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require 'includes/footer.php'; ?>
