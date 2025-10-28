<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

// Ensure admin is logged in
if (empty($_SESSION["adm_id"])) {
    header('location:index.php');
    exit();
}

// Handle Assignment
if (isset($_POST['assign_delivery'])) {
    $order_id = $_POST['order_id'];
    $delivery_boy_id = $_POST['delivery_boy_id'];
    $admin_id = $_SESSION["adm_id"];

    // Check if order is already assigned
    $check_sql = "SELECT id FROM delivery_assignments WHERE order_id = ?";
    $stmt = $db->prepare($check_sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $error = "Order is already assigned to a delivery boy!";
    }
    $stmt->close();

    if (!isset($error)) {
        $sql = "INSERT INTO delivery_assignments(order_id, delivery_boy_id, assigned_by_admin_id, status) 
                VALUES(?, ?, ?, 'assigned')";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("iii", $order_id, $delivery_boy_id, $admin_id);
        if ($stmt->execute()) {
            $success = "Order successfully assigned to delivery boy";
        } else {
            $error = "Error assigning order: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle Status Update without page reload
if (isset($_POST['update_status'])) {
    $assignment_id = $_POST['assignment_id'];
    $new_status = $_POST['status'];

    $sql = "UPDATE delivery_assignments SET status = ? WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("si", $new_status, $assignment_id);
    $stmt->execute();
    $stmt->close();
    $success = "Status updated successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Assign Delivery</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
</head>

<body class="fix-header fix-sidebar">
    <div id="main-wrapper">

        <!-- Header -->
        <?php include("header.php"); ?>

        <!-- Sidebar -->
        <div class="left-sidebar">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <!-- Sidebar Items -->
                        <li class="nav-devider"></li>
                        <li class="nav-label">Home</li>
                        <li><a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
                        <li class="nav-label">Log</li>
                        <li><a href="all_users.php"><i class="fa fa-user f-s-20"></i><span>Users</span></a></li>
                        <li><a class="has-arrow" href="#" aria-expanded="false"><i
                                    class="fa fa-archive f-s-20 color-warning"></i><span
                                    class="hide-menu">Restaurant</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="all_restaurant.php">All Restaurant</a></li>
                                <li><a href="add_category.php">Add Category</a></li>
                                <li><a href="add_restaurant.php">Add Restaurant</a></li>
                            </ul>
                        </li>
                        <li><a class="has-arrow" href="#" aria-expanded="false"><i class="fa fa-cutlery"></i><span
                                    class="hide-menu">Menu</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="all_menu.php">All Menues</a></li>
                                <li><a href="add_menu.php">Add Menu</a></li>
                            </ul>
                        </li>
                        <li><a href="all_orders.php"><i class="fa fa-shopping-cart"></i><span>Orders</span></a></li>
                        <li class="nav-label">Delivery</li>
                        <li><a class="has-arrow" href="#" aria-expanded="false"><i
                                    class="fa fa-motorcycle f-s-20"></i><span>Delivery</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="delivery_boy_list.php">All Delivery Boys</a></li>
                                <li><a href="assign_delivery.php">Assign Delivery</a></li>
                            </ul>
                        </li>
                        <li class="nav-label">Finance</li>
                        <li><a href="report_sales.php"><i class="fa fa-bar-chart"></i><span>Sales Reports</span></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <!-- End Sidebar -->

        <!-- Page Content -->
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">

                        <!-- Assignment Form -->
                        <div class="col-lg-12">
                            <div class="card card-outline-primary">
                                <div class="card-header">
                                    <h4 class="m-b-0 text-white">Assign Delivery</h4>
                                </div>
                                <div class="card-body">
                                    <?php
                                    if (isset($error))
                                        echo '<div class="alert alert-danger">' . $error . '</div>';
                                    if (isset($success))
                                        echo '<div class="alert alert-success">' . $success . '</div>';
                                    ?>
                                    <form action="" method="post">
                                        <div class="form-group">
                                            <label>Select Order</label>
                                            <select name="order_id" class="form-control" required>
                                                <option value="">Select Order</option>
                                                <?php
                                                $sql = "SELECT o.o_id, o.title, u.f_name, u.l_name, o.date 
                                                        FROM users_orders o
                                                        JOIN users u ON o.u_id = u.u_id
                                                        WHERE o.o_id NOT IN (SELECT order_id FROM delivery_assignments)
                                                        AND o.status != 'rejected'
                                                        ORDER BY o.date DESC";
                                                $query = mysqli_query($db, $sql);
                                                while ($row = mysqli_fetch_array($query)) {
                                                    echo '<option value="' . $row['o_id'] . '">
                                                            Order #' . $row['o_id'] . ' - ' . $row['title'] . ' 
                                                            (' . $row['f_name'] . ' ' . $row['l_name'] . ') - 
                                                            ' . date('Y-m-d H:i', strtotime($row['date'])) . '
                                                        </option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Select Delivery Boy</label>
                                            <select name="delivery_boy_id" class="form-control" required>
                                                <option value="">Select Delivery Boy</option>
                                                <?php
                                                $sql = "SELECT * FROM delivery_boys WHERE status IN ('active','on-duty') ORDER BY name";
                                                $query = mysqli_query($db, $sql);
                                                while ($row = mysqli_fetch_array($query)) {
                                                    echo '<option value="' . $row['id'] . '">' . $row['name'] . ' (' . $row['phone'] . ')</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <button type="submit" name="assign_delivery" class="btn btn-primary">Assign Delivery</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- List of Assignments -->
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Delivery Assignments</h4>
                                    <div class="table-responsive m-t-40">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Order Details</th>
                                                    <th>Delivery Boy</th>
                                                    <th>Assigned At</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT da.*, o.o_id, o.title as order_title, u.f_name, u.l_name,
                                                        db.name as delivery_boy_name, db.phone as delivery_boy_phone
                                                        FROM delivery_assignments da
                                                        JOIN users_orders o ON da.order_id = o.o_id
                                                        JOIN users u ON o.u_id = u.u_id
                                                        JOIN delivery_boys db ON da.delivery_boy_id = db.id
                                                        ORDER BY da.assigned_at DESC";
                                                $query = mysqli_query($db, $sql);
                                                if (mysqli_num_rows($query) == 0) {
                                                    echo '<tr><td colspan="6"><center>No Delivery Assignments</center></td></tr>';
                                                } else {
                                                    while ($rows = mysqli_fetch_array($query)) {
                                                        echo '<tr>
                                                            <td>' . $rows['id'] . '</td>
                                                            <td>
                                                                Order #' . $rows['o_id'] . ' - ' . $rows['order_title'] . '<br>
                                                                Customer: ' . $rows['f_name'] . ' ' . $rows['l_name'] . '
                                                            </td>
                                                            <td>' . $rows['delivery_boy_name'] . '<br>Phone: ' . $rows['delivery_boy_phone'] . '</td>
                                                            <td>' . date('Y-m-d H:i', strtotime($rows['assigned_at'])) . '</td>
                                                            <td>
                                                                <form method="post" style="display:inline">
                                                                    <input type="hidden" name="assignment_id" value="' . $rows['id'] . '">
                                                                    <select name="status" class="form-control" onchange="this.form.submit()">
                                                                        <option value="assigned" ' . ($rows['status'] == 'assigned' ? 'selected' : '') . '>Assigned</option>
                                                                        <option value="accepted" ' . ($rows['status'] == 'accepted' ? 'selected' : '') . '>Accepted</option>
                                                                        <option value="picked" ' . ($rows['status'] == 'picked' ? 'selected' : '') . '>Picked</option>
                                                                        <option value="delivered" ' . ($rows['status'] == 'delivered' ? 'selected' : '') . '>Delivered</option>
                                                                        <option value="failed" ' . ($rows['status'] == 'failed' ? 'selected' : '') . '>Failed</option>
                                                                        <option value="cancelled" ' . ($rows['status'] == 'cancelled' ? 'selected' : '') . '>Cancelled</option>
                                                                    </select>
                                                                    <input type="hidden" name="update_status" value="1">
                                                                </form>
                                                            </td>
                                                            <td>
                                                                <a href="view_order.php?user_upd=' . $rows['o_id'] . '" class="btn btn-info btn-sm">
                                                                    <i class="fa fa-eye"></i> View Order
                                                                </a>
                                                            </td>
                                                        </tr>';
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div><!-- col-12 -->
                </div><!-- row -->
            </div><!-- container-fluid -->
        </div><!-- page-wrapper -->
    </div><!-- main-wrapper -->

    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/sidebarmenu.js"></script>
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="js/custom.min.js"></script>
</body>

</html>
