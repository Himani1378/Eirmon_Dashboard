<?php
require('connection.php');

$staff_type_id = mysqli_real_escape_string($conn, $_GET["staff_type_id"]);
$staff_type_id_decode_url = urldecode($staff_type_id);
$staff_type_id_secure_decode = base64_decode($staff_type_id_decode_url);

$branch_id = mysqli_real_escape_string($conn, $_GET["branch_id"]);
$branch_id_decode_url = urldecode($branch_id);
$branch_id_secure_decode = base64_decode($branch_id_decode_url);


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Update Team</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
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
            <h1>Update Team</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Update Team</li>
                </ol>
            </nav>
        </div>

        <!-- End Page Title -->


        <section class="lead-form-area">
            <div class="row justify-content-center">

                <div class="col-md-8">

                    <form class="row g-3 form-inner" id="update_team_form_id">

                        <div class="col-md-6">
                            <select class="form-select" id="update_team_staff_member_login_id" name="update_team_staff_member_login_id" data-mdb-autocomplete="true">
                                <option value="" disabled selected>Select Member</option>
                                <?php
                                $sql = "SELECT staff_details_login_id,staff_details_first_name,staff_details_last_name FROM staff_details_data_table";
                                $result = mysqli_query($conn, $sql) or die('query not run');

                                while ($row = mysqli_fetch_array($result)) {
                                ?>
                                    <option value="<?php echo $row['staff_details_login_id']; ?>">
                                        <?php echo $row['staff_details_first_name'] . " " . $row['staff_details_last_name']; ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>


                        <div class="col-md-6">
                            <input type="hidden" id="staff_type_id_secure_decode" name="staff_type_id_secure_decode" value="<?php echo $staff_type_id_secure_decode ?>">
                            <input type="hidden" id="branch_id_secure_decode" name="branch_id_secure_decode" value="<?php echo $branch_id_secure_decode ?>">
                            <button class="btn btn-primary w-100" id="update_team_btn" type="submit">add</button>
                        </div>


                    </form>
                </div>
            </div>
        </section>

        <section class="lead-project-table">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-table">
                        <h2 class="table-heading"><?php
                                                    $sql1 = "SELECT staff_type_name FROM staff_type_data_table WHERE staff_type_id = '$staff_type_id_secure_decode'";
                                                    $result1 = mysqli_query($conn, $sql1);
                                                    $row1 = mysqli_fetch_assoc($result1);

                                                    $sql2 = "SELECT branch_name FROM branch_data_table WHERE branch_id = '$branch_id_secure_decode'";
                                                    $result2 = mysqli_query($conn, $sql2);
                                                    $row2 = mysqli_fetch_assoc($result2);

                                                    ?>
                            <?php echo $row1['staff_type_name']; ?>(<?php echo $row2['branch_name']; ?>) Team List</h2>
                        <div class="lead-table">
                            <div class="table-responsive box">
                                <table class="table align-middle mb-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Member Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="team_member_table_id">
                                        <!-- using load_team_member_table fun to load table tr -->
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

    <!-- main js -->
    <script src="css/main.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

</body>

</html>