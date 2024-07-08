<?php
include("connection.php");


if (isset($_POST['submit_domain'])) {

    $domain_project_id = $_POST['domain_project_id'];
    $domain_and_hosting = $_POST['domain_and_hosting'];
    $domain_provider_id = $_POST['domain_provider_id'];
    $expiry_date = $_POST['expiry_date'];
    $domain_name = $_POST['domain_name'];
    $hosting = $_POST['hosting'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $domain_notes = $_POST['domain_notes'];

    $sql = "INSERT INTO  domain_data_table(domain_project_id,domain_and_hosting,domain_provider_id,expiry_date,payment_status_id,domain_name,hosting,username,password,domain_notes) VALUES ('$domain_project_id','$domain_and_hosting','$domain_provider_id','$expiry_date','$domain_name','$hosting','$username','$password','$domain_notes')";
    $result = mysqli_query($conn, $sql) or die("query failed");

    header("Location: view-domain.php");

    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add New Domain</title>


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
      <h1>Add New Domain</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Add New Domain</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->


    <?php
    require("connection.php");
    ?>



    <section class="lead-form-area">
      <div class="row justify-content-center">
        <div class="col-md-8">

          <form class="row g-3 form-inner" id="add_lead_form_id" method="POST" action="">



            <div class="col-md-6">
              <div class="form-outline">
                <select class="form-select" name="domain_project_id" data-mdb-autocomplete="true">
                  <option value="" disabled selected>Domain Project Name</option>
                  <?php
   $sql4 = "SELECT * FROM lead_project_data_table WHERE lead_project_lead_status_id = '3'";
    $result4 = mysqli_query($conn, $sql4) or die('query not run');
    while ($row4 = mysqli_fetch_array($result4)) {
    ?>
                  <option value="<?php echo $row4['lead_project_table_id']; ?>">
                    <?php echo $row4['lead_project_name']; ?>
                  </option>
                  <?php
    }
    ?>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <select class="form-select" name="domain_provider_id" data-mdb-autocomplete="true">
                <option value="" disabled selected>Domain Provider</option>
                <?php
    $sql2 = "SELECT * FROM  domain_names_data_table";
    $result2 = mysqli_query($conn, $sql2) or die('query not run');
    while ($row2 = mysqli_fetch_array($result2)) {
    ?>
                <option value="<?php echo $row2['domain_name_id']; ?>">
                  <?php echo $row2['domain_provider_name']; ?>
                </option>
                <?php
    }
    ?>
              </select>
            </div>

            <div class="col-md-6">
              <select class="form-select" name="domain_and_hosting" data-mdb-autocomplete="true">
                <option value="" disabled selected>Domain Hosting</option>
                <?php
    $sql6 = "SELECT * FROM  domain_hosting";
    $result6 = mysqli_query($conn, $sql6) or die('query not run');
    while ($row6 = mysqli_fetch_array($result6)) {
    ?>
                <option value="<?php echo $row6['domain_hosting_id']; ?>">
                  <?php echo $row6['domain_hosting_names']; ?>
                </option>
                <?php
    }
    ?>
              </select>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" class="form-control" name="domain_name" required />
                <label for="validationDefault04" class="form-label">Domain Name</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="date" class="form-control" name="expiry_date" required />
                <label for="validationDefault04" class="form-label">Expiry Date</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" class="form-control" name="hosting" required />
                <label for="validationDefault05" class="form-label">Hosting</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-outline" data-mdb-input-init>
                <input type="text" name="username" class="form-control" required />
                <label for="validationDefault06" class="form-label">Username</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-outline" data-mdb-input-init>
                <input type="varchar" name="password" class="form-control" required />
                <label for="validationDefault07" class="form-label">Password</label>
              </div>
            </div>



            <div class="col-md-12">
              <div class="form-outline">
                <textarea class="form-control" name="domain_notes" placeholder="Required example textarea"></textarea>
                <label for="" class="form-label">Notes</label>
                <div class="invalid-feedback">Please enter a note in the textarea.</div>
              </div>
            </div>


            <div class="col-md-12">
              <form class="row g-3 form-inner" method="POST" action="">
                <!-- Your form fields -->
                <div class="col-12">
                  <button class="btn btn-primary w-100" type="submit" name="submit_domain">Add Domain</button>
                </div>
              </form>
          </form>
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

  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>



</body>

</html>