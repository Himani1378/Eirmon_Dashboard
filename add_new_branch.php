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
    <title>Add New Branch</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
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

    <style>
        span.badge.badge-success.rounded-pill.d-inline {
            background-color: #9e86ba;
        }
    </style>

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
            <h1>Add New Branch</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Add New Branch</li>
                </ol>
            </nav>
        </div>

        <!-- End Page Title -->


        <section class="lead-form-area">
            <div class="row justify-content-center">

                <div class="col-md-8">

                    <!-- form for add new branch -->
                    <form class="row g-3 form-inner" id="branch_add_form_id">

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" id="branch_name" name="branch_name" class="form-control" required />
                                <label class="form-label">Add Branch Location Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" id="" name="branch_complete_address" class="form-control" required />
                                <label class="form-label">Add Branch Complete Address</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" id="branch_description" name="branch_description" class="form-control" required />
                                <label class="form-label">Add Branch Description</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="email" id="" name="branch_email" class="form-control" required />
                                <label class="form-label">Add Branch Email</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="number" id="" name="branch_phone_number" class="form-control" required />
                                <label class="form-label">Add Branch Phone Number</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="branch_abn_pan_type" value="0" id="abnRadio" />
                                    <label class="form-check-label" for="abnRadio">ABN</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="branch_abn_pan_type" value="1" id="panRadio" />
                                    <label class="form-check-label" for="panRadio">PAN</label>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" id="" name="branch_abn_pan_no" class="form-control" required />
                                <label class="form-label">ABN No./PAN No.</label>
                            </div>
                        </div>


                        <!-- branch bank details -->
                        <div class="col-md-12">
                            <h2 class="breadcrumb-item breadcrumb">Add Branch Bank Details</h2>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" id="" name="branch_bank_account_name" class="form-control" required />
                                <label class="form-label">Account Name</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" id="" name="branch_bank_code" class="form-control" required />
                                <label class="form-label">BSB Code/IFSE Code</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="number" id="" name="branch_bank_account_no" class="form-control" required />
                                <label class="form-label">Account Number</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary w-100" id="branch_add_btn" type="submit">Add</button>
                        </div>


                    </form>


                    <!-- form for update -->
                    <form class="row g-3 form-inner" id="branch_update_form_id" style="display: none;">
                        <!-- using ajax.php -->
                    </form>



                </div>
            </div>
        </section>

        <section class="lead-project-table">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-table">
                        <h2 class="table-heading">Branch List</h2>
                        <div class="lead-table">
                            <div class="table-responsive box">
                                <table class="table align-middle mb-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Branch Location</th>
                                            <th>Branch Description</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="branch_table_id">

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
    <!-- adding jquery cdn for ajax -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>



    <script src="css\main.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>

    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

</body>

</html>