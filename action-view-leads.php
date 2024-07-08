<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
    {
    header("Location: login.php");
    }
include ('connection.php');

?>  

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Lead</title>

  <!-- MDB -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.2/css/dataTables.bootstrap5.css">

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

    include('sidebar.php')


    ?>




  <!--==================Sidebar Import End=======================-->
  <!--==================Header-topbar Import Start=======================-->

  <?php

include('header-topbar.php')


?>
<!--==================Header-topbar Import End=======================-->




  <main id="main" class="main">

    
    <div class="pagetitle">
      <h1>View Lead</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">View Lead</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->


    <section class="personal-information">
      <div class="row">
        <div class="col-md-12">
          <?php
          $lead_project_table_id = mysqli_real_escape_string($conn, $_GET["id"]);
          $id_decode_url =urldecode($lead_project_table_id);
          $id_secure_decode =base64_decode($id_decode_url);


          $sql = "SELECT * FROM lead_project_data_table JOIN lead_by_data_table ON lead_project_data_table.lead_project_lead_by_id = lead_by_data_table.lead_by_id JOIN lead_status_data_table ON lead_project_data_table.lead_project_lead_status_id = lead_status_data_table.lead_status_id JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id WHERE lead_project_table_id = {$id_secure_decode}";
          $result = mysqli_query($conn, $sql) or die('query not run');

          if (mysqli_num_rows($result) > 0) {
          $row = mysqli_fetch_array($result);

          ?>
          <div class="main-table">
            <h2 class="table-heading">Personal Information</h2>
            <div class="lead-table">
              <div class="table-responsive box">
                <table id="example" class="table table-striped" style="width:100%">
                  <thead>
                    <tr>
                      <th> Name</th>
                      <th>Phone No.</th>
                      <th>Location</th>
                      <th>Lead By</th>
                      <th>Lead Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <div class="projects-heading">
                          <h3> <?php echo $row['client_name'];?></h3>
                        </div>
                      </td>
                      <td> <?php echo $row['lead_project_phone_no'];?></td>
                      <td> <?php echo $row['lead_project_location'];?></td>
                      <td> <?php echo $row['lead_by'];?></td>
                      <td> <?php echo $row['lead_status'];?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php
      }
    ?>
    </section>




    <section class="project-detailss">
      <div class="row">
        <div class="col-md-12">
          <?php
          $lead_project_table_id = mysqli_real_escape_string($conn, $_GET["id"]);
          $id_decode_url =urldecode($lead_project_table_id);
          $id_secure_decode =base64_decode($id_decode_url);


          $sql = "SELECT * FROM lead_project_data_table WHERE lead_project_table_id = {$id_secure_decode}";
          $result = mysqli_query($conn, $sql) or die('query not run');

          if (mysqli_num_rows($result) > 0) {
          $row = mysqli_fetch_array($result);

          ?>
          <div class="main-table">
            <h2 class="table-heading"> Project Details</h2>
            <div class="lead-table">
              <div class="table-responsive box">
                <table id="example" class="table table-striped" style="width:100%">
                  <thead>
                    <tr>
                      <th> Project Name</th>
                      <th> Project Description </th>
                      <th>Team Members</th>
                      <th>Start Date</th>
                      <th>Deadline Date</th>
                      <th>Deal Amount </th>
                      <th>Amount Recieved </th>
                      <th>Amount Pending </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <div class="projects-heading">
                          <h3><?php echo $row['lead_project_name'];?> </h3>
                        </div>
                      </td>
                      <td><?php echo $row['lead_project_description'];?></td>
                      <td><?php echo $row['lead_project_team_members_id'];?></td>
                      <td><?php echo $row['lead_project_start_date'];?></td>
                      <td><?php echo $row['lead_project_deadline_date'];?></td>
                      <td><?php echo $row['lead_project_deal_amount'];?></td>
                      <td><?php echo $row['lead_project_amount_recieved'];?></td>
                      <td><?php echo $row['lead_project_amount_pending'];?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <?php
          }
        ?>
      </div>
    </section>





  </main>











  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.datatables.net/2.0.2/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.0.2/js/dataTables.bootstrap5.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
  </script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script>
  $(document).ready(function() {
    $('#example').DataTable();
  });
  </script>
</body>

</html>