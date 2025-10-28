<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

// Ensure admin is logged in
if (empty($_SESSION["adm_id"])) {
    header('location:index.php');
}

// Handle Custom Report Generation
if (isset($_POST['generate_report'])) {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = "CALL sp_generate_sales_report(?, ?, 'custom')";
    if ($stmt = $db->prepare($sql)) {
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $stmt->close();

        // Reconnect as the stored procedure closes the connection
        $db = new mysqli("localhost", "root", "", "onlinefoodphp");
    }
}

// Export to CSV
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="sales_report.csv"');

    $output = fopen('php://output', 'w');

    // CSV Headers
    fputcsv($output, array('Date', 'Orders', 'Subtotal', 'Discount', 'Tax', 'Delivery Fee', 'Total Revenue'));

    // Get data based on report type
    switch ($_GET['type']) {
        case 'daily':
            $sql = "SELECT * FROM view_daily_sales ORDER BY day DESC";
            break;
        case 'monthly':
            $sql = "SELECT * FROM view_monthly_sales ORDER BY year DESC, month DESC";
            break;
        case 'custom':
            $sql = "SELECT * FROM sales_reports ORDER BY report_start DESC";
            break;
    }

    $result = mysqli_query($db, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        if (isset($row['day'])) // Daily
            fputcsv($output, array(
                $row['day'],
                $row['orders_count'],
                $row['subtotal'],
                $row['total_discount'],
                $row['total_tax'],
                $row['total_delivery_fee'],
                $row['total_revenue']
            ));
        else if (isset($row['month'])) // Monthly
            fputcsv($output, array(
                $row['year'] . '-' . $row['month'],
                $row['orders_count'],
                $row['subtotal'],
                $row['total_discount'],
                $row['total_tax'],
                $row['total_delivery_fee'],
                $row['total_revenue']
            ));
        else // Custom
            fputcsv($output, array(
                $row['report_start'] . ' to ' . $row['report_end'],
                $row['orders_count'],
                $row['subtotal'],
                $row['total_discount'],
                $row['total_tax'],
                $row['total_delivery_fee'],
                $row['total_revenue']
            ));
    }
    fclose($output);
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sales Reports</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="fix-header fix-sidebar">
    <?php include("header.php"); ?>
    <?php include("sidebar.php"); ?>

    <div id="main-wrapper">
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Sales Reports</h4>

                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#daily" role="tab">Daily Sales</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#monthly" role="tab">Monthly Sales</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#custom" role="tab">Custom Report</a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <!-- Daily Sales -->
                                    <div class="tab-pane active" id="daily" role="tabpanel">
                                        <div class="p-20">
                                            <div class="d-flex justify-content-end mb-4">
                                                <a href="report_sales.php?export=csv&type=daily" class="btn btn-success">
                                                    <i class="fa fa-download"></i> Export to CSV
                                                </a>
                                            </div>

                                            <canvas id="dailyChart" height="100"></canvas>

                                            <div class="table-responsive m-t-40">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Orders</th>
                                                            <th>Subtotal</th>
                                                            <th>Discount</th>
                                                            <th>Tax</th>
                                                            <th>Delivery Fee</th>
                                                            <th>Total Revenue</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sql = "SELECT * FROM view_daily_sales ORDER BY day DESC LIMIT 30";
                                                        $result = mysqli_query($db, $sql);
                                                        while ($row = mysqli_fetch_array($result)) {
                                                            echo '<tr>
                                                                <td>' . $row['day'] . '</td>
                                                                <td>' . $row['orders_count'] . '</td>
                                                                <td>' . number_format($row['subtotal'], 2) . '</td>
                                                                <td>' . number_format($row['total_discount'], 2) . '</td>
                                                                <td>' . number_format($row['total_tax'], 2) . '</td>
                                                                <td>' . number_format($row['total_delivery_fee'], 2) . '</td>
                                                                <td>' . number_format($row['total_revenue'], 2) . '</td>
                                                            </tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Monthly Sales -->
                                    <div class="tab-pane" id="monthly" role="tabpanel">
                                        <div class="p-20">
                                            <div class="d-flex justify-content-end mb-4">
                                                <a href="report_sales.php?export=csv&type=monthly" class="btn btn-success">
                                                    <i class="fa fa-download"></i> Export to CSV
                                                </a>
                                            </div>

                                            <canvas id="monthlyChart" height="100"></canvas>

                                            <div class="table-responsive m-t-40">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Year-Month</th>
                                                            <th>Orders</th>
                                                            <th>Subtotal</th>
                                                            <th>Discount</th>
                                                            <th>Tax</th>
                                                            <th>Delivery Fee</th>
                                                            <th>Total Revenue</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sql = "SELECT * FROM view_monthly_sales ORDER BY year DESC, month DESC";
                                                        $result = mysqli_query($db, $sql);
                                                        while ($row = mysqli_fetch_array($result)) {
                                                            echo '<tr>
                                                                <td>' . $row['year'] . '-' . $row['month'] . '</td>
                                                                <td>' . $row['orders_count'] . '</td>
                                                                <td>' . number_format($row['subtotal'], 2) . '</td>
                                                                <td>' . number_format($row['total_discount'], 2) . '</td>
                                                                <td>' . number_format($row['total_tax'], 2) . '</td>
                                                                <td>' . number_format($row['total_delivery_fee'], 2) . '</td>
                                                                <td>' . number_format($row['total_revenue'], 2) . '</td>
                                                            </tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Custom Report -->
                                    <div class="tab-pane" id="custom" role="tabpanel">
                                        <div class="p-20">
                                            <form method="post" class="form-inline mb-4">
                                                <div class="form-group mx-sm-3 mb-2">
                                                    <label for="start_date" class="sr-only">Start Date</label>
                                                    <input type="date" class="form-control" name="start_date" required>
                                                </div>
                                                <div class="form-group mx-sm-3 mb-2">
                                                    <label for="end_date" class="sr-only">End Date</label>
                                                    <input type="date" class="form-control" name="end_date" required>
                                                </div>
                                                <button type="submit" name="generate_report" class="btn btn-primary mb-2">
                                                    Generate Report
                                                </button>
                                            </form>

                                            <div class="d-flex justify-content-end mb-4">
                                                <a href="report_sales.php?export=csv&type=custom" class="btn btn-success">
                                                    <i class="fa fa-download"></i> Export to CSV
                                                </a>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Period</th>
                                                            <th>Orders</th>
                                                            <th>Subtotal</th>
                                                            <th>Discount</th>
                                                            <th>Tax</th>
                                                            <th>Delivery Fee</th>
                                                            <th>Total Revenue</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sql = "SELECT * FROM sales_reports ORDER BY report_start DESC";
                                                        $result = mysqli_query($db, $sql);
                                                        while ($row = mysqli_fetch_array($result)) {
                                                            echo '<tr>
                                                                <td>' . $row['report_start'] . ' to ' . $row['report_end'] . '</td>
                                                                <td>' . $row['orders_count'] . '</td>
                                                                <td>' . number_format($row['subtotal'], 2) . '</td>
                                                                <td>' . number_format($row['total_discount'], 2) . '</td>
                                                                <td>' . number_format($row['total_tax'], 2) . '</td>
                                                                <td>' . number_format($row['total_delivery_fee'], 2) . '</td>
                                                                <td>' . number_format($row['total_revenue'], 2) . '</td>
                                                            </tr>';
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
            </div>
        </div>
    </div>

    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/sidebarmenu.js"></script>
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="js/custom.min.js"></script>

    <script>
        // Daily Sales Chart
        <?php
        $sql = "SELECT * FROM view_daily_sales ORDER BY day ASC LIMIT 30";
        $result = mysqli_query($db, $sql);
        $days = array();
        $revenues = array();
        while ($row = mysqli_fetch_array($result)) {
            $days[] = $row['day'];
            $revenues[] = $row['total_revenue'];
        }
        ?>

        new Chart(document.getElementById('dailyChart'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode($days); ?>,
                datasets: [{
                    label: 'Daily Revenue',
                    data: <?php echo json_encode($revenues); ?>,
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Monthly Sales Chart
        <?php
        $sql = "SELECT * FROM view_monthly_sales ORDER BY year ASC, month ASC LIMIT 12";
        $result = mysqli_query($db, $sql);
        $months = array();
        $revenues = array();
        while ($row = mysqli_fetch_array($result)) {
            $months[] = $row['year'] . '-' . $row['month'];
            $revenues[] = $row['total_revenue'];
        }
        ?>

        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    label: 'Monthly Revenue',
                    data: <?php echo json_encode($revenues); ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgb(75, 192, 192)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>