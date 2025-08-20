<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
  header("Location: login.php");
}
require('connection.php');


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add New Staff</title>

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
</head>

<body>

    <!--==================Sidebar Import Start=======================-->
    <?php
    include('sidebar.php');
    ?>
    <!--================== Sidebar Import End =======================-->
     <!--================== Header-topbar Import Start =======================-->
     <?php
        include('header-topbar.php');
        ?>
        <!--================== Header-topbar Import End =======================-->



    <main id="main" class="main">

       

        <div class="pagetitle">
            <h1>Add New Staff</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Add New Staff</li>
                </ol>
            </nav>
        </div>

        <!-- End Page Title -->


        <section class="lead-form-area">
            <div class="row justify-content-center">

                <div class="col-md-8">

                    <form class="row g-3 form-inner" id="add_new_staff_form_id" method="POST" action="">

                        <div class="col-md-6">
                            <div class="form-outline">

                                <input type="text" name="staff_details_first_name" class="form-control" required />
                                <label class="form-label">First Name</label>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" name="staff_details_last_name" class="form-control" required />
                                <label class="form-label">Last Name</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="email" name="staff_login_email" class="form-control" id="" required />
                                <label for="" class="form-label">Email</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" name="staff_login_password" class="form-control" id="" required />
                                <label for="" class="form-label">Password</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" name="staff_details_phone_no" class="form-control" id="" required />
                                <label for="" class="form-label">Phone No*</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="date" name="staff_details_dob" class="form-control" id="" required />
                                <label for="" class="form-label">DOB</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="staff_details_gender" value="male" id="maleRadio" value="option1" />
                                    <label class="form-check-label" for="maleRadio">Male</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="staff_details_gender" value="female" id="femaleRadio" value="option2" />
                                    <label class="form-check-label" for="femaleRadio">Female</label>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <select class="form-select" id="staff_details_country" name="staff_details_country" data-mdb-autocomplete="true">
                                <option value="" disabled selected>Country</option>
                                <!-- using ajax_staff_country_state_select.php -->

                            </select>
                        </div>


                        <div class="col-md-6">
                            <select class="form-select" id="staff_details_state" name="staff_details_state" data-mdb-autocomplete="true">
                                <option value="" disabled selected>State</option>
                                <!-- using ajax_staff_country_state_select.php -->

                            </select>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" name="staff_details_address" class="form-control" id="" required />
                                <label for="" class="form-label">Address</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary w-100" id="add_new_staff_btn" type="submit">Add New Member</button>
                        </div>


                    </form>
                </div>
            </div>
        </section>


    </main>



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <!-- adding jquery cdn for ajax -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- main js -->
    <script src="css/main.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

</body>

</html>