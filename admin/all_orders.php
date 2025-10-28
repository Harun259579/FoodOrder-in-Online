<!DOCTYPE html>
<html lang="en">
<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <title>All Orders</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
    @media print {
        * {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        body {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        body * {
            visibility: hidden;
        }
        
        #printContent, #printContent * {
            visibility: visible;
        }
        
        #printContent {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            padding: 20px !important;
            margin: 0 !important;
        }
        
        .modal-backdrop {
            display: none !important;
        }
        
        .modal {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }
        
        .modal-dialog {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            transform: none !important;
        }
        
        .modal-content {
            border: none !important;
            box-shadow: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .modal-header,
        .modal-footer {
            display: none !important;
        }
        
        .modal-body {
            padding: 0 !important;
            margin: 0 !important;
        }
        
        @page {
            size: A4;
            margin: 15mm;
        }
        
        #printContent h3 {
            margin: 0 0 20px 0 !important;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            page-break-after: avoid;
        }
        
        #printContent table {
            width: 100%;
            margin: 0 !important;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        
        #printContent table th {
            background-color: #f8f9fa !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            padding: 12px !important;
            font-size: 14px !important;
            font-weight: 600;
            text-align: left;
            border: 1px solid #dee2e6 !important;
        }
        
        #printContent table td {
            padding: 12px !important;
            font-size: 14px !important;
            border: 1px solid #dee2e6 !important;
        }
    }
    
    #invoiceModal .modal-body {
        padding: 20px;
    }
    
    #invoiceModal table {
        font-size: 15px;
    }
    
    #invoiceModal table th {
        background-color: #f8f9fa;
        font-weight: 600;
        width: 35%;
    }
    
    #invoiceModal table th,
    #invoiceModal table td {
        padding: 12px;
    }
</style>


</head>

<body class="fix-header fix-sidebar">

    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
        </svg>
    </div>

    <div id="main-wrapper">

        <div class="header">
            <nav class="navbar top-navbar navbar-expand-md navbar-light">
                <div class="navbar-header">
                    <a class="navbar-brand" href="dashboard.php">

                        <span><img src="images/icn.png" alt="homepage" class="dark-logo" /></span>
                    </a>
                </div>
                <div class="navbar-collapse">

                    <ul class="navbar-nav mr-auto mt-md-0">




                    </ul>

                    <ul class="navbar-nav my-lg-0">



                        <li class="nav-item dropdown">

                            <div class="dropdown-menu dropdown-menu-right mailbox animated zoomIn">
                                <ul>
                                    <li>
                                        <div class="drop-title">Notifications</div>
                                    </li>

                                    <li>
                                        <a class="nav-link text-center" href="javascript:void(0);"> <strong>Check all
                                                notifications</strong> <i class="fa fa-angle-right"></i> </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted  " href="#" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false"><img src="images/bookingSystem/user-icn.png"
                                    alt="user" class="profile-pic" /></a>
                            <div class="dropdown-menu dropdown-menu-right animated zoomIn">
                                <ul class="dropdown-user">
                                    <li><a href="logout.php"><i class="fa fa-power-off"></i> Logout</a></li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <div class="left-sidebar">

            <div class="scroll-sidebar">

                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="nav-devider"></li>
                        <li class="nav-label">Home</li>
                        <li> <a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
                        <li class="nav-label">Log</li>
                        <li> <a href="all_users.php"> <span><i
                                        class="fa fa-user f-s-20 "></i></span><span>Users</span></a></li>
                        <li> <a class="has-arrow  " href="#" aria-expanded="false"><i
                                    class="fa fa-archive f-s-20 color-warning"></i><span
                                    class="hide-menu">Restaurant</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="all_restaurant.php">All Restaurants</a></li>
                                <li><a href="add_category.php">Add Category</a></li>
                                <li><a href="add_restaurant.php">Add Restaurant</a></li>

                            </ul>
                        </li>
                        <li> <a class="has-arrow  " href="#" aria-expanded="false"><i class="fa fa-cutlery"
                                    aria-hidden="true"></i><span class="hide-menu">Menu</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="all_menu.php">All Menues</a></li>
                                <li><a href="add_menu.php">Add Menu</a></li>


                            </ul>
                        </li>
                        <li> <a href="all_orders.php"><i class="fa fa-shopping-cart"
                                    aria-hidden="true"></i><span>Orders</span></a></li>

                    </ul>
                </nav>

            </div>

        </div>

        <div class="page-wrapper">



            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">


                        <div class="col-lg-12">
                            <div class="card card-outline-primary">
                                <div class="card-header">
                                    <h4 class="m-b-0 text-white">All Orders</h4>
                                </div>

                                <div class="table-responsive m-t-40">
                                    <table id="myTable" class="table table-bordered table-striped">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>User</th>
                                                <th>Title</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Address</th>
                                                <th>Status</th>
                                                <th>Reg-Date</th>
                                                <th>Action</th>

                                            </tr>
                                        </thead>
                                        <tbody>


                                            <?php
                                            $sql = "SELECT users.*, users_orders.* FROM users INNER JOIN users_orders ON users.u_id=users_orders.u_id ";
                                            $query = mysqli_query($db, $sql);

                                            if (!mysqli_num_rows($query) > 0) {
                                                echo '<td colspan="8"><center>No Orders</center></td>';
                                            } else {
                                                while ($rows = mysqli_fetch_array($query)) {
                                                    $status = $rows['status'];
                                                    if ($status == "" or $status == "NULL") {
                                                        $status_text = "Dispatch";
                                                    } elseif ($status == "in process") {
                                                        $status_text = "On The Way!";
                                                    } elseif ($status == "closed") {
                                                        $status_text = "Delivered";
                                                    } elseif ($status == "rejected") {
                                                        $status_text = "Cancelled";
                                                    } else {
                                                        $status_text = $status;
                                                    }

                                                    ?>
                                                    <?php
                                                    echo ' <tr>
                                                                            <td>' . $rows['username'] . '</td>
                                                                            <td>' . $rows['title'] . '</td>
                                                                            <td>' . $rows['quantity'] . '</td>
                                                                            <td>BDT ' . $rows['price'] . '</td>
                                                                            <td>' . $rows['address'] . '</td>';
                                                    ?>
                                                    <?php
                                                    if ($status == "" or $status == "NULL") {
                                                        ?>
                                                        <td> <button type="button" class="btn btn-info"><span class="fa fa-bars"
                                                                    aria-hidden="true"></span> Dispatch</button></td>
                                                        <?php
                                                    }
                                                    if ($status == "in process") { ?>
                                                        <td> <button type="button" class="btn btn-warning"><span
                                                                    class="fa fa-cog fa-spin" aria-hidden="true"></span> On The
                                                                Way!</button></td>
                                                        <?php
                                                    }
                                                    if ($status == "closed") {
                                                        ?>
                                                        <td> <button type="button" class="btn btn-primary"><span
                                                                    class="fa fa-check-circle" aria-hidden="true"></span>
                                                                Delivered</button></td>
                                                        <?php
                                                    }
                                                    ?>
                                                    <?php
                                                    if ($status == "rejected") {
                                                        ?>
                                                        <td> <button type="button" class="btn btn-danger"> <i
                                                                    class="fa fa-close"></i> Cancelled</button></td>
                                                        <?php
                                                    }
                                                    ?>
                                                    <?php
                                                    echo '	<td>' . $rows['date'] . '</td>';
                                                    ?>
                                                    <td>
                                                        <a href="delete_orders.php?order_del=<?php echo $rows['o_id']; ?>"
                                                            onclick="return confirm('Are you sure?');"
                                                            class="btn btn-danger btn-flat btn-addon btn-xs m-b-10"><i
                                                                class="fa fa-trash-o" style="font-size:16px"></i></a>
                                                        <?php
                                                        echo '<a href="view_order.php?user_upd=' . $rows['o_id'] . '" " class="btn btn-info btn-flat btn-addon btn-sm m-b-10 m-l-5"><i class="fa fa-edit"></i></a>';
                                                        ?>
                                                        <a href="generate_invoice.php?order_id=<?php echo $rows['o_id']; ?>" class="btn btn-success btn-flat btn-addon btn-sm m-b-10 m-l-5"><i class="fa fa-file-pdf-o"></i></a>
                                                        <button type="button" class="btn btn-primary btn-flat btn-addon btn-sm m-b-10 m-l-5" data-toggle="modal" data-target="#invoiceModal"
                                                            data-username="<?php echo $rows['username']; ?>"
                                                            data-title="<?php echo $rows['title']; ?>"
                                                            data-quantity="<?php echo $rows['quantity']; ?>"
                                                            data-price="<?php echo $rows['price']; ?>"
                                                            data-address="<?php echo $rows['address']; ?>"
                                                            data-status="<?php echo $status_text; ?>"
                                                            data-date="<?php echo $rows['date']; ?>"><i class="fa fa-eye"></i></button>
                                                    </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }


                                            ?>



                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Preview Modal -->
    <div class="modal fade" id="invoiceModal" tabindex="-1" role="dialog" aria-labelledby="invoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="invoiceModalLabel">Order Invoice</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="printContent">
                        <h3>Order Details</h3>
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>User</th>
                                    <td id="modal-username"></td>
                                </tr>
                                <tr>
                                    <th>Title</th>
                                    <td id="modal-title"></td>
                                </tr>
                                <tr>
                                    <th>Quantity</th>
                                    <td id="modal-quantity"></td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td id="modal-price"></td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td id="modal-address"></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td id="modal-status"></td>
                                </tr>
                                <tr>
                                    <th>Date</th>
                                    <td id="modal-date"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printModal()"><i class="fa fa-print"></i> Print</button>
                </div>
            </div>
        </div>
    </div>

    </div>


    <footer class="footer"> © 2025 - Online Food Ordering System</footer>

    </div>

    </div>

    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/bootstrap/js/popper.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/sidebarmenu.js"></script>
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/lib/datatables/datatables.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
    <script src="js/lib/datatables/cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#invoiceModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var username = button.data('username');
            var title = button.data('title');
            var quantity = button.data('quantity');
            var price = button.data('price');
            var address = button.data('address');
            var status = button.data('status');
            var date = button.data('date');
            var modal = $(this);
            modal.find('#modal-username').text(username);
            modal.find('#modal-title').text(title);
            modal.find('#modal-quantity').text(quantity);
            modal.find('#modal-price').text('BDT ' + price);
            modal.find('#modal-address').text(address);
            modal.find('#modal-status').text(status);
            modal.find('#modal-date').text(date);
        });
    });

    function printModal() {
        window.print();
    }
    </script>

</body>

</html>