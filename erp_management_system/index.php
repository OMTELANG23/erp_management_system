<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$page_title='Dashboard';
$stats = [];
foreach (['employees'=>'Employees','customers'=>'Customers','suppliers'=>'Suppliers','products'=>'Products','sales'=>'Sales Orders','purchases'=>'Purchase Orders'] as $table=>$label) {
    $stats[$label] = (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}
$totalSales = (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales")->fetchColumn();
$totalPurchases = (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM purchases")->fetchColumn();
require 'includes/header.php';
?>
<h1>Dashboard</h1><p class="muted">Welcome, <?= h($_SESSION['user']['name']) ?>. Here is your business overview.</p>
<div class="cards"><?php foreach($stats as $label=>$value): ?><div class="card"><?= h($label) ?><strong><?= number_format($value) ?></strong></div><?php endforeach; ?>
<div class="card">Total Sales<strong><?= number_format($totalSales,2) ?></strong></div><div class="card">Total Purchases<strong><?= number_format($totalPurchases,2) ?></strong></div></div>
<div class="panel"><h2>Quick Access</h2><div class="actions">
<a class="btn" href="employees.php">Manage Employees</a><a class="btn" href="products.php">Manage Products</a><a class="btn" href="sales.php">Create Sales Order</a><a class="btn" href="purchases.php">Create Purchase Order</a><a class="btn" href="reports.php">View Reports</a></div></div>
<?php require 'includes/footer.php'; ?>
