<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
    exit();
}
include("connection.php");

$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notification_title = mysqli_real_escape_string($conn, $_POST['notification_title']);
    $notification_message = mysqli_real_escape_string($conn, $_POST['notification_message']);
    
    $attachments = [];
    $upload_dir = "files/notification/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    foreach ($_FILES['notification_attachments']['name'] as $key => $file_name) {
        $file_tmp_name = $_FILES['notification_attachments']['tmp_name'][$key];
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_file_name = uniqid() . '.' . $file_extension;
        $file_path = $upload_dir . $new_file_name;
        if (move_uploaded_file($file_tmp_name, $file_path)) {
            $attachments[] = $file_path;
        }
    }

    $staff_member_ids = $_POST['notification_staff_member_id'];
    foreach ($staff_member_ids as $staff_member_id) {
        $attachments_str = implode(",", $attachments); // Convert attachments array to comma-separated string

        $query = "INSERT INTO notification_data_table (notification_title, notification_message, staff_member_ids, attachments, created_at, is_read) 
          VALUES ('$notification_title', '$notification_message', '$staff_member_id', '$attachments_str', NOW(), FALSE)";
        if (mysqli_query($conn, $query)) {
            $success = true;
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add New Notification</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <!-- MDB -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/responsive.css" />
  <!--============= Icon Link========= -->
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
  <script src="https://kit.fontawesome.com/348356cdb0.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!--============= Icon Link========= -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet" />
</head>
 <!--==================Sidebar Import Start=======================-->


 <?php

include('sidebar.php')


?>




<!--==================Sidebar Import End=======================-->


<main id="main" class="main">


  <!--==================Header-topbar Import Start=======================-->

  <?php

  include('header-topbar.php')


  ?>
  <!--==================Header-topbar Import End=======================-->

  <div class="pagetitle">
    <h1>Add New Notification</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Add New Notification</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->

    <section class="lead-form-area">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <?php if ($success): ?>
            <div class="alert alert-success" role="alert">
              New notification added successfully.
            </div>
            <script>
              setTimeout(function() {
                window.location.href = 'notification.php';
              }, 1000);
            </script>
          <?php endif; ?>

          <form class="row g-3 form-inner" action="add-new-notification.php" method="POST" enctype="multipart/form-data">
            <div class="col-md-12">
              <div class="form-outline">
                <input type="text" name="notification_title" class="form-control" required />
                <label for="notification_title" class="form-label">Notification Title</label>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-outline">
                <textarea name="notification_message" class="form-control" rows="4" required></textarea>
                <label for="notification_message" class="form-label">Notification Message</label>
              </div>
            </div>

            <div class="col-md-12">
              <label class="form-label">Select Staff Members</label>
              <select class="form-select" name="notification_staff_member_id[]" multiple required>
                <?php
                $query = "SELECT staff_login_id, staff_login_email FROM staff_login_data_table";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                  echo '<option value="' . $row['staff_login_id'] . '">' . $row['staff_login_email'] . '</option>';
                }
                ?>
              </select>
            </div>

            <div class="col-md-12">
              <label class="form-label">Attachments</label>
              <input type="file" name="notification_attachments[]" class="form-control" multiple />
            </div>

            <div class="col-12">
              <button class="btn btn-primary w-100" name="savebtn" type="submit">Add Notification</button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
</body>
</html>