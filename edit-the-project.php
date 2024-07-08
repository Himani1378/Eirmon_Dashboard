<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
  header("Location: login.php");
}
include("connection.php");



if (isset($_POST['submit-btn'])) {
  $lead_project_table_id = $_POST['lead_project_table_id'];
  $lead_project_description = mysqli_real_escape_string($conn, $_POST['lead_project_description']);
  $lead_project_deal_amount = $_POST['lead_project_deal_amount'];
  $lead_project_amount_recieved = $_POST['lead_project_amount_recieved'];
  $lead_project_start_date = $_POST['lead_project_start_date'];
  $lead_project_deadline_date = $_POST['lead_project_deadline_date'];

  // Ensure that deal amount and received amount are numeric
  $lead_project_deal_amount = (float)$lead_project_deal_amount;
  $lead_project_amount_recieved = (float)$lead_project_amount_recieved;
  $lead_project_amount_pending = $lead_project_deal_amount - $lead_project_amount_recieved; // Calculate pending amount

  // Update query
  $sql = "UPDATE lead_project_data_table SET 
          lead_project_description = '$lead_project_description', 
          lead_project_deal_amount = '$lead_project_deal_amount', 
          lead_project_amount_recieved = '$lead_project_amount_recieved', 
          lead_project_amount_pending = '$lead_project_amount_pending', 
          lead_project_start_date = '$lead_project_start_date', 
          lead_project_deadline_date = '$lead_project_deadline_date' 
          WHERE lead_project_table_id = '$lead_project_table_id'";

  $result = mysqli_query($conn, $sql);

  if ($result) {
    // Handle attached files
    if (!empty($_FILES['lead_project_attached_files']['name'][0])) {
      $file_names = $_FILES['lead_project_attached_files']['name'];
      $file_tmp_names = $_FILES['lead_project_attached_files']['tmp_name'];

      $folder = "files/project/" . $lead_project_table_id . "/";
      if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
      }

      for ($i = 0; $i < count($file_names); $i++) {
        $file_name = $file_names[$i];
        $file_tmp_name = $file_tmp_names[$i];
        $extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_file_name = basename($file_name, ".$extension") . "_" . rand() . ".$extension";
        $path = $folder . $new_file_name;

        $sql2 = "INSERT INTO project_attachments_data (project_attachments_lead_project_table_id, project_attachments_path) VALUES ('$lead_project_table_id', '$path')";
        if (mysqli_query($conn, $sql2)) {
          move_uploaded_file($file_tmp_name, $path);
        }
      }
    }

    // Handle project logo
    if (isset($_FILES['lead_project_logo']) && $_FILES['lead_project_logo']['error'] == 0) {
      $lead_project_logo_old = $_POST['lead_project_logo_old'];
      $folder1 = "files/project_logo_img/" . $lead_project_table_id . "/";
      if (!file_exists($folder1)) {
        mkdir($folder1, 0777, true);
      }

      $image1 = $_FILES['lead_project_logo']['name'];
      $target1 = $folder1 . basename($image1);

      // Delete old logo if exists
      if (!empty($lead_project_logo_old)) {
        unlink($folder1 . $lead_project_logo_old);
      }

      $sql3 = "UPDATE lead_project_data_table SET lead_project_logo = '$image1' WHERE lead_project_table_id = '$lead_project_table_id'";
      if (mysqli_query($conn, $sql3)) {
        move_uploaded_file($_FILES['lead_project_logo']['tmp_name'], $target1);
      }
    }

    // Redirect to view project
    header("Location: view-project.php");
    exit();
  } else {
    die("Update query failed: " . mysqli_error($conn));
  }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit The Project</title>

  <!-- MDB -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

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
  <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet" />

  <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.css" integrity="sha512-0nkKORjFgcyxv3HbE4rzFUlENUMNqic/EzDIeYCgsKa/nwqr2B91Vu/tNAu4Q0cBuG4Xe/D1f/freEci/7GDRA==" crossorigin="anonymous" referrerpolicy="no-referrer" />">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>

<body>

  <!--==================Sidebar Import Start=======================-->


  <?php

  include('sidebar.php');


  ?>




  <!--==================Sidebar Import End=======================-->

  
    <!--==================Header-topbar Import Start=======================-->

    <?php

    include('header-topbar.php');


    ?>
    <!--==================Header-topbar Import End=======================-->


  <main id="main" class="main">




    <div class="pagetitle">
      <h1>Edit The Project</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Edit Project</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->

    <section class="project-new-area">
      <?php

      if (isset($_GET["id"])) {
        $lead_project_table_id = mysqli_real_escape_string($conn, $_GET["id"]);
        $id_decode_url = urldecode($lead_project_table_id);
        $id_secure_decode = base64_decode($id_decode_url);

        // Check if $id_secure_decode is not empty and is numeric

        $sql = "SELECT * FROM lead_project_data_table JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id WHERE lead_project_table_id = {$id_secure_decode}";
        $result = mysqli_query($conn, $sql) or die('query not run');


        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_array($result)) {

      ?>
            <form class="row g-3 needs-validation" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
              <div class="col-md-12">
                <input type="hidden" name="lead_project_table_id" class="form-control" id="validationDefault01" required value="<?php echo $row['lead_project_table_id']; ?>" />
                <label class="form-label">Project Title</label>
                <input type="text" class="form-control" name="lead_project_name" required value="<?php echo $row['lead_project_name']; ?>" readonly />
              </div>

              <div class="col-md-12">
                <label class="form-label">Project Description</label>
                <textarea class="form-control" rows="4" name="lead_project_description"><?php echo $row['lead_project_description']; ?></textarea>

              </div>

              <div class="col-md-6">
                <label class="form-label">Client Name</label>
                <input type="text" class="form-control" name="lead_project_client_name" required value="<?php echo $row['client_name']; ?>" readonly>
              </div>


              <div class="col-md-6">
                <label class="form-label">Budget</label>
                <div class="input-group">
                  <span class="input-group-text rounded-0"> $ </span>
                  <input type="number" class="form-control" name="lead_project_deal_amount" id="lead_project_deal_amount" required value="<?php echo $row['lead_project_deal_amount']; ?>">
                </div>
              </div>


              <div class="col-md-6">
                <label class="form-label">Amount Recieved</label>
                <div class="input-group">
                  <span class="input-group-text rounded-0"> $ </span>
                  <input type="text" class="form-control" name="lead_project_amount_recieved" id="lead_project_amount_recieved" required value="<?php echo $row['lead_project_amount_recieved']; ?>">
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Amount Pending</label>
                <div class="input-group">
                  <span class="input-group-text rounded-0"> $ </span>
                  <input type="text" class="form-control" name="lead_project_amount_pending" id="lead_project_amount_pending" required value="<?php echo $row['lead_project_amount_pending']; ?>" readonly>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Project Starting Date</label>
                <div class="input-group">
                  <span class="input-group-text rounded-0"> <i class="uil uil-calender"></i></span>
                  <input type="date" class="form-control" name="lead_project_start_date" required value="<?php echo $row['lead_project_start_date']; ?>">
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Project Deadline</label>
                <div class="input-group">
                  <span class="input-group-text rounded-0"> <i class="uil uil-calender"></i> </span>
                  <input type="date" class="form-control" name="lead_project_deadline_date" required value="<?php echo $row['lead_project_deadline_date']; ?>">
                </div>
              </div>



              <!-- <div class="col-md-12">
          <label class="form-label">Project Preview Images</label>
          <div class="file-upload" id="preview-images">
            <span class="text-muted">Drop Files Here Or Click To Upload</span>
            <input type="file" name="lead_project_preview_image[]" class="form-control" multiple>
          </div>
        </div> -->


              <div class="col-md-12">
                <label class="form-label">Attached Files</label>
                <div class="file-upload">
                  <span class="text-muted">Drop Files Here Or Click To Upload</span>
                  <input type="file" name="lead_project_attached_files[]" class="form-control" multiple>
                </div>
              </div>


              <div class="col-md-12">
                <label class="form-label">Project Logo</label>
                <div class="file-upload">
                  <span class="text-muted">Drop Image Here Or Click To Upload</span>
                  <img src="images/project-img.jpg" class="rounded-1" alt=" project">
                  <input type="hidden" name="lead_project_logo_old" value="<?php echo $row['lead_project_logo']; ?>" />
                  <input type="file" name="lead_project_logo" class="form-control">
                </div>
              </div>

              <div class="col-md-12">
                <button type="submit" name="submit-btn" class="main-btn-primary">Submit Project</button>
              </div>

            </form>

      <?php
          }
        }
      }
      ?>
    </section>
  </main>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
  </script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js" integrity="sha512-rMGGF4wg1R73ehtnxXBt5mbUfN9JUJwbk21KMlnLZDJh7BkPmeovBuddZCENJddHYYMkCh9hPFnPmS9sspki8g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script>
    // Function to calculate pending amount
    function calculatePendingAmount() {
      var dealAmount = parseFloat(document.getElementById('lead_project_deal_amount').value);
      var amountReceived = parseFloat(document.getElementById('lead_project_amount_recieved').value);

      // Calculate pending amount
      var pendingAmount = dealAmount - amountReceived;

      // Display pending amount
      document.getElementById('lead_project_amount_pending').value = pendingAmount.toFixed(2);
    }

    // Attach the function to input change events
    document.getElementById('lead_project_deal_amount').addEventListener('input', calculatePendingAmount);
    document.getElementById('lead_project_amount_recieved').addEventListener('input', calculatePendingAmount);

    // Calculate pending amount on page load
    calculatePendingAmount();
  </script>


</body>

</html>