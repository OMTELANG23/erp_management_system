<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$page_title='Reports';
$sales=$pdo->query("SELECT COUNT(*) count_rows, COALESCE(SUM(total_amount),0) total FROM sales")->fetch();
$purchases=$pdo->query("SELECT COUNT(*) count_rows, COALESCE(SUM(total_amount),0) total FROM purchases")->fetch();
$expenses=$pdo->query("SELECT COUNT(*) count_rows, COALESCE(SUM(amount),0) total FROM expenses")->fetch();
$lowStock=$pdo->query("SELECT sku,product_name,stock_quantity,reorder_level FROM products WHERE stock_quantity<=reorder_level ORDER BY stock_quantity")->fetchAll();
require 'includes/header.php';
?>
<h1>Reports</h1><div class="cards">
<div class="card">Sales Orders<strong><?= (int)$sales['count_rows'] ?></strong><p>Total: <?= number_format((float)$sales['total'],2) ?></p></div>
<div class="card">Purchase Orders<strong><?= (int)$purchases['count_rows'] ?></strong><p>Total: <?= number_format((float)$purchases['total'],2) ?></p></div>
<div class="card">Expenses<strong><?= (int)$expenses['count_rows'] ?></strong><p>Total: <?= number_format((float)$expenses['total'],2) ?></p></div></div>
<div class="panel"><h2>Low Stock Report</h2><table><tr><th>SKU</th><th>Product</th><th>Stock</th><th>Reorder Level</th></tr>
<?php foreach($lowStock as $r): ?><tr><td><?= h($r['sku']) ?></td><td><?= h($r['product_name']) ?></td><td><?= h($r['stock_quantity']) ?></td><td><?= h($r['reorder_level']) ?></td></tr><?php endforeach; ?>
<?php if(!$lowStock): ?><tr><td colspan="4">No low-stock products.</td></tr><?php endif; ?></table></div>
<?php require 'includes/footer.php'; ?>
