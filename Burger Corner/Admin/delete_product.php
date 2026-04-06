<?php
session_start();
require_once '../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM products WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_menu.php?msg=Product deleted successfully");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
