<?php require_once __DIR__ . '/auth.php'; require_login(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title ?? 'ERP Management System') ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">ERP Management</a>
  <nav>
    <a href="index.php">Dashboard</a>
    <a href="employees.php">Employees</a>
    <a href="customers.php">Customers</a>
    <a href="suppliers.php">Suppliers</a>
    <a href="products.php">Products</a>
    <a href="sales.php">Sales</a>
    <a href="purchases.php">Purchases</a>
    <a href="expenses.php">Expenses</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>
<main class="container">
