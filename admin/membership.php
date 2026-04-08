<?php
include "../config.php";

if (!isset($_SESSION['admin_id'])) {
    echo "<script>
        alert('Unauthorized access');
        window.location.href='login.php';
    </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Membership Management</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
<div class="container-xxl position-relative bg-white d-flex p-0">

    <!-- Sidebar -->
    <?php include "components/sidebar.php"; ?>

    <!-- Content -->
    <div class="content">

        <!-- Navbar -->
        <?php include "components/navbar.php"; ?>

        <!-- Page Content -->
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">

                <!-- ADD MEMBERSHIP -->
                <div class="col-12">
                    <div class="bg-light rounded p-4">
                        <h6 class="mb-4">Add Membership</h6>

                        <form action="../controller/addMembership.php" method="POST">
                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label>Title</label>
                                    <input type="text" name="title" class="form-control" required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Duration (Days)</label>
                                    <input type="number" name="duration" class="form-control" required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Price (₹)</label>
                                    <input type="number" name="price" class="form-control" required>
                                </div>

                                <div class="col-12 mb-3">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" rows="3"></textarea>
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-primary">Add Membership</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                <!-- MEMBERSHIP LIST -->
                <div class="col-12">
                    <div class="bg-light rounded p-4">
                        <h6 class="mb-4">Membership List</h6>

                        <?php
                        $result = $admin->ret("SELECT * FROM memberships");
                        ?>

                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Duration</th>
                                    <th>Price</th>
                                    <th>Description</th>
                                    <th width="150">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $i = 1; while ($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $row['title']; ?></td>
                                    <td><?php echo $row['duration']; ?> days</td>
                                    <td>₹ <?php echo $row['price']; ?></td>
                                    <td><?php echo $row['description']; ?></td>
                                    <td>
                                        <a href="editMembership.php?id=<?php echo $row['membership_id']; ?>" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <a href="../controller/deleteMembership.php?id=<?php echo $row['membership_id']; ?>"
                                           onclick="return confirm('Are you sure?')"
                                           class="btn btn-sm btn-danger">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <?php include "components/footer.php"; ?>

    </div>
</div>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/chart/chart.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/tempusdominus/js/moment.min.js"></script>
<script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Template JS -->
<script src="js/main.js"></script>

</body>
</html>
