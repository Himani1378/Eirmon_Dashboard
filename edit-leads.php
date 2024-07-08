<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}

?>
<?php
include("connection.php");
if (isset($_POST["submit"])) {

    $lead_project_table_id = $_POST['lead_project_table_id'];
    $lead_project_name = $_POST['lead_project_name'];
    $lead_project_client_name_id = $_POST['lead_project_client_name_id'];
    $lead_project_phone_no = $_POST['lead_project_phone_no'];
    $lead_project_location = $_POST['lead_project_location'];
    $lead_project_followup_date = $_POST['lead_project_followup_date'];
    $lead_project_lead_by_id = $_POST['lead_project_lead_by_id'];
    $lead_project_lead_status_id = $_POST['lead_project_lead_status_id'];
    $lead_project_notes = $_POST['lead_project_notes'];


    
    $sql = "UPDATE  lead_project_data_table SET lead_project_name = '$lead_project_name', lead_project_client_name_id = '$lead_project_client_name_id',lead_project_phone_no ='$lead_project_phone_no',lead_project_location ='$lead_project_location',lead_project_followup_date ='$lead_project_followup_date',lead_project_lead_by_id ='$lead_project_lead_by_id',lead_project_lead_status_id ='$lead_project_lead_status_id',lead_project_notes ='$lead_project_notes' WHERE lead_project_table_id = '$lead_project_table_id' ";

    $update_result = mysqli_query($conn, $sql);
  if ($update_result) {
    if ($lead_project_lead_status_id == '3') {
      

      $test = "SELECT * FROM lead_project_data_table WHERE lead_project_table_id = '{$lead_project_table_id}'";
      $test_result = mysqli_query($conn, $test);
      if (mysqli_num_rows($test_result) > 0) {
        $query1 = "UPDATE  lead_project_data_table SET lead_project_name = '$lead_project_name', lead_project_client_name_id = '$lead_project_client_name_id',lead_project_lead_status_id ='$lead_project_lead_status_id' WHERE lead_project_table_id = '$lead_project_table_id'";

        $result1 = mysqli_query($conn, $query1) or die("query not run" . mysqli_error($conn));

        header("Location: view-project.php");
        exit();
      }
    } else {
      header("Location: view-leads.php");
      exit();
    }
  } else {
    echo "Error updating data: " . mysqli_error($conn);
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Update Lead</title>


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
      <h1>Update Lead</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Update Lead</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->


    <section class="lead-form-area">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <?php
          $lead_project_table_id = mysqli_real_escape_string($conn, $_GET["id"]);
          $id_decode_url =urldecode($lead_project_table_id);
          $id_secure_decode =base64_decode($id_decode_url);


          $sql = "SELECT * FROM lead_project_data_table JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id  WHERE lead_project_table_id = {$id_secure_decode}";
          $result = mysqli_query($conn, $sql) or die('query not run');

          if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_array($result)) {

          ?>

          <form class="row g-3 form-inner" id="update_lead_form_id" method="POST" action="">
            <div class="col-md-6">
              <div class="form-outline">
                <input type="hidden" name="lead_project_table_id" class="form-control"
                  value="<?php echo $row['lead_project_table_id']; ?>" required />
                  <label for="">Client Name</label>
                  <select class="form-select" name="lead_project_client_name_id"
                value="<?php echo $row['lead_project_client_name_id'] ?>" data-mdb-autocomplete="true">

                <?php
                                                    $sql1 = "SELECT * FROM  client_data_table";
                                                    $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                                    if (mysqli_num_rows($result1) > 0) {
                                                        while ($row1 = mysqli_fetch_array($result1)) {
                                                            $select = ($row['lead_project_client_name_id'] == $row1['client_id']) ? 'selected' : ''; 
                                                    ?>
                <option <?php echo $select; ?> value="<?php echo $row1['client_id']; ?>">
                  <?php echo $row1['client_name']; ?>
                </option>
                <?php
                                                        }
                                                    }
                                                    ?>



              </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" name="lead_project_name" value="<?php echo $row['lead_project_name']; ?>"
                  class=" form-control" required />
                <label class="form-label">Project Name</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" name="lead_project_location" value="<?php echo $row['lead_project_location']; ?>"
                  class="form-control" id="" required />
                <label for="" class="form-label">Location</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" name="lead_project_phone_no" value="<?php echo $row['lead_project_phone_no']; ?>"
                  class="form-control" id="" required />
                <label for="" class="form-label">Phone No</label>
              </div>
            </div>

            <div class="col-md-6">
              <select class="form-select" name="lead_project_lead_by_id"
                value="<?php echo $row['lead_project_lead_by_id'] ?>" data-mdb-autocomplete="true">

                <?php
                                                    $sql1 = "SELECT * FROM  lead_by_data_table";
                                                    $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                                    if (mysqli_num_rows($result1) > 0) {
                                                        while ($row1 = mysqli_fetch_array($result1)) {
                                                            $select = ($row['lead_project_lead_by_id'] == $row1['lead_by_id']) ? 'selected' : ''; 
                                                    ?>
                <option <?php echo $select; ?> value="<?php echo $row1['lead_by_id']; ?>">
                  <?php echo $row1['lead_by']; ?>
                </option>
                <?php
                                                        }
                                                    }
                                                    ?>



              </select>

            </div>


            <div class="col-md-6">
              <select class="form-select" name="lead_project_lead_status_id" id = "lead_project_lead_status_id"
                value="<?php echo $row['lead_project_lead_status_id'] ?>" data-mdb-autocomplete="true">

                <?php
                                                    $sql2 = "SELECT * FROM  lead_status_data_table";
                                                    $result2 = mysqli_query($conn, $sql2) or die('query not run');
                                                    if (mysqli_num_rows($result2) > 0) {
                                                        while ($row2 = mysqli_fetch_array($result2)) {
                                                            $select = ($row['lead_project_lead_status_id'] == $row2['lead_status_id']) ? 'selected' : ''; 
                                                    ?>
                <option <?php echo $select; ?> value="<?php echo $row2['lead_status_id']; ?>">
                  <?php echo $row2['lead_status']; ?>
                </option>
                <?php
                                                        }
                                                    }
                                                    ?>



              </select>



            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="date" class="form-control" name="lead_project_followup_date" id="lead_followup_date"
                  value="<?php echo $row['lead_project_followup_date']; ?>" placeholder="Follow Up Date" id=""
                   />
                <label for="" class="form-label">Followup Date</label>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-outline">
                <textarea class="form-control" name="lead_project_notes" id="lead_notes" placeholder="Required example textarea"
                  rows="5" ><?php echo $row['lead_project_notes']; ?></textarea>

                <label for="" class="form-label">Notes</label>
                <div class="invalid-feedback">Please enter a note in the textarea.</div>
              </div>
            </div>

            <div class="col-12">
              <button class="btn btn-primary w-100" name="submit" type="submit">Update Lead</button>
            </div>
          </form>
          <?php
                  }
                }
           ?>
        </div>
      </div>
    </section>


  </main>






  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
  <script>
  $(document).ready(function(){
    $('#lead_project_lead_status_id').change(function(){
      if($(this).val() == '3'){
        $('#lead_followup_date').prop('disabled', true);
        $('#lead_notes').prop('disabled', true);
      } else {
        $('#lead_followup_date').prop('disabled', false);
        $('#lead_notes').prop('disabled', false);
      }
    });

    $('#update_lead_form_id').submit(function(e){
      // Check if follow-up date and notes are disabled
      if ($('#lead_followup_date').prop('disabled') && $('#lead_notes').prop('disabled')) {
        // Temporarily enable the fields
        $('#lead_followup_date').prop('disabled', false);
        $('#lead_notes').prop('disabled', false);

        // Allow form submission
        return true;
      } else {
        // If the fields are not disabled, proceed with form submission
        return true;
      }
    });
  });
</script>



</body>

</html>