<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
    {
    header("Location: login.php");
    }
require ('connection.php');


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add New Reference Source</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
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

    <style>
        span.badge.badge-success.rounded-pill.d-inline {
            background-color: #9e86ba;
        }
    </style>

</head>

<body>

    <!--==================Sidebar Import Start=======================-->
    <?php
    include ('sidebar.php');
    ?>
    <!--================== Sidebar Import End =======================-->

     <!--================== Header-topbar Import Start =======================-->
     <?php
        include ('header-topbar.php');
        ?>
        <!--================== Header-topbar Import End =======================-->




    <main id="main" class="main">

       
        <div class="pagetitle">
            <h1>Add New Reference Source</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Add New Expense Source</li>
                </ol>
            </nav>
        </div>

        <!-- End Page Title -->


        <section class="lead-form-area">
            <div class="row justify-content-center">

                <div class="col-md-8">

                    <form class="row g-3 form-inner" id="add_ref_source_form_id">

                        <div class="col-md-6">
                            <div class="form-outline">
                                <select class='ref-source form-select' name='source_type_id' id='source_type_id'
                                    class='form-control type' data-mdb-autocomplete='true' required>
                                    <option value='' disabled selected>Source Type</option>
                                    <!-- data fatch by ajax -->
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="text" id="ref_source_names" name="ref_source_names" class="form-control"
                                    required />
                                <label class="form-label">Add Ref Source</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary w-100" id="add_ref_source_btn" type="submit">Add</button>
                        </div>


                    </form>

                    <!-- Assuming the connection to the database is already established above this part -->
                    <?php
                    $sql = "SELECT * FROM expense_ref_source_data_table";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);

                    $source_type_sql = "SELECT * FROM exp_source_type_data_table";
                    $source_type_result = mysqli_query($conn, $source_type_sql);
                    ?>

                    <form class="row g-3 form-inner" id="update_ref_source_form_id" style="display:none">
                        <div class="col-md-6">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="hidden" name="exp_ref_source_id" id="update_ref_source_id">
                                <select id="update_source_type_id" name="source_type_id" class="form-control" required>
                                    <option value="">Select Source Type</option>
                                    <?php
                                    while ($source_type_row = mysqli_fetch_assoc($source_type_result))
                                        {
                                        echo '<option value="' . $source_type_row['exp_source_type_id'] . '">' . $source_type_row['source_names'] . '</option>';
                                        }
                                    ?>
                                </select>
                                <input type="text" id="update_ref_source_names" name="ref_source_names"
                                    class="form-control" required />
                            </div>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-primary w-100" id="update_ref_source_btn"
                                type="submit">UPDATE</button>
                        </div>
                    </form>



                </div>
            </div>
        </section>

        <section class="lead-project-table">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-table">
                        <h2 class="table-heading">Ref Source List</h2>
                        <div class="lead-table">
                            <div class="table-responsive box">
                                <table class="table align-middle mb-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Source Type</th>
                                            <th>Ref Source</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ref_source_table_id">

                                        <!-- using ajax_data.php to load table tr -->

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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>



    <script src="css/ajax_function.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <script>
        $(document).ready(function () {
            function loaddata_ref() {
                $.ajax({
                    url: "ajax_data.php",
                    type: "POST",
                    data: {
                        type: "ref-source" // Pass type as empty string
                    },
                    success: function (data) {
                        $("#source_type_id").html(data); // Populate dropdown with received data
                    }
                });
            }
            loaddata_ref();
        });
    </script>



</body>

</html>