<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
    {
    header("Location: login.php");
    exit();
    }
include ("connection.php");

$staff_login_id = $_SESSION["staff_login_id"];
// Mark all unread notifications as read
$update_query = "UPDATE notification_data_table SET is_read = TRUE WHERE FIND_IN_SET('$staff_login_id', staff_member_ids) AND is_read = FALSE";
mysqli_query($conn, $update_query);


$query = "SELECT * FROM notification_data_table WHERE FIND_IN_SET('$staff_login_id', staff_member_ids)";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Notification</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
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
        .btn-class {
            display: flex;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        li.photo-button {
            background: #19aeff;
            border-radius: 5px;
            margin-bottom: 7px;
            width: 180px;
            padding: 2px;
        }

        li.photo-button a {
            color: #fff;
        }

        button.tooltip-btn {
            background-color: #19aeff;
            border: none;
            padding: 10px;
            border-radius: 5px;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.6px;
        }

        button.tooltip-btn a {
            color: #fff;
        }
    </style>
</head>

<body>
    <!--==================Sidebar Import Start=======================-->
    <?php include ('sidebar.php'); ?>
    <!--==================Sidebar Import End=======================-->

     <!--==================Header-topbar Import Start=======================-->
     <?php include ('header-topbar.php'); ?>
        <!--==================Header-topbar Import End=======================-->

    <main id="main" class="main">
       
        <div class="pagetitle">
            <h1>View Notification</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">View Notification</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->

        <!-- End Page Title -->
        <section class="tf-notification-area">
        <div class="row">
        <div class="col-md-12">
          <div class="main-table">
        <div class="btn-class">
              <h2 class="table-heading">Notifications List</h2>
              <div class="add-domain-btn">
                <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                  data-mdb-placement="top" title="Add new Notification">
                  <a href="add-new-notification.php"><i class="fa-solid fa-plus"></i> Add New Notification</a>
                </button>
              </div>


            </div>
            <?php
            $query = "SELECT * FROM notification_data_table WHERE FIND_IN_SET('$staff_login_id', staff_member_ids)";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result))
                {
                $attachments = explode(",", $row['attachments']);
                ?>
                <li class="notification-item">
                    <i class="bi bi-check-circle text-success"></i>
                    <div>
                        <h4>Title :- <?php echo htmlspecialchars($row['notification_title']); ?></h4>
                        <p>Message :- <?php echo nl2br(htmlspecialchars($row['notification_message'])); ?></p>
                        <?php if (!empty($attachments[0])): ?>
                            <p>Attachments:-</p>
                            <ul>
                                <?php foreach ($attachments as $attachment): ?>
                                    <li class="photo-button"><a href="<?php echo htmlspecialchars($attachment); ?>"
                                            target="_blank"><i class="uil uil-paperclip"></i>View Attachment </a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <p><?php echo date("F j, Y, g:i a", strtotime($row['created_at'])); ?></p>
                    </div>
                </li>
            <?php } ?>
            </div>
            </div>
            </div>
        </section>


    </main>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <!-- MDB -->
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js"></script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
</body>

</html>