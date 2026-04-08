<?php
include "../../config.php";

// Add Membership
if (isset($_POST['add_membership'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $description = $_POST['description'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $target = "../../img/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $admin->cud("INSERT INTO membership (name, price, duration, description, image) VALUES ('$name', '$price', '$duration', '$description', '$image')", "Membership Added");
    echo "<script>alert('Membership Added Successfully'); window.location.href='../manage_membership.php';</script>";
}

// Update Membership
if (isset($_POST['update_membership'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $description = $_POST['description'];

    $image_query = "";
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../../img/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image_query = ", image='$image'";
    }

    $admin->cud("UPDATE membership SET name='$name', price='$price', duration='$duration', description='$description' $image_query WHERE id='$id'", "Membership Updated");
    echo "<script>alert('Membership Updated Successfully'); window.location.href='../manage_membership.php';</script>";
}

// Delete Membership
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $admin->cud("DELETE FROM membership WHERE id='$id'", "Membership Deleted");
    echo "<script>alert('Membership Deleted Successfully'); window.location.href='../manage_membership.php';</script>";
}
?>
