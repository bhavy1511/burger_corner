<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image = "default.jpg"; // Default image

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/";
        $image = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $sql = "INSERT INTO products (name, price, category, description, image) VALUES ('$name', '$price', '$category', '$description', '$image')";

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_menu.php?msg=Product added successfully");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
