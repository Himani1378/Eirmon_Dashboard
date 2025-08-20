<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
  header("Location: login.php");
}
include('connection.php');
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Team</title>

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




    <!--==================Sidebar Import End=======================-->

     <!--==================Header-topbar Import Start=======================-->

     <?php

include('header-topbar.php');


?>
<!--==================Header-topbar Import End=======================-->


    <main id="main" class="main">


       


        <div class="pagetitle">
            <h1>Team</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Team</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->



        <section class="tabs-area">
            <!-- Tabs navs -->
            <ul class="nav nav-tabs mb-3" id="ex-with-icons" role="tablist">
                <?php
                $sql1 = "SELECT branch_id,branch_name FROM branch_data_table";
                $result1 = mysqli_query($conn, $sql1);
                if (mysqli_num_rows($result1) > 0) {
                    while ($row1 = mysqli_fetch_assoc($result1)) {

                ?>
                        <li class="nav-item" role="presentation">
                            <a data-mdb-tab-init class="nav-link" id="ex-with-icons-tab-<?php echo $row1['branch_id']; ?>" href="#ex-with-icons-tabs-<?php echo $row1['branch_id']; ?>" role="tab" aria-controls="ex-with-icons-tabs-<?php echo $row1['branch_id']; ?>" aria-selected="true"><i class="uil uil-user"></i><?php echo $row1['branch_name']; ?></a>
                        </li>
                <?php
                    }
                }
                ?>




            </ul>
            <!-- Tabs navs -->

            <!-- Tabs content -->
            <div class="tab-content" id="ex-with-icons-content">
                <?php
                $sql2 = "SELECT branch_id,branch_name FROM branch_data_table";
                $result2 = mysqli_query($conn, $sql2);
                if (mysqli_num_rows($result2) > 0) {
                    while ($row2 = mysqli_fetch_assoc($result2)) {
                        $branch_id_secure = $row2["branch_id"];
                        $branch_id_secure_url = urlencode($branch_id_secure);
                        $branch_id_secure_code = base64_encode($branch_id_secure_url);
                ?>

                        <div class="tab-pane fade show" id="ex-with-icons-tabs-<?php echo $row2['branch_id']; ?>" role="tabpanel" aria-labelledby="ex-with-icons-tab-<?php echo $row2['branch_id']; ?>">
                            <?php
                            $sql3 = "SELECT staff_type_id,staff_type_name FROM staff_type_data_table";
                            $result3 = mysqli_query($conn, $sql3);

                            if (mysqli_num_rows($result3) > 0) {
                                while ($row3 = mysqli_fetch_assoc($result3)) {

                                    $staff_type_id_secure = $row3["staff_type_id"];
                                
                                    $staff_type_id_secure_url = urlencode($staff_type_id_secure);
                                    $staff_type_id_secure_code = base64_encode($staff_type_id_secure_url);


                            ?>

                                    <div class="col-md-6 col-lg-6 col-xl-4">
                                        <div class="team-box-role">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <?php
                                                        $sql4 = "SELECT COUNT(team_staff_member_login_id) AS total_users FROM team_data_table WHERE team_staff_branch_id='$row2[branch_id]' AND team_staff_type_id='$row3[staff_type_id]'";
                                                        $result4 = mysqli_query($conn, $sql4);
                                                        $row4 = mysqli_fetch_assoc($result4);

                                                        ?>

                                                        <p class="mb-0">Total <?php echo $row4['total_users']; ?> users</p>



                                                        <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">

                                                            <?php
                                                            $sql5 = "SELECT staff_details_first_name,staff_details_last_name FROM team_data_table JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = team_data_table.team_staff_member_login_id WHERE team_staff_branch_id = '$row2[branch_id]' AND team_staff_type_id = '$row3[staff_type_id]' LIMIT 3";
                                                            $result5 = mysqli_query($conn, $sql5);
                                                            if (mysqli_num_rows($result5) > 0) {
                                                                while ($row5 = mysqli_fetch_assoc($result5)) {
                                                            ?>
                                                                    <li class="avatar pull-up">
                                                                        <img class="rounded-circle" src="images/user-img1.png" alt="Avatar" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="<?php echo $row5['staff_details_first_name'] . " " . $row5['staff_details_last_name']; ?>">
                                                                    </li>

                                                            <?php
                                                                }
                                                            }
                                                            ?>

                                                            <?php
                                                            if ($row4['total_users'] >= 4) {
                                                                $total_users = $row4['total_users'] - 3;

                                                            ?>
                                                                <li class="avatar">
                                                                    <span class="avatar-initial rounded-circle" data-bs-toggle="tooltip" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="bottom" title="<?php echo $total_users; ?> more">+<?php echo $total_users; ?></span>
                                                                </li>
                                                            <?php
                                                            }
                                                            ?>

                                                        </ul>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-end">
                                                        <div class="role-heading">
                                                            <h5 class="mb-1"><?php echo $row3['staff_type_name']; ?>(<?php echo $row2['branch_name']; ?>)</h5>
                                                            <a href="team_edit.php?staff_type_id=<?php echo $staff_type_id_secure_code; ?>&branch_id=<?php echo $branch_id_secure_code; ?>" class="role-edit-modal"><span>Edit Role</span></a>
                                                        </div>
                                                        <!-- <a href="" class="text-muted"><i class="uil uil-copy"></i></a> -->
                                                    </div>


                                                </div>
                                            </div>
                                        </div>

                                    </div>


                            <?php
                                }
                            }
                            ?>
                        </div>

                <?php
                    }
                }
                ?>





            </div>


            <!-- Tabs content -->
        </section>










    </main>



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

</body>

</html>