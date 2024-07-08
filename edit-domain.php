<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}

?>
<?php
include("connection.php");


if (isset($_POST['submit_domain'])) {
  
    $domain_id = $_POST['domain_id'];
    $domain_project_id = $_POST['domain_project_id'];
    $domain_and_hosting = $_POST['domain_and_hosting'];
    $domain_provider_id = $_POST['domain_provider_id'];
    $expiry_date = $_POST['expiry_date'];
    $domain_name = $_POST['domain_name'];
    $hosting = $_POST['hosting'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $domain_notes = $_POST['domain_notes'];

    $sql = "UPDATE   domain_data_table SET domain_project_id = '$domain_project_id', domain_and_hosting = '$domain_and_hosting',domain_provider_id ='$domain_provider_id',expiry_date ='$expiry_date',domain_name ='$domain_name',hosting ='$hosting',username ='$username',password ='$password',domain_notes ='$domain_notes' WHERE domain_id = '$domain_id' ";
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
  <title>Edit Domain</title>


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
      <h1>Edit Domain</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Edit Domain</li>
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

          <?php
          $domain_id = mysqli_real_escape_string($conn, $_GET["id"]);
          $id_decode_url =urldecode($domain_id);
          $id_secure_decode =base64_decode($id_decode_url);


          $sql = "SELECT * FROM domain_data_table WHERE domain_id = {$id_secure_decode}";
          $result = mysqli_query($conn, $sql) or die('query not run');

          if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_array($result)) {

          ?>

          <form class="row g-3 form-inner" id="add_lead_form_id" method="POST" action="">



            <div class="col-md-6">
              <div class="form-outline">
                <input type="hidden" name="domain_id" class="form-control" value="<?php echo $row['domain_id']; ?>"
                  required />
                <select class="form-select" name="domain_project_id" value="<?php echo $row['domain_project_id'] ?>"
                  data-mdb-autocomplete="true">

                  <?php
                                                    $sql1 = "SELECT * FROM  lead_project_data_table";
                                                    $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                                    if (mysqli_num_rows($result1) > 0) {
                                                        while ($row1 = mysqli_fetch_array($result1)) {
                                                            $select = ($row['domain_project_id'] == $row1['lead_project_table_id Primary	']) ? 'selected' : ''; 
                                                    ?>
                  <option <?php echo $select; ?> value="<?php echo $row1['lead_project_table_id']; ?>">
                    <?php echo $row1['lead_project_name']; ?>
                  </option>
                  <?php
                                                        }
                                                    }
                                                    ?>



                </select>
              </div>
            </div>

            <div class="col-md-6">
              <select class="form-select" name="domain_provider_id" value="<?php echo $row['domain_provider_id'] ?>"
                data-mdb-autocomplete="true">

                <?php
                                                    $sql2 = "SELECT * FROM  domain_names_data_table";
                                                    $result2 = mysqli_query($conn, $sql2) or die('query not run');
                                                    if (mysqli_num_rows($result2) > 0) {
                                                        while ($row2 = mysqli_fetch_array($result2)) {
                                                            $select = ($row['domain_provider_id'] == $row2['domain_name_id']) ? 'selected' : ''; 
                                                    ?>
                <option <?php echo $select; ?> value="<?php echo $row2['domain_name_id']; ?>">
                  <?php echo $row2['domain_provider_name']; ?>
                </option>
                <?php
                                                        }
                                                    }
                                                    ?>



              </select>
            </div>

            <div class="col-md-6">
              <select class="form-select" name="domain_and_hosting" value="<?php echo $row['domain_and_hosting'] ?>"
                data-mdb-autocomplete="true">

                <?php
                                                    $sql3 = "SELECT * FROM  domain_hosting";
                                                    $result3 = mysqli_query($conn, $sql3) or die('query not run');
                                                    if (mysqli_num_rows($result3) > 0) {
                                                        while ($row3 = mysqli_fetch_array($result3)) {
                                                            $select = ($row['domain_and_hosting'] == $row3['domain_hosting_id']) ? 'selected' : ''; 
                                                    ?>
                <option <?php echo $select; ?> value="<?php echo $row3['domain_hosting_id']; ?>">
                  <?php echo $row3['domain_hosting_names']; ?>
                </option>
                <?php
                                                        }
                                                    }
                                                    ?>



              </select>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" class="form-control" name="domain_name" value="<?php echo $row['domain_name'] ?>"
                  required />
                <label for="validationDefault04" class="form-label">Domain Name</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="date" class="form-control" name="expiry_date" value="<?php echo $row['expiry_date'] ?>"
                  required />
                <label for="validationDefault04" class="form-label">Expiry Date</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" class="form-control" name="hosting" value="<?php echo $row['hosting'] ?>" required />
                <label for="validationDefault05" class="form-label">Hosting</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-outline" data-mdb-input-init>
                <input type="text" name="username" class="form-control" value="<?php echo $row['username'] ?>"
                  required />
                <label for="validationDefault06" class="form-label">Username</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-outline" data-mdb-input-init>
                <input type="password" name="password" class="form-control" value="<?php echo $row['password'] ?>"/>
                <label for="validationDefault07" class="form-label">Password</label>
              </div>
            </div>



            <div class="col-md-12">
              <div class="form-outline">
                <textarea class="form-control" name="domain_notes"
                  placeholder="Required example textarea"><?php echo $row['domain_notes'] ?></textarea>
                <label for="" class="form-label">Notes</label>
                <div class="invalid-feedback">Please enter a note in the textarea.</div>
              </div>
            </div>


            <div class="col-md-12">
              <form class="row g-3 form-inner" method="POST" action="">
                <!-- Your form fields -->
                <div class="col-12">
                  <button class="btn btn-primary w-100" type="submit" name="submit_domain">Edit Domain</button>
                </div>
              </form>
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

  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>



</body>

</html>