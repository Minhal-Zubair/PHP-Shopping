<?php
include "db.php";
include "auth_check.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userid = $_SESSION['uid'];
    
    // Check which ID was sent to determine the source table
    if (isset($_POST['pid'])) {
        $product_id = $_POST['pid'];
        $type = 'featured'; // Source: 'products' table
    } else if (isset($_POST['spid'])) {
        $product_id = $_POST['spid'];
        $type = 'catalog'; // Source: 'shop_products' table
    } else {
        header("Location: shop.php");
        exit();
    }

    // Check if this specific product from this specific table is already in the cart
    $check = $conn->prepare("SELECT cart_id FROM cart WHERE userid = ? AND spid = ? AND item_type = ?");
    $check->bind_param("iis", $userid, $product_id, $type);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        // Increase Quantity if it already exists
        $row = $res->fetch_assoc();
        $cid = $row['cart_id'];
        $conn->query("UPDATE cart SET qty = qty + 1 WHERE cart_id = $cid");
    } else {
        // Insert new row with the correct table type
        $insert = $conn->prepare("INSERT INTO cart (userid, spid, qty, item_type) VALUES (?, ?, 1, ?)");
        $insert->bind_param("iis", $userid, $product_id, $type);
        $insert->execute();
    }

    header("Location: cart.php");
    exit();
}
?>