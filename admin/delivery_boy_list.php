<?php
include("../connection/connect.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (empty($_SESSION["adm_id"])) {
    header('location:index.php');
    exit();
}

$error = "";
$success = "";

// Handle form submission (Insert / Update)
if (isset($_POST['submit'])) {
    // Data is sanitized by prepared statements, no need for mysqli_real_escape_string
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $vehicle_type = $_POST['vehicle_type'];
    $vehicle_no = $_POST['vehicle_no'];
    $status = $_POST['status'];
    $delivery_boy_id = $_POST['delivery_boy_id'];

    if (!empty($delivery_boy_id)) {
        // Update existing record
        $sql = "UPDATE delivery_boys SET name=?, phone=?, email=?, vehicle_type=?, vehicle_no=?, status=? WHERE id=?";
        if ($stmt = $db->prepare($sql)) {
            $stmt->bind_param("ssssssi", $name, $phone, $email, $vehicle_type, $vehicle_no, $status, $delivery_boy_id);
            if ($stmt->execute()) {
                $success = "Delivery boy updated successfully.";
                header("refresh:2;url=delivery_boy_list.php"); // Redirect after 2 seconds
            } else {
                $error = "Error updating record: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        // Insert new record
        $sql = "INSERT INTO delivery_boys (name, phone, email, vehicle_type, vehicle_no, status) VALUES (?, ?, ?, ?, ?, ?)";
        if ($stmt = $db->prepare($sql)) {
            $stmt->bind_param("ssssss", $name, $phone, $email, $vehicle_type, $vehicle_no, $status);
            if ($stmt->execute()) {
                $success = "New delivery boy added successfully.";
                header("refresh:2;url=delivery_boy_list.php"); // Redirect after 2 seconds
            } else {
                $error = "Error inserting record: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Handle delete
if (isset($_GET['delete_id'])) {
    $sql = "DELETE FROM delivery_boys WHERE id=?";
    if ($stmt = $db->prepare($sql)) {
        $stmt->bind_param("i", $_GET['delete_id']);
        $stmt->execute();
        $stmt->close();
        header("location: delivery_boy_list.php");
        exit();
    }
}

// Fetch data for editing
$editData = null;
if (isset($_GET['edit_id'])) {
    $sql = "SELECT * FROM delivery_boys WHERE id=?";
    if ($stmt = $db->prepare($sql)) {
        $stmt->bind_param("i", $_GET['edit_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $editData = $result->fetch_assoc();
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Delivery Boy Management</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="css/style.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            display: flex;
            background: #f4f6f9;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: #ffffff;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            color: #555;
        }

        .sidebar-nav {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .sidebar-nav .nav-devider {
            height: 1px;
            background: #e9ecef;
            margin: 15px 25px;
        }

        .sidebar-nav .nav-label {
            padding: 15px 25px;
            font-size: 11px;
            font-weight: 600;
            color: #adb5bd;
            text-transform: uppercase;
        }

        .sidebar-nav li a {
            display: flex;
            align-items: center;
            padding: 10px 25px;
            color: #495057;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar-nav li a:hover,
        .sidebar-nav li a.active {
            background-color: #007bff;
            color: #fff;
        }

        .sidebar-nav li a i {
            font-size: 16px;
            margin-right: 15px;
            width: 20px;
            text-align: center;
            color: #888;
        }

        .sidebar-nav li a:hover i,
        .sidebar-nav li a.active i {
            color: #fff;
        }

        /* Submenu for Delivery */
        .submenu {
            list-style: none;
            padding-left: 40px;
            /* Indent submenu items */
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }

        .submenu li a {
            padding: 8px 15px;
            font-size: 13px;
        }

        .has-submenu.open .submenu {
            max-height: 200px;
            /* Adjust as needed */
        }

        .arrow {
            margin-left: auto;
            transition: transform 0.3s;
        }

        .has-submenu.open .arrow {
            transform: rotate(180deg);
        }

        /* Main Content Styles */
        .content {
            margin-left: 250px;
            padding: 30px;
            width: calc(100% - 250px);
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="nav-label">Home</li>
                <li><a href="dashboard.php"><i class="fa fa-tachometer"></i>Dashboard</a></li>

                <li class="nav-label">Log</li>
                <li><a href="all_users.php"><i class="fa fa-users"></i>Users</a></li>
                <li><a href="all_restaurant.php"><i class="fa fa-archive"></i>Restaurant <span class="fa fa-angle-right arrow"></span></a></li>
                <li><a href="all_menu.php"><i class="fa fa-cutlery"></i>Menu <span class="fa fa-angle-right arrow"></span></a></li>
                <li><a href="all_orders.php"><i class="fa fa-shopping-cart"></i>Orders</a></li>

                <li class="nav-label">Delivery</li>
                <li class="has-submenu">
                    <a href="#" class="active"><i class="fa fa-motorcycle"></i>Delivery <span class="fa fa-angle-down arrow"></span></a>
                    <ul class="submenu">
                        <li><a href="delivery_boy_list.php">All Delivery Boys</a></li>
                        <li><a href="assign_delivery.php">Assign Delivery</a></li>
                    </ul>
                </li>

                <li class="nav-label">Finance</li>
                <li><a href="invoices.php"><i class="fa fa-file-text"></i>Invoices</a></li>
                <li><a href="sales_reports.php"><i class="fa fa-bar-chart"></i>Sales Reports</a></li>
            </ul>
        </nav>
    </div>

    <div class="content">
        <h2>Delivery Boy Management</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><?php echo $editData ? 'Edit' : 'Add New'; ?> Delivery Boy</h4>
                <form method="post" action="delivery_boy_list.php">
                    <?php if ($editData): ?>
                        <input type="hidden" name="delivery_boy_id" value="<?php echo $editData['id']; ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" required value="<?php echo $editData['name'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control" required value="<?php echo $editData['phone'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?php echo $editData['email'] ?? ''; ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vehicle_type">Vehicle Type</label>
                                <input type="text" name="vehicle_type" id="vehicle_type" class="form-control" value="<?php echo $editData['vehicle_type'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vehicle_no">Vehicle Number</label>
                                <input type="text" name="vehicle_no" id="vehicle_no" class="form-control" value="<?php echo $editData['vehicle_no'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <?php
                            $statuses = ['active', 'inactive', 'on-duty', 'off-duty'];
                            foreach ($statuses as $s) {
                                $selected = (isset($editData['status']) && $editData['status'] == $s) ? 'selected' : '';
                                echo "<option value='$s' $selected>" . ucfirst($s) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">
                        <i class="fa fa-check"></i> <?php echo $editData ? 'Update' : 'Add'; ?> Delivery Boy
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-5">
            <div class="card-body">
                <h4 class="card-title">All Delivery Boys</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Vehicle Type</th>
                                <th>Vehicle No</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM delivery_boys ORDER BY id DESC";
                            $query = mysqli_query($db, $sql);
                            if (mysqli_num_rows($query) == 0) {
                                echo "<tr><td colspan='8' class='text-center'>No Delivery Boys Found</td></tr>";
                            } else {
                                while ($row = mysqli_fetch_assoc($query)) {
                                    echo "<tr>
                                        <td>{$row['id']}</td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['phone']}</td>
                                        <td>{$row['email']}</td>
                                        <td>{$row['vehicle_type']}</td>
                                        <td>{$row['vehicle_no']}</td>
                                        <td><span class='badge badge-pill badge-info'>" . ucfirst($row['status']) . "</span></td>
                                        <td>
                                            <a href='delivery_boy_list.php?edit_id={$row['id']}' class='btn btn-info btn-sm'><i class='fa fa-edit'></i> Edit</a>
                                            <a href='delivery_boy_list.php?delete_id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this record?\")'><i class='fa fa-trash'></i> Delete</a>
                                        </td>
                                    </tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var deliveryMenu = document.querySelector('.has-submenu > a');
            deliveryMenu.addEventListener('click', function(e) {
                e.preventDefault();
                var parentLi = this.parentElement;
                parentLi.classList.toggle('open');
            });

            // Keep the delivery menu open if on a delivery page
            var activeLink = document.querySelector('.sidebar-nav .active');
            if (activeLink && activeLink.closest('.has-submenu')) {
                activeLink.closest('.has-submenu').classList.add('open');
            }
        });
    </script>
</body>

</html>