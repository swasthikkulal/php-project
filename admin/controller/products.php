<?php
include "../../config.php";

// Add Product
if (isset($_POST['add_product'])) {
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    $target = "../../upload/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $admin->cud("INSERT INTO products (category_id, name, price, stock, description, image) VALUES ('$category_id', '$name', '$price', '$stock', '$description', '$image')", "Product Added");
    echo "<script>alert('Product Added Successfully'); window.location.href='../manage_products.php';</script>";
}

// Update Product
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];

    $image_query = "";
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../../upload/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image_query = ", image='$image'";
    }

    $admin->cud("UPDATE products SET category_id='$category_id', name='$name', price='$price', stock='$stock', description='$description' $image_query WHERE id='$id'", "Product Updated");
    echo "<script>alert('Product Updated Successfully'); window.location.href='../manage_products.php';</script>";
}

// Delete Product
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    // Check if product has order items
    $check = $admin->ret("SELECT COUNT(*) as count FROM order_items WHERE product_id='$id'");
    $result = $check->fetch(PDO::FETCH_ASSOC);

    if ($result['count'] > 0) {
        echo "<script>alert('Cannot delete product! It has been ordered " . $result['count'] . " time(s). Products with order history cannot be deleted.'); window.location.href='../manage_products.php';</script>";
    }
    else {
        $admin->cud("DELETE FROM products WHERE id='$id'", "Product Deleted");
        echo "<script>alert('Product Deleted Successfully'); window.location.href='../manage_products.php';</script>";
    }
}
?>
