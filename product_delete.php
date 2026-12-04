<?php
require 'config/db.php';
$id = $_GET['id'] ?? 0;

$pdo->prepare("DELETE FROM products WHERE id=?")->execute([$id]);

header("Location: products.php");
