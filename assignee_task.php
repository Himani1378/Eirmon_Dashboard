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
    <title>Add New Task</title>


    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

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

    <!-- select2 mltiple selector css link -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
            <h1>Add New Task</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Add New Task</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->



        <section class="lead-form-area">
            <div class="row justify-content-center">
                <div class="col-md-8">

                    <form class="row g-3 form-inner" id="task_assignee_form_id">


                        <div class="col-md-6">
                            <select class="form-select" name="task_assignee_project_id" data-mdb-autocomplete="true">
                                <option value="" disabled selected>Select Project</option>
                                <?php
                                $sql1 = "SELECT lead_project_table_id,lead_project_name FROM lead_project_data_table WHERE lead_project_lead_status_id =3";
                                $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                if (mysqli_num_rows($result1) > 0) {
                                    while ($row1 = mysqli_fetch_array($result1)) {
                                ?>
                                        <option value="<?php echo $row1['lead_project_table_id']; ?>">
                                            <?php echo $row1['lead_project_name']; ?>
                                        </option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class=" col-md-6">
                            <div class="form-outline">
                                <input type="text" name="task_name" class="form-control" required />
                                <label class="form-label">Task Name</label>
                            </div>
                        </div>


                        <!-- <div class="col-md-6">
                            <select class="form-select" id="collaborator_type_select_id" name="" data-mdb-autocomplete="true">
                                <option value="" disabled selected>Select Collaborator Type</option>
                                using ajax_coll_selector.php
                            </select>
                        </div>

                        <div class="col-md-6">
                            <select class="form-select" id="collaborator_select_id" name="task_collaborator_id[]" data-mdb-autocomplete="true" multiple>
                                <option value='' disabled>First Select Collaborator</option>
                                using ajax_coll_selector.php
                            </select>
                        </div> -->

                        <div class="col-md-6">
                            <select class="form-select" id="collaborator_select_id" name="task_collaborator_id[]" data-mdb-autocomplete="true" multiple>
                                <option value='' disabled>Select Collaborator</option>
                                <?php
                                $sql1 = "SELECT staff_details_login_id,staff_details_first_name,staff_details_last_name FROM staff_details_data_table";
                                $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                if (mysqli_num_rows($result1) > 0) {
                                    while ($row1 = mysqli_fetch_array($result1)) {
                                ?>
                                        <option value="<?php echo $row1['staff_details_login_id']; ?>">
                                            <?php echo $row1['staff_details_first_name'] . ' ' . $row1['staff_details_last_name']; ?>
                                        </option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="date" name="task_due_date" class="form-control" required />
                                <label class="form-label">Due Date</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="time" class="form-control" name="tesk_due_time"  required />
                                <label for="" class="form-label">Due Time</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-outline">
                                <input type="file" name="task_attachments[]" class="form-control" id="" required multiple />
                                <!-- <label for="" class="form-label">Attachments</label> -->
                            </div>
                        </div>


                        <div class="col-md-6">
                            <select class="form-select" name="task_assignee_id" data-mdb-autocomplete="true">
                                <option value="" disabled selected>Assignee</option>
                                <?php
                                $sql1 = "SELECT staff_details_login_id,staff_details_first_name,staff_details_last_name FROM staff_details_data_table";
                                $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                if (mysqli_num_rows($result1) > 0) {
                                    while ($row1 = mysqli_fetch_array($result1)) {
                                ?>
                                        <option value="<?php echo $row1['staff_details_login_id']; ?>">
                                            <?php echo $row1['staff_details_first_name'] . ' ' . $row1['staff_details_last_name']; ?>
                                        </option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>


                        <div class="col-md-6">
                            <select class="form-select" name="task_status_id" data-mdb-autocomplete="true">
                                <option value="" disabled selected>Task Status </option>
                                <?php
                                $sql2 = "SELECT task_status_data_id,task_status FROM task_status_data";
                                $result2 = mysqli_query($conn, $sql2) or die('query not run');
                                if (mysqli_num_rows($result2) > 0) {
                                    while ($row2 = mysqli_fetch_array($result2)) {
                                ?>
                                        <option value="<?php echo $row2['task_status_data_id']; ?>">
                                            <?php echo $row2['task_status']; ?>
                                        </option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <select class="form-select" name="task_priority_id" data-mdb-autocomplete="true">
                                <option value="" disabled selected>Priority</option>
                                <?php
                                $sql2 = "SELECT task_priority_data_id,task_priority_name FROM task_priority_data";
                                $result2 = mysqli_query($conn, $sql2) or die('query not run');
                                if (mysqli_num_rows($result2) > 0) {
                                    while ($row2 = mysqli_fetch_array($result2)) {
                                ?>
                                        <option value="<?php echo $row2['task_priority_data_id']; ?>">
                                            <?php echo $row2['task_priority_name']; ?>
                                        </option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <div class="form-outline">
                                <textarea class="form-control" name="task_description" id="" placeholder="Description" rows="3" required></textarea>
                                <label for="" class="form-label">Description</label>
                                <div class="invalid-feedback">Please enter a note in the textarea.</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary w-100" name="" id="task_assignee_add_btn" type="submit">Add</button>
                        </div>
                    </form>

                    
                </div>
            </div>
        </section>


    </main>


    




    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

    <!-- adding cdn jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>


    <!-- select2 mltiple selector js link -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $("#collaborator_select_id").select2({

        });
    </script>



</body>

</html>