<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}

include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.2/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />
    <!--============= Icon Link========= -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
    <script src="https://kit.fontawesome.com/348356cdb0.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <!--============= Icon Link========= -->

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet" />

    <style>
    span.badge.badge-success.rounded-pill.d-inline {
        background-color: #19aeff;
    }

    .archive {
        background-color: #19aeff !important;
        color: white !important;
        padding: 5px 10px;
        border-radius: 3px !important;
    }


    a.download_btn {
        background-color: blanchedalmond;
        padding: 1px 4px;
        font-size: 12px;
    }

    .recent-part-area {
        margin-bottom: 20px;
    }
    </style>
</head>

<body>
    <!--==================Sidebar Import Start=======================-->


    <?php include "sidebar.php"; ?>


    <!--==================Header-topbar Import Start=======================-->

    <?php include "header-topbar.php"; ?>
    <!--==================Header-topbar Import End=======================-->

    <!--==================Sidebar Import End=======================-->



    <main id="main" class="main">





        <div class="pagetitle">
            <h1>Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->



        <section class="main-section">
            <div class="row">
                <!-- announcement view -->
                <div class="col-xxl-4 col-lg-6 col-md-12">
                    <div class="announcements-area">
                        <div class="announcements-content">
                            <div class="announcements-heading">
                                <h2>Announcements</h2>
                                <div class="btn-area">
                                    <button type="button" class="announcements-modal" data-bs-toggle="modal"
                                        data-bs-target="#staticBackdrop">
                                        View All...
                                    </button>
                                </div>
                            </div>
                            <div class="announcement-boxs" id="dashboard_announcement_view">
                                <!-- using load_dashboard_announcement fun to load all anouncement -->
                            </div>
                        </div>
                    </div>

                    <div class="team-info-area">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="team-info-area-box">
                                    <div class="circle-area">
                                        <span>10</span>
                                    </div>
                                    <div class="team-info-area-content">Designer Team</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="team-info-area-box">
                                    <div class="circle-area">
                                        <span>10</span>
                                    </div>
                                    <div class="team-info-area-content">Designer Team</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="team-info-area-box">
                                    <div class="circle-area">
                                        <span>10</span>
                                    </div>
                                    <div class="team-info-area-content">Designer Team</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- announcement view End -->

                <!--Meeting Schedule -->

                <div class="col-xxl-4 col-lg-6 col-md-12">
                    <div class="meeting-area">
                        <div class="heading-area-report">
                            <div class="heading-box">
                                <h2 class="total-income-heading">Meeting Schedule</h2>
                            </div>
                        </div>

                        <div class="meeting-table">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Meeting</th>
                                            <th>Link</th>
                                            <th>Type</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                $today_date = date("Y-m-d");
                $sql1 = "SELECT meeting_data_table.*, meeting_type_data_table.meeting_type_name, DATE_FORMAT(meeting_data_table.meeting_time, '%h:%i %p') as meeting_time_formatted FROM meeting_data_table JOIN meeting_type_data_table ON meeting_data_table.meeting_type_id = meeting_type_data_table.meeting_type_table_id WHERE meeting_date = '$today_date'";
                $result1 = mysqli_query($conn, $sql1);
                if (mysqli_num_rows($result1) > 0) {
                    while ($row1 = mysqli_fetch_assoc($result1)) { ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="">
                                                        <p class="fw-bold mb-1 fs text-truncate"
                                                            style="max-width: 120px;">
                                                            <?php echo $row1["meeting_title"]; ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="meeting-link-icon">
                                                    <a class='' target="_blank"
                                                        href='<?php echo $row1['meeting_url']; ?>'><i
                                                            class="uil uil-link"></i></a>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-muted mb-0 fs"> <?php echo $row1["meeting_type_name"]; ?>
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-muted mb-0 fs"><?php echo $row1["meeting_date"]; ?></p>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge rounded-pill badge-yellow d-inline"><?php echo $row1["meeting_time_formatted"]; ?></span>
                                            </td>
                                        </tr>
                                        <?php
                    }
                } else {
                ?>
                                        <tr>
                                            <td>No Record Found</td>
                                            <td>No Record Found</td>
                                            <td>No Record Found</td>
                                            <td>No Record Found</td>
                                        </tr>
                                        <?php
                }
                ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
                <!--Meeting Schedule End -->


                <!--Expiring Domains -->


                <div class="col-xxl-4 col-lg-6 col-md-12">
                    <div class="Domain-area">
                        <div class="heading-area-report">
                            <div class="heading-box">
                                <h2 class="total-income-heading">Expiring Domains</h2>
                            </div>
                        </div>

                        <div class="Domain-table">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Domain</th>

                                            <th>Provider</th>
                                            <th>Day Left</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
       include "connection.php";

       $sql = "
SELECT * 
FROM domain_data_table 
JOIN lead_project_data_table 
    ON domain_data_table.domain_project_id = lead_project_data_table.lead_project_table_id 
JOIN domain_names_data_table 
    ON domain_data_table.domain_provider_id = domain_names_data_table.domain_name_id 
JOIN domain_hosting 
    ON domain_data_table.domain_and_hosting = domain_hosting.domain_hosting_id 
";

       $result = mysqli_query($conn, $sql);

       if (mysqli_num_rows($result) > 0) {
           while ($row = mysqli_fetch_array($result)) {
               $expiryDate = new DateTime($row["expiry_date"]);
               $today = new DateTime("now");

               // Only display if the expiry date is in the future
               if ($expiryDate > $today) {

                   // Adding a day to the expiry date to ensure accurate calculation
                   $interval = $today->diff($expiryDate->modify("+1 day"));
                   $daysRemaining = $interval->days;

                   $id_secure = $row["domain_id"];
                   $id_secure_url = urlencode($id_secure);
                   $id_secure_code = base64_encode($id_secure_url);
                   ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="">
                                                        <p class="fw-bold mb-1 fs text-truncate"
                                                            style="max-width: 120px;">
                                                            <?php echo $row["domain_name"]; ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>


                                            <td>
                                                <p class="text-muted mb-0 fs">
                                                    <?php echo $row["domain_provider_name"]; ?>
                                                </p>
                                            </td>
                                            <td>
                                                <p class=" mb-0 fs text-red"><?php echo $daysRemaining; ?>
                                                    Days Left
                                                </p>
                                            </td>

                                        </tr>




                                        <?php
               }
           }
       } else {
           echo "No records found.";
       }
       ?>


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Expiring Domains End -->


                <!--Generate Leads -->
                <div class="col-xxl-3 col-lg-6 col-md-12">
                    <div class="leads-generate">

                        <h2>Generate Leads</h2>

                        <div class="d-flex align-items-center">
                            <div class="leads-content">

                                <p>Monthly Report</p>
                                <h5>4,230 <span><i class="fa-solid fa-arrow-up-long"></i> 12.8%</span></h5>

                            </div>

                            <div class="chart-area">
                                <div id="piechart" style="height: 150px; width: 150px"></div>
                                <div class="content-pie-chart"><span>50%</span></div>
                            </div>
                        </div>



                    </div>
                </div>

                <!--Generate Leads End -->

                <!--Recents Leads -->
                <div class="col-xxl-5 col-lg-6 col-md-12">
                    <div class="recents-leads-area">
                        <h2>Recent Leads</h2>

                        <div class="recents-table-area">
                            <div class="table-responsive">
                                <?php
         include "connection.php";
         $sql = "SELECT * FROM lead_project_data_table 
                               JOIN lead_by_data_table ON lead_project_data_table.lead_project_lead_by_id = lead_by_data_table.lead_by_id 
                               JOIN lead_status_data_table ON lead_project_data_table.lead_project_lead_status_id = lead_status_data_table.lead_status_id 
                               JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id 
                               WHERE lead_project_user_status = 1
                               ORDER BY lead_project_followup_date DESC
                               LIMIT 5";
         $result = mysqli_query($conn, $sql);
         if (mysqli_num_rows($result) > 0) { ?>

                                <table class="table align-middle mb-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Lead Name</th>
                                            <th>Client Name</th>
                                            <th>Phone No.</th>
                                            <th>Location</th>
                                            <th>Lead By</th>
                                            <th>Lead Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_array($result)) {

$id_secure = $row["lead_project_table_id"];
$id_secure_url = urlencode($id_secure);
$id_secure_code = base64_encode($id_secure_url);
?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">

                                                    <div class="">
                                                        <p class="fw-bold mb-1 fs text-truncate"
                                                            style="max-width: 100px;">
                                                            <?php echo $row["lead_project_name"]; ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="fw-normal mb-1 fs" style="max-width: 100px;">
                                                    <?php echo $row["client_name"]; ?></p>

                                            </td>
                                            <td>
                                                <p class="text-muted mb-0 fs">
                                                    <?php echo $row["lead_project_phone_no"]; ?>
                                                </p>
                                            </td>

                                            <td>
                                                <p class="text-muted mb-0 fs">
                                                    <?php echo $row["lead_project_location"]; ?>
                                                </p>
                                            </td>


                                            <td>
                                                <p class="text-muted mb-0 fs"><?php echo $row["lead_by"]; ?></p>
                                            </td>

                                            <td> <span
                                                    class="badge badge-green fs rounded-pill d-inline"><?php echo $row["lead_status"]; ?>
                                                </span></td>
                                        </tr>




                                        <?php
           } ?>
                                    </tbody>
                                </table>
                                <?php } else {echo "No records found.";}

                                
         ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Recents Leads End -->


                <!--Projects Leads -->
                <div class="col-xxl-4 col-lg-6 col-md-12">
                    <div class="recents-leads-area">
                        <h2>Projects</h2>

                        <div class="recents-table-area">

                            <div class="table-responsive">
                                <?php  include "connection.php";

         $sql = "SELECT lead_project_data_table.*, client_data_table.client_name, lead_status_data_table.lead_status 
                                FROM lead_project_data_table 
                                JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id
                                JOIN lead_status_data_table ON lead_status_data_table.lead_status_id = lead_project_data_table.lead_project_lead_status_id 
                                WHERE lead_status_data_table.lead_status_id = 3
                                ORDER BY timestamp DESC
                                LIMIT 5";

         $result = mysqli_query($conn, $sql);
         if (!$result) {
             die("Query failed: " . mysqli_error($conn));
         }

         if (mysqli_num_rows($result) > 0) { ?>
                                <table class="table align-middle mb-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Project Name</th>
                                            <th>Client Name</th>
                                            <th>Budget</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($result)) {
               $id_secure = urlencode(
                   base64_encode($row["lead_project_table_id"])
               ); ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">

                                                    <div class="">
                                                        <p class="fw-bold mb-1 fs text-truncate"
                                                            style="max-width: 100px;">
                                                            <?php echo $row["lead_project_name"]; ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="fw-normal mb-1 fs" style="max-width: 100px;">
                                                    <?php echo $row["client_name"]; ?></p>

                                            </td>


                                            <td>
                                                <p class="text-muted mb-0 fs">
                                                    $<?php echo $row["lead_project_deal_amount"]; ?></p>
                                            </td>


                                            <td>
                                                <p class="text-muted mb-0 fs">
                                                    <?php echo $row["lead_project_deadline_date"]; ?></p>
                                            </td>

                                            <td> <span class="badge badge-red fs rounded-pill d-inline">In
                                                    Progress</span>
                                            </td>
                                        </tr>




                                        <?php
           } ?>
                                    </tbody>
                                </table>
                                <?php } else {echo "No projects found.";}

// Close connection
mysqli_close($conn);
?>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Projects Leads End -->


                <!--Deposit and Withdraw -->

                <div class="col-xxl-6 col-lg-6 col-md-12">
                    <div class="payment-history-box">
                        <div class="deposit-payemt">
                            <div class="heading-area-payment">
                                <h2>Deposit</h2>
                                <!-- <a href="" class="history-btn">View All</a> -->
                            </div>
                            <?php
        include "connection.php";
        $sql = "SELECT * FROM  expense_details_data_table 
                               JOIN expense_mode_data_table ON expense_details_data_table.exp_mode_id = expense_mode_data_table.exp_mode_id 
                               JOIN expense_ref_source_data_table ON expense_details_data_table.exp_ref_source_id = expense_ref_source_data_table.exp_ref_source_id 
                               JOIN expense_type_data_table ON expense_details_data_table.exp_type_id = expense_type_data_table.exp_type_id 
                               JOIN exp_source_type_data_table ON expense_details_data_table.exp_source_type_id = exp_source_type_data_table.exp_source_type_id  
                               WHERE expense_details_data_table.exp_pay_type = 'credit'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) { ?>
                            <?php while ($row = mysqli_fetch_array($result)) {

            $id_secure = $row["exp_details_id"];
            $id_secure_url = urlencode($id_secure);
            $id_secure_code = base64_encode($id_secure_url);
            ?>

                            <div class="history-area">
                                <div class="bank-box mb-4">
                                    <div class="bank-img">
                                        <img src="images/bank-img/bank.png" alt="">
                                        <div class="bank-box-content">
                                            <h4><?php echo $row["source_names"]; ?></h4>
                                            <p><?php echo $row["ref_source_names"]; ?></p>
                                        </div>
                                    </div>

                                    <div class="bank-amount-in">
                                        <span>+₹<?php echo $row["exp_paid_amount"]; ?></span>
                                    </div>
                                </div>



                            </div>
                            <?php
        } ?>
                            <?php } else {echo "No records found.";}
        ?>


                        </div>
                        <div class="withdraw-payemt">
                            <div class="heading-area-payment">
                                <h2>Withdraw</h2>
                                <!-- <a href="" class="history-btn">View All</a> -->
                            </div>

                            <?php
        include "connection.php";
        $sql = "SELECT * FROM  expense_details_data_table 
                               JOIN expense_mode_data_table ON expense_details_data_table.exp_mode_id = expense_mode_data_table.exp_mode_id 
                               JOIN expense_ref_source_data_table ON expense_details_data_table.exp_ref_source_id = expense_ref_source_data_table.exp_ref_source_id 
                               JOIN expense_type_data_table ON expense_details_data_table.exp_type_id = expense_type_data_table.exp_type_id 
                               JOIN exp_source_type_data_table ON expense_details_data_table.exp_source_type_id = exp_source_type_data_table.exp_source_type_id  
                               WHERE expense_details_data_table.exp_pay_type = 'debit'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) { ?>
                            <?php while ($row = mysqli_fetch_array($result)) {

            $id_secure = $row["exp_details_id"];
            $id_secure_url = urlencode($id_secure);
            $id_secure_code = base64_encode($id_secure_url);
            ?>


                            <div class="history-area">
                                <div class="bank-box mb-4">
                                    <div class="bank-img">
                                        <img src="images/bank-img/bank.png" alt="">
                                        <div class="bank-box-content">
                                            <h4><?php echo $row["source_names"]; ?></h4>
                                            <p><?php echo $row["ref_source_names"]; ?></p>
                                        </div>
                                    </div>

                                    <div class="bank-amount-out">
                                        <span>-₹<?php echo $row["exp_paid_amount"]; ?></span>
                                    </div>
                                </div>
                            </div>

                            <?php
        } ?>
                            <?php } else {echo "No records found.";}
        ?>


                        </div>

                    </div>
                </div>
                <!--Deposit and Withdraw End -->


                <!--Invoice Table Start -->



                <div class="col-xxl-6 col-lg-6 col-md-12">
                    <div class="recents-leads-area">
                        <h2>Invoice's List</h2>

                        <div class="recents-table-area">
                            <div class="table-responsive">
                                <?php
         include "connection.php";
         $sql = "SELECT * FROM invoice_data_table 
                                JOIN client_data_table ON invoice_data_table.invoice_client_id = client_data_table.client_id 
                                JOIN lead_project_data_table ON invoice_data_table.invoice_project_name_id = lead_project_data_table.lead_project_table_id";
         $result = mysqli_query($conn, $sql);
         if (mysqli_num_rows($result) > 0) { ?>

                                <table class="table align-middle mb-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Invoice No</th>
                                            <th>Client Name</th>
                                            <th>Project Name</th>
                                            <th>Date Issued</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_array($result)) {

$id_secure = $row["invoice_id"];
$id_secure_url = urlencode($id_secure);
$id_secure_code = base64_encode($id_secure_url);
?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">

                                                    <div class="">
                                                        <p class="fw-bold mb-1 fs text-truncate"
                                                            style="max-width: 100px;">
                                                            <?php echo $row["invoice_no"]; ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="fw-normal mb-1 fs" style="max-width: 100px;">
                                                    <?php echo $row["client_name"]; ?></p>

                                            </td>
                                            <td>
                                                <p class="text-muted mb-0 fs">
                                                    <?php echo $row["lead_project_name"]; ?>
                                                </p>
                                            </td>

                                            <td>
                                                <p class="text-muted mb-0 fs">
                                                    <?php echo $row["date_issued"]; ?>
                                                </p>
                                            </td>


                                            <td>
                                                <div class="action-eye">
                                                    <a href="print.php?id=<?php echo $id_secure_code; ?>"><i
                                                            class="uil uil-print" data-mdb-ripple-init
                                                            data-mdb-tooltip-init data-mdb-placement="top"
                                                            title="Print"></i></a>

                                                    <a class=""
                                                        href="edit-invoice.php?id=<?php echo $id_secure_code; ?>"><i
                                                            class="uil uil-pen" data-mdb-ripple-init
                                                            data-mdb-tooltip-init data-mdb-placement="top"
                                                            title="Edit"></i></a>

                                                    <a class="invoice_details_data_table_id "
                                                        data-invoice_details_data_table_id="<?php echo $row[
                  "invoice_id"
              ]; ?>" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#view_invoice_details_modal"
                                                        data-mdb-tooltip-init data-mdb-placement="top" title="View">
                                                        <i class="uil uil-eye"></i></a>



                                                </div>
                                            </td>
                                            <?php
           } ?>

                                    </tbody>
                                </table>
                                <?php } else {echo "No records found.";}
         ?>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Invoice Table End -->

            </div>
        </section>


        <section class="transaction-payment-area">
            <div class="row">


                <?php
     include "connection.php";

     // Function to get the last six months' data
     function getLastSixMonthsData($conn)
     {
         $debitData = [];
         $creditData = [];
         for ($i = 11; $i >= 0; $i--) {
             $date = new DateTime();
             $date->modify("-$i month");
             $month = $date->format("Y-m");

             // Fetch debit amount
             $sqlDebit = "SELECT SUM(exp_paid_amount) as total FROM expense_details_data_table 
                            WHERE exp_pay_type = 'debit' AND DATE_FORMAT(exp_date, '%Y-%m') = '$month'";
             $resultDebit = mysqli_query($conn, $sqlDebit);
             $rowDebit = mysqli_fetch_assoc($resultDebit);
             $debitData[] = $rowDebit["total"] ? $rowDebit["total"] : 0;

             // Fetch credit amount
             $sqlCredit = "SELECT SUM(exp_paid_amount) as total FROM expense_details_data_table 
                            WHERE exp_pay_type = 'credit' AND DATE_FORMAT(exp_date, '%Y-%m') = '$month'";
             $resultCredit = mysqli_query($conn, $sqlCredit);
             $rowCredit = mysqli_fetch_assoc($resultCredit);
             $creditData[] = $rowCredit["total"] ? $rowCredit["total"] : 0;
         }
         return [$debitData, $creditData];
     }

     list($debitData, $creditData) = getLastSixMonthsData($conn);
     ?>

                <div class="col-md-12">
                    <div class="total-icome-chart-area">
                        <h2 class="total-icome-heading">Total Income</h2>
                        <p>Monthly Report Overview</p>
                        <div class="total-chart-area">
                            <canvas id="myChart" height="100"></canvas>
                        </div>
                    </div>
                </div>




            </div>
        </section>






















    </main>

    <div class="modal fade modal-lg" id="view_invoice_details_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Invoice Details</h5>
                    <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="invoice_details_modal_id">
                    <!-- using ajax-data.php -->
                </div>

            </div>
        </div>
    </div>

    <!-- Announcements Modal -->
    <div class="modal fade modal-dialog-scrollable" id="staticBackdrop" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content announcement-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">
                        Announcements
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" id="view_all_announcement_div">
                    <!-- using load_all_announcement fun to load all anouncement -->
                </div>

                <div class="modal-footer">
                    <form id="announcement_form_id" class="announcement-message">
                        <textarea class="form-control" name="announcement" id="exampleFormControlTextarea1"
                            placeholder="Message" rows="4"></textarea>
                    </form>
                    <button type="button" id="announcement_send_btn" class="announcement-message-btn">Send</button>
                </div>

            </div>
        </div>
    </div>
    <!-- End Announcements Modal -->



    <!-- View Staff Details Modal -->

    <div class="modal fade modal-lg" id="view_staff_details_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Staff Details</h5>
                    <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="staff_details_modal_id">
                    <!-- using ajax.php -->
                </div>

            </div>
        </div>
    </div>


    <!-- update staff details Modal -->

    <div class="modal fade modal-lg" id="update_view_staff_details_modal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Staff Details</h5>
                    <button type="button" id="close_update_staff_details_form_btn" class="btn-close"
                        data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="row g-3 form-inner" id="update_staff_details_form_id">
                        <!-- using ajax.php -->

                    </form>
                </div>

            </div>
        </div>
    </div>



    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <script src="https://cdn.datatables.net/2.0.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.2/js/dataTables.bootstrap5.js"></script>
    <script src="css/main.js"></script>
    <script src="css/ajax_function.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.umd.min.js">
    </script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>



    <?php
  $lead_data_array = [];

  $count = 0;

  $sql2 = "SELECT lead_by_id,lead_by,colour_code FROM lead_by_data_table";
  $result2 = mysqli_query($conn, $sql2);
  if (mysqli_num_rows($result2) > 0) {
      while ($row2 = mysqli_fetch_array($result2)) {
          $lead_by_id = $row2["lead_by_id"];

          $sql3 = "SELECT COUNT(lead_project_lead_by_id) AS total_lead_count FROM lead_project_data_table WHERE lead_project_lead_by_id = '$lead_by_id'";
          $result3 = mysqli_query($conn, $sql3);
          if (mysqli_num_rows($result3) > 0) {
              $row3 = mysqli_fetch_assoc($result3);
              $total_lead_count = $row3["total_lead_count"];
          }
          $lead_data_array[$count]["y"] = $total_lead_count;
          $lead_data_array[$count]["name"] = $row2["lead_by"];
          $lead_data_array[$count]["color"] = $row2["colour_code"];
          $count = $count + 1;
      }
  }
  ?>




    <script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
    </script>

    <script>
    import {
        Modal,
        Ripple,
        initMDB
    } from "mdb-ui-kit";

    initMDB({
        Modal,
        Ripple
    });
    </script>


    <script>
    // ----------------------------------------- load dashboard announcement view ----------------------------------------------
    function load_dashboard_announcement() {
        $.ajax({
            url: "ajax.php?type=load_dashboard_announcement",
            type: "POST",
            success: function(data) {
                $("#dashboard_announcement_view").html(data);
            }
        });
    }
    load_dashboard_announcement();
    </script>

    <script>
    function getLastSixMonthsLabels() {
        const months = [];
        const today = new Date();
        for (let i = 11; i >= 0; i--) {
            const date = new Date(today.getFullYear(), today.getMonth() - i, 1);
            const monthName = date.toLocaleString('default', {
                month: 'long'
            });
            months.push(monthName);
        }
        return months;
    }

    window.onload = function() {
        // Bar chart
        const labels = getLastSixMonthsLabels();
        const debitData = <?php echo json_encode($debitData); ?>;
        const creditData = <?php echo json_encode($creditData); ?>;

        const data = {
            labels: labels,
            datasets: [{
                    label: 'Debit',
                    data: debitData,
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderColor: 'rgb(255, 99, 132)',
                    borderWidth: 1
                },
                {
                    label: 'Credit',
                    data: creditData,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgb(75, 192, 192)',
                    borderWidth: 1
                }
            ]
        };

        const config = {
            type: 'bar',
            data: data,
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 300000,
                        ticks: {
                            stepSize: 20000,
                            callback: function(value) {
                                return value;
                            }
                        },
                        title: {
                            display: true,
                            text: '(in 000\'s)',
                            font: {
                                size: 14
                            }
                        }
                    }
                }
            },
        };

        const ctx = document.getElementById('myChart').getContext('2d');
        new Chart(ctx, config);

        // Pie chart here =================================
        var chart = new CanvasJS.Chart("piechart", {
            animationEnabled: true,
            data: [{
                type: "doughnut",
                innerRadius: "80%",
                startAngle: 90,
                dataPoints: [{
                        y: 450,
                        name: "Social Media",
                        color: "#FF5733"
                    },
                    {
                        y: 200,
                        name: "Meeting",
                        color: "#3498DB"
                    },
                    {
                        y: 800,
                        name: "Bidding",
                        color: "#27AE60"
                    },
                    {
                        y: 300,
                        name: "Calls",
                        color: "#F39C12"
                    }
                ]
            }],
            options: {
                dataLabels: {
                    enabled: true,
                    fontFamily: "Arial, sans-serif",
                    fontStyle: "normal",
                    fontColor: "#333",
                    fontSize: 14,
                    formatter: function(e) {
                        return e.dataPoint.name;
                    }
                }
            }
        });

        chart.render();
    }
    </script>









</body>

</html>