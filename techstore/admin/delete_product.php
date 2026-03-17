<?php
session_start();
require_once '../config/db.php';

requireAdminLogin();

$id = $_GET['id'];

$pdo = db();

$stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
$stmt->execute([$id]);

redirect("dashboard.php");