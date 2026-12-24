<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$page_title='Purchase Orders'; $message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$pdo->prepare("INSERT INTO purchases (`order_number`, `supplier_name`, `order_date`, `total_amount`, `status`) VALUES (?, ?, ?, ?, ?)");
  $stmt->execute([$_POST['order_number'] ?? '', $_POST['supplier_name'] ?? '', $_POST['order_date'] ?? '', $_POST['total_amount'] ?? '', $_POST['status'] ?? '']); $message='Purchase Orders record saved successfully.';
}
$rowsData=$pdo->query("SELECT * FROM purchases ORDER BY id DESC LIMIT 200")->fetchAll();
require 'includes/header.php';
?>
<h1>Purchase Orders</h1>
<?php if($message): ?><p class="notice"><?= h($message) ?></p><?php endif; ?>
<div class="panel"><h2>Add Purchase Order</h2><form method="post" class="grid2"><div><label>Order Number</label><input type="text" name="order_number" required></div>
<div><label>Supplier Name</label><input type="text" name="supplier_name" required></div>
<div><label>Order Date</label><input type="date" name="order_date" ></div>
<div><label>Total Amount</label><input type="number" name="total_amount" ></div>
<div><label>Status</label><input type="text" name="status" ></div><div><button type="submit">Save Record</button></div></form></div>
<div class="panel" style="margin-top:18px"><h2>Purchase Orders List</h2><table><thead><tr><th>Order Number</th><th>Supplier Name</th><th>Order Date</th><th>Total Amount</th><th>Status</th></tr></thead><tbody>
<?php foreach($rowsData as $row): ?><tr><td><?= h($row['order_number']) ?></td>, <td><?= h($row['supplier_name']) ?></td>, <td><?= h($row['order_date']) ?></td>, <td><?= h($row['total_amount']) ?></td>, <td><?= h($row['status']) ?></td></tr><?php endforeach; ?>
<?php if(!$rowsData): ?><tr><td colspan="5">No records found.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require 'includes/footer.php'; ?>
