<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$page_title='Products'; $message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$pdo->prepare("INSERT INTO products (`sku`, `product_name`, `category`, `unit_price`, `stock_quantity`, `reorder_level`) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->execute([$_POST['sku'] ?? '', $_POST['product_name'] ?? '', $_POST['category'] ?? '', $_POST['unit_price'] ?? '', $_POST['stock_quantity'] ?? '', $_POST['reorder_level'] ?? '']); $message='Products record saved successfully.';
}
$rowsData=$pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 200")->fetchAll();
require 'includes/header.php';
?>
<h1>Products</h1>
<?php if($message): ?><p class="notice"><?= h($message) ?></p><?php endif; ?>
<div class="panel"><h2>Add Product</h2><form method="post" class="grid2"><div><label>SKU</label><input type="text" name="sku" required></div>
<div><label>Product Name</label><input type="text" name="product_name" required></div>
<div><label>Category</label><input type="text" name="category" ></div>
<div><label>Unit Price</label><input type="number" name="unit_price" ></div>
<div><label>Stock Quantity</label><input type="number" name="stock_quantity" ></div>
<div><label>Reorder Level</label><input type="number" name="reorder_level" ></div><div><button type="submit">Save Record</button></div></form></div>
<div class="panel" style="margin-top:18px"><h2>Products List</h2><table><thead><tr><th>SKU</th><th>Product Name</th><th>Category</th><th>Unit Price</th><th>Stock Quantity</th><th>Reorder Level</th></tr></thead><tbody>
<?php foreach($rowsData as $row): ?><tr><td><?= h($row['sku']) ?></td>, <td><?= h($row['product_name']) ?></td>, <td><?= h($row['category']) ?></td>, <td><?= h($row['unit_price']) ?></td>, <td><?= h($row['stock_quantity']) ?></td>, <td><?= h($row['reorder_level']) ?></td></tr><?php endforeach; ?>
<?php if(!$rowsData): ?><tr><td colspan="6">No records found.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require 'includes/footer.php'; ?>
