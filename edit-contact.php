<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}

?>
<?php
include ("connection.php");


if (isset($_POST['submit']))
  {

  $client_id = $_POST['client_id'];
  $client_name = $_POST['client_name'];
  $client_phone_no = $_POST['client_phone_no'];
  $client_location = $_POST['client_location'];
  $client_current_status = $_POST['client_current_status'];
  $client_notes = $_POST['client_notes'];


  $sql = "UPDATE   client_data_table SET client_name = '$client_name', client_phone_no = '$client_phone_no',client_location ='$client_location',client_current_status ='$client_current_status', client_notes ='$client_notes' WHERE client_id = '$client_id' ";
  $result = mysqli_query($conn, $sql) or die("query failed");

  header("Location: view-contacts.php");

  mysqli_close($conn);
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Contact</title>


  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

  <!-- MDB -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet" />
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
</head>

<body>

  <!--==================Sidebar Import Start=======================-->


  <?php

  include ('sidebar.php')


    ?>




  <!--==================Sidebar Import End=======================-->


  <main id="main" class="main">


    <!--==================Header-topbar Import Start=======================-->

    <?php

    include ('header-topbar.php')


      ?>
    <!--==================Header-topbar Import End=======================-->

    <div class="pagetitle">
      <h1>Edit Contact</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Edit Contact</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->

    <?php
    $client_id = mysqli_real_escape_string($conn, $_GET["id"]);
    $id_decode_url = urldecode($client_id);
    $id_secure_decode = base64_decode($id_decode_url);


    $sql = "SELECT * FROM client_data_table WHERE client_id = {$id_secure_decode}";
    $result = mysqli_query($conn, $sql) or die('query not run');

    if (mysqli_num_rows($result) > 0)
      {
      while ($row = mysqli_fetch_array($result))
        {

        ?>

        <form class="row g-3 form-inner" method="POST" action="">
          <div class="col-md-6">
            <div class="form-outline">
              <input type="hidden" name="client_id" class="form-control" value="<?php echo $row['client_id']; ?>"
                required />
              <input type="text" class="form-control" name="client_name" value="<?php echo $row['client_name'] ?>"
                required />
              <label for="validationDefault01" class="form-label"> Name</label>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-outline">
              <input type="phone" class="form-control" name="client_phone_no" value="<?php echo $row['client_phone_no'] ?>"
                required />
              <label for="" class="form-label">Mobile No.</label>
            </div>
          </div>


          <div class="col-md-6">
            <div class="form-outline">
              <input type="text" class="form-control" name="client_location" value="<?php echo $row['client_location'] ?>"
                required />
              <label for="" class="form-label">Location</label>
            </div>
          </div>



          <div class="col-md-6">
            <select class="form-select" name="client_current_status" data-mdb-autocomplete="true">
              <option value="" disabled <?php if (empty($row['client_current_status']))
                echo 'selected'; ?>>Current Status
              </option>
              <option value="Active" <?php if ($row['client_current_status'] == 'Active')
                echo 'selected'; ?>>Active</option>
              <option value="Prospective" <?php if ($row['client_current_status'] == 'Prospective')
                echo 'selected'; ?>>
                Prospective</option>
              <option value="Inactive" <?php if ($row['client_current_status'] == 'Inactive')
                echo 'selected'; ?>>Inactive
              </option>
            </select>
          </div>




          <div class="col-md-12">
            <div class="form-outline">
            <textarea class="form-control" name="client_notes" placeholder="Required example textarea"><?php echo $row['client_notes']; ?></textarea>
              <label for="" class="form-label">Notes</label>
              <div class="invalid-feedback">Please enter a note in the textarea.</div>
            </div>
          </div>

          <div class="col-md-12">
            <form class="row g-3 form-inner" method="POST" action="">
              <div class="col-12">
                <button class="btn btn-primary w-100" type="submit" name="submit">Edit Contact</button>
              </div>
            </form>
          </div>

        </form>

        <?php
        }
      }
    ?>




  </main>






  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>



</body>

</html>