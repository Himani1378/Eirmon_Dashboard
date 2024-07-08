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
    <title>View Assignee Task</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css" rel="stylesheet" />
    <!-- MDB -->
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" /> -->
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css" rel="stylesheet" /> -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.2/css/dataTables.bootstrap5.css">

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

        a.download_btn {
            background-color: blanchedalmond;
            padding: 1px 4px;
            font-size: 12px;
        }

        .comment_form {
            width: 100%;
        }

        .d-flex.flex-start.mb-2.reply {
            padding-left: 79px;
        }

        button.task_comment_reply_btn_id.link-muted {
            border: none;
            color: #2c89df;
            background: none;
        }
    </style>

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
            <h1>View Assignee Task</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">View Assignee Task</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->


        <section class="lead-project-table">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-table">
                        <h2 class="table-heading">Assignee Task List</h2>
                        <div class="lead-table">
                            <div class="table-responsive box">

                                <table id="task_assignee_main_table" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Project Name</th>
                                            <th>Task Name</th>
                                            <th>Due Date</th>
                                            <th>Assignee To</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        $sql = "SELECT task_assignee_table_id,lead_project_name,task_name,task_due_date,staff_details_first_name,staff_details_last_name,task_status FROM task_assignee_data JOIN lead_project_data_table ON lead_project_data_table.lead_project_table_id = task_assignee_data.task_assignee_project_id JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_assignee_data.task_assignee_id JOIN task_status_data ON task_status_data.task_status_data_id = task_assignee_data.task_status_id ";
                                        $result = mysqli_query($conn, $sql);
                                        if (mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {

                                        ?>


                                                <tr>
                                                    <td><?php echo $row['lead_project_name']; ?></td>
                                                    <td><?php echo $row['task_name']; ?></td>
                                                    <td><?php echo $row['task_due_date']; ?></td>
                                                    <td><?php echo $row['staff_details_first_name'] . ' ' . $row['staff_details_last_name']; ?></td>
                                                    <td><span class="badge badge-success rounded-pill d-inline"><?php echo $row['task_status']; ?></span></td>
                                                    <td>
                                                        <div class="action-eye">

                                                            <button type="button" class="task_assignee_table_id_update btn" data-task_assignee_table_id_update="<?php echo $row['task_assignee_table_id']; ?>" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#update_staff_details_modal">
                                                                <i class="uil uil-pen"></i>
                                                            </button>

                                                            <button type="button" class="task_assignee_table_id btn" data-task_assignee_table_id="<?php echo $row['task_assignee_table_id']; ?>" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#view_staff_details_modal">
                                                                <i class="uil uil-eye"></i>
                                                            </button>

                                                            <button type="button" class="task_assignee_table_id_comment btn" data-task_assignee_table_id_comment="<?php echo $row['task_assignee_table_id']; ?>" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#task_comments_modal">
                                                                <i class="uil uil-comment-lines"></i>
                                                            </button>


                                                        </div>
                                                    </td>
                                                </tr>

                                        <?php
                                            }
                                        }
                                        ?>




                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!--  View Staff Details Modal -->

        <div class="modal fade modal-lg" id="view_staff_details_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Task Details</h5>
                        <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="task_assignee_details_modal_id">
                        <!-- using ajax.php -->
                    </div>


                </div>
            </div>
        </div>



        <!-- task comments Modal -->

        <div class="modal fade modal-lg" id="task_comments_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Task Comments</h5>
                        <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                    </div>



                    <div class="modal-body" id="task_assignee_comment_modal_id">
                        <!-- using ajax.php -->

                    </div>


                    <div class="modal-footer">
                        <!-- form for comment -->

                        <form action="" id="task_comment_form_id" class="comment_form">
                            <div class="card-footer py-3 border-0" style="background-color: #f8f9fa;">
                                <div class="d-flex flex-start">
                                    <img class="rounded-circle shadow-1-strong me-3" src="images\user-img.jpg" alt="avatar" width="40" height="40" />
                                    <div data-mdb-input-init class="form-outline">
                                        <input type="hidden" id="comment_user_id" value="<?php echo $_SESSION['staff_login_id']; ?>">
                                        <textarea class="form-control" id="task_comment" rows="3" style="background: #fff;"></textarea>
                                        <label class="form-label" for="textAreaExample">Comment</label>
                                    </div>
                                </div>
                                <div class="float-end mt-2 pt-1">
                                    <button type="button" id="task_comment_send_btn" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-sm">Send Comment</button>
                                    <button type="button" id="task_comment_cancel_btn" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-primary btn-sm">Cancel</button>
                                </div>
                            </div>
                        </form>


                        <!-- form for reply -->

                        <form action="" id="task_comment_reply_form_id" class="comment_form">
                            <div class="card-footer py-3 border-0" style="background-color: #f8f9fa;">
                                <div class="d-flex flex-start">
                                    <img class="rounded-circle shadow-1-strong me-3" src="images\user-img.jpg" alt="avatar" width="40" height="40" />
                                    <div data-mdb-input-init class="form-outline">
                                        <input type="hidden" name="" id="reply_task_comment_table_id" value="">
                                        <input class="reply_to_name" type="text" name="reply_to_name" id="reply_to_name" value="@reply name" readonly />
                                        <textarea class="form-control" id="task_comment_reply" rows="3" style="background: #fff;"></textarea>
                                        <label class="form-label" for="textAreaExample">Reply Comment</label>
                                    </div>
                                </div>
                                <div class="float-end mt-2 pt-1">
                                    <button type="button" id="task_comment_reply_add_btn" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-sm">Send Comment</button>
                                    <button type="button" id="task_comment_reply_cancel_btn" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-primary btn-sm">Cancel</button>
                                </div>
                            </div>
                        </form>




                    </div>

                </div>
            </div>
        </div>



        <!--  Update Staff Details Modal -->

        <div class="modal fade modal-lg" id="update_staff_details_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Task Update</h5>
                        <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body" id="task_assignee_details_update_modal_id">
                        <!-- using ajax.php -->

                        <form class="row g-3 form-inner" id="">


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
                                <div class="form-outline" data-mdb-input-init>
                                    <input type="text" name="task_name" class="form-control" required />
                                    <label class="form-label">Task Name</label>
                                </div>
                            </div>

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
                                    <input type="time" class="form-control" name="tesk_due_time" required />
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
            </div>
        </div>


























    </main>











    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.0.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.2/js/dataTables.bootstrap5.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js"></script> -->
    <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.js"></script> -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.umd.min.js"></script>


    <!-- adding jquery cdn for ajax -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>



    <script>
        // Initialization for ES Users
        import {
            Modal,
            Ripple,
            initMDB
        } from "mdb-ui-kit";

        initMDB({
            Modal,
            Ripple
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#task_assignee_main_table').DataTable();
        });
    </script>
</body>

</html>