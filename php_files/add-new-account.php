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

  $name = $_POST['name'];
  $username = $_POST['username'];
  $password = $_POST['password'];
  $comment = $_POST['comment'];

  $sql = "INSERT INTO account_register(name,username,password,comment) VALUES ('$name','$username','$password','$comment')";
  $result = mysqli_query($conn, $sql) or "Error: " . mysqli_error($conn);

  header("Location: view-account.php");

  mysqli_close($conn);
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add New Account</title>



  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

  <!-- MDB -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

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
</head>

<body>

  <!--==================Sidebar Import Start=======================-->

  <?php

  include ('sidebar.php')


    ?>




  <!--==================Sidebar Import End=======================-->

  
    <!--==================Header-topbar Import Start=======================-->

    <?php

    include ('header-topbar.php')


      ?>
    <!--==================Header-topbar Import End=======================-->


  <main id="main" class="main">



    <div class="pagetitle">
      <h1>Add New Account</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Add New Account</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->

    <section class="form-area">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-8">
            <form class="row g-3 form-inner" method="POST" action="">
              <div class="col-md-12">
                <div class="form-outline"  data-mdb-input-init>
                  <input type="text" class="form-control" name="name" required />
                  <label for="validationDefault01" class="form-label"> Name</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-outline"  data-mdb-input-init>
                  <input type="varchar" class="form-control" name="username" required />
                  <label for="validationDefault01" class="form-label">Username</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-outline"  data-mdb-input-init>
                  <input type="text" name="password" class="form-control" id="" required />
                  <label for="" class="form-label">Password</label>
                </div>
              </div>



              <div class="col-md-12">
                <div class="form-outline"  data-mdb-input-init>
                  <textarea class="form-control" name="comment" placeholder="Required example textarea"></textarea>
                  <label for="" class="form-label">Comment</label>
                  <div class="invalid-feedback">Please enter a comment in the textarea.</div>
                </div>
              </div>

              <div class="col-12">
                <button class="btn btn-primary w-100" type="submit" name="submit">Add Account</button>
              </div>
            </form>
          </div>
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
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.umd.min.js"></script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

</body>

</html>