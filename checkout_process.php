<?php
include "db.php";
include "auth_check.php";

if (isset($_POST['total'])) {
    $userid = $_SESSION['uid'];
    $total = $_POST['total'];

    // 1. Insert into Orders Table
    $stmt = $conn->prepare("INSERT INTO orders (userid, total_amount) VALUES (?, ?)");
    $stmt->bind_param("ii", $userid, $total);
    $stmt->execute();

    // 2. Clear user's cart
    $conn->query("DELETE FROM cart WHERE userid = $userid");

    echo "<script>alert('Order Placed Successfully!'); window.location='shop.php';</script>";
}
?>