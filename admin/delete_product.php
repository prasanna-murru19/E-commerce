<?php
include '../includes/db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Check if product ID is provided
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']); // sanitize input

    // Prepare delete query
    $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
    $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        // Redirect back with success
        header("Location: manage_products.php?msg=Product+deleted+successfully");
        exit();
    } else {
        // Redirect back with error
        header("Location: manage_products.php?msg=Error+deleting+product");
        exit();
    }
} else {
    header("Location: manage_products.php?msg=Invalid+request");
    exit();
}
