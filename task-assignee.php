<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
  header("Location: login.php");
}
include("connection.php");

if (isset($_GET["id"])) {
  $lead_project_table_id = mysqli_real_escape_string($conn, $_GET["id"]);
  $id_decode_url = urldecode($lead_project_table_id);
  $id_secure_decode = base64_decode($id_decode_url);
}





?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add New Collaborators</title>


  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

  <!-- MDB -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet" />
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
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>

<body>

  <!--==================Sidebar Import Start=======================-->


  <?php

  include('sidebar.php');


  ?>




  <!--==================Sidebar Import End=======================-->


  <main id="main" class="main">


    <!--==================Header-topbar Import Start=======================-->

    <?php

    include('header-topbar.php');


    ?>
    <!--==================Header-topbar Import End=======================-->

    <div class="pagetitle">
      <h1>Add Collaborators</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Add New Collaborators</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->






    <section class="lead-form-area">
      <div class="row justify-content-center">
        <div class="col-md-8">

          <form class="row g-3 form-inner" id="collaborators_form_id">

            <div class="col-md-6">
              <input type="hidden" id="project_collaborator_lp_table_id" name="project_collaborator_lp_table_id" value="<?php echo $id_secure_decode; ?>">
              <select class="form-select" name="project_collaborator_login_id" data-mdb-autocomplete="true">
                <option value="" disabled selected>Select Collaborator</option>
                <?php

                $sql = "SELECT staff_details_first_name,staff_details_last_name,staff_details_login_id FROM staff_details_data_table";
                $result = mysqli_query($conn, $sql) or die('query not run');

                if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                    $sql1 = "SELECT project_collaborator_login_id FROM project_collaborator_data WHERE project_collaborator_lp_table_id = '$id_secure_decode' AND project_collaborator_login_id = '$row[staff_details_login_id]'";
                    $result1 = mysqli_query($conn, $sql1);
                    $row1 = mysqli_fetch_assoc($result1);
                    $disabled = ($row1['project_collaborator_login_id'] == $row['staff_details_login_id']) ? "disabled" : "";

                ?>
                    <option value="<?php echo $row['staff_details_login_id']; ?>" <?php echo $disabled; ?>>
                      <?php echo $row['staff_details_first_name'] . ' ' . $row['staff_details_last_name']; ?>
                    </option>


                <?php
                  }
                }
                ?>


              </select>

            </div>



            <div class="col-md-6">
              <button class="btn btn-primary w-100" id="collaborators_add_btn_id" name="collaborators_add_btn" type="submit">Add Collaborator</button>
            </div>

          </form>

        </div>
      </div>
    </section>

    <section class="lead-project-table">
      <div class="row">
        <div class="col-md-12">
          <div class="main-table">
            <h2 class="table-heading">Project Collaborators List</h2>
            <div class="lead-table">
              <div class="table-responsive box">
                <table class="table align-middle mb-0 bg-white">
                  <thead class="bg-light">
                    <tr>
                      <th>Collaborators Name</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody id="collaborators_table_id">

                    <!-- using ajax.php to load table tr -->

                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>


  </main>







  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>





</body>

</html>