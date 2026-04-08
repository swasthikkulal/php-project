<?php
include "../config.php";
$main = new Main();
$main->notLogged('admin_id', 'login');

// Fetch Products with Category Name
$products = $admin->ret("SELECT products.*, category.name as category_name FROM products JOIN category ON products.category_id = category.id");

// Fetch Categories for Dropdown
$categories = $admin->ret("SELECT * FROM category");
$cat_arr = [];
while ($row = $categories->fetch(PDO::FETCH_ASSOC)) {
    $cat_arr[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - FlexFit Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin-dark.css">
</head>
<body>

<div class="wrapper">
    <?php $main->getSidebar(''); ?>
    <div id="content">
        <?php $main->getHead(''); ?>
        
        <div class="main-content">
            <div class="page-header">
                <h1 class="page-title">Manage Products</h1>
                <p class="page-subtitle">Add, edit, and manage your gym products</p>
            </div>
            
            <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus"></i> Add New Product
            </button>

            <div class="card">
                <div class="card-body">
                    <div class="table-container">
                        <table class="table">
                        <thead class="table-dark">
                            <tr>

                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $products->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>

                                <td>
                                    <?php if ($row['image']): ?>
                                        <img src="../upload/<?php echo $row['image']; ?>" width="50" style="border-radius: 5px;">
                                    <?php
    endif; ?>
                                </td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['category_name']; ?></td>
                                <td>₹<?php echo $row['price']; ?></td>
                                <td><?php echo $row['stock']; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="controller/products.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <form action="controller/products.php" method="POST" enctype="multipart/form-data">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Product</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label>Product Name</label>
                                                        <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label>Category</label>
                                                        <select name="category_id" class="form-control" required>
                                                            <?php foreach ($cat_arr as $cat): ?>
                                                                <option value="<?php echo $cat['id']; ?>" <?php echo $row['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                                                            <?php
    endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label>Price</label>
                                                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label>Stock</label>
                                                        <input type="number" name="stock" class="form-control" value="<?php echo $row['stock']; ?>" required>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label>Description</label>
                                                        <textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label>Image (Leave empty to keep current)</label>
                                                        <input type="file" name="image" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="update_product" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php
endwhile; ?>
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="controller/products.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($cat_arr as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                                <?php
endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Price</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Stock</label>
                            <input type="number" name="stock" class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add_product" class="btn btn-success">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
