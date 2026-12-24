<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$page_title='Expenses'; $message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$pdo->prepare("INSERT INTO expenses (`expense_date`, `category`, `description`, `amount`) VALUES (?, ?, ?, ?)");
  $stmt->execute([$_POST['expense_date'] ?? '', $_POST['category'] ?? '', $_POST['description'] ?? '', $_POST['amount'] ?? '']); $message='Expenses record saved successfully.';
}
$rowsData=$pdo->query("SELECT * FROM expenses ORDER BY id DESC LIMIT 200")->fetchAll();
require 'includes/header.php';
?>
<h1>Expenses</h1>
<?php if($message): ?><p class="notice"><?= h($message) ?></p><?php endif; ?>
<div class="panel"><h2>Add Expense</h2><form method="post" class="grid2"><div><label>Expense Date</label><input type="date" name="expense_date" required></div>
<div><label>Category</label><input type="text" name="category" required></div>
<div><label>Description</label><input type="text" name="description" ></div>
<div><label>Amount</label><input type="number" name="amount" ></div><div><button type="submit">Save Record</button></div></form></div>
<div class="panel" style="margin-top:18px"><h2>Expenses List</h2><table><thead><tr><th>Expense Date</th><th>Category</th><th>Description</th><th>Amount</th></tr></thead><tbody>
<?php foreach($rowsData as $row): ?><tr><td><?= h($row['expense_date']) ?></td>, <td><?= h($row['category']) ?></td>, <td><?= h($row['description']) ?></td>, <td><?= h($row['amount']) ?></td></tr><?php endforeach; ?>
<?php if(!$rowsData): ?><tr><td colspan="4">No records found.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require 'includes/footer.php'; ?>
