<?php
include "../../config.php";

// Add Category
if (isset($_POST['add_category'])) {
    $name = $_POST['name'];

    $image = $_FILES['image']['name'];
    $target = "../../img/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $admin->cud("INSERT INTO category (name, image) VALUES ('$name', '$image')", "Category Added");
    echo "<script>alert('Category Added Successfully'); window.location.href='../manage_category.php';</script>";
}

// Update Category
if (isset($_POST['update_category'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];

    $image_query = "";
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../../img/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image_query = ", image='$image'";
    }

    $admin->cud("UPDATE category SET name='$name' $image_query WHERE id='$id'", "Category Updated");
    echo "<script>alert('Category Updated Successfully'); window.location.href='../manage_category.php';</script>";
}

// Delete Category
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    // Check if category has products
    $check = $admin->ret("SELECT COUNT(*) as count FROM products WHERE category_id='$id'");
    $result = $check->fetch(PDO::FETCH_ASSOC);

    if ($result['count'] > 0) {
        echo "<script>alert('Cannot delete category! It has " . $result['count'] . " product(s) associated with it. Please delete or reassign the products first.'); window.location.href='../manage_category.php';</script>";
    }
    else {
        $admin->cud("DELETE FROM category WHERE id='$id'", "Category Deleted");
        echo "<script>alert('Category Deleted Successfully'); window.location.href='../manage_category.php';</script>";
    }
}
?>
