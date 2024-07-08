<?php
include("connection.php");
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}

$lead_project_table_id = mysqli_real_escape_string($conn, $_GET["id"]);
$lead_project_table_id_decode_url = urldecode($lead_project_table_id);
$lead_project_table_id_secure_decode = base64_decode($lead_project_table_id_decode_url);

function dateDiffInDays($date1, $date2)
{
    // Convert dates to timestamps
    $timestamp1 = strtotime($date1);
    $timestamp2 = strtotime($date2);

    // Calculate the difference in seconds
    $difference = $timestamp2 - $timestamp1;

    // Convert the difference to days
    $daysDifference = floor($difference / (60 * 60 * 24));

    return $daysDifference;
}




?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Project Details</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />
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

        a#upload_project_attachments_btn {
            cursor: pointer;
        }

        .attachment-box {
            margin-bottom: 0px;
        }

        span.team-badge {
            cursor: pointer;
        }

        .text-danger {
            --bs-text-opacity: 1;
            color: rgb(254 249 250) !important;
            background-color: red;
        }
    </style>

</head>

<body>

    <!--==================Sidebar Import Start=======================-->


    <?php

    include('sidebar.php');


    ?>




    <!--==================Sidebar Import End=======================-->


    <main id="main" class="main">


        <!--==================Header-topbar Import Start=======================-->

        <?php

        include('header-topbar.php');


        ?>
        <!--==================Header-topbar Import End=======================-->


        <div class="pagetitle">
            <h1>Project Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Project Details</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->


        <section class="project-details-area">
            <div class="row">

                <?php
                $sql = "SELECT * FROM lead_project_data_table JOIN lead_by_data_table ON lead_project_data_table.lead_project_lead_by_id = lead_by_data_table.lead_by_id JOIN lead_status_data_table ON lead_project_data_table.lead_project_lead_status_id = lead_status_data_table.lead_status_id JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id WHERE lead_project_table_id = {$lead_project_table_id_secure_decode}";
                $result = mysqli_query($conn, $sql) or die('query not run');
                if (mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_array($result);
                    $lead_project_start_date = $row['lead_project_start_date'];
                    $lead_project_deadline_date = $row['lead_project_deadline_date'];
                    $currentDate = date("Y-m-d");
                    $lead_project_total_days = dateDiffInDays($lead_project_start_date, $lead_project_deadline_date);
                    $lead_project_completed_days = dateDiffInDays($lead_project_start_date, $currentDate);

                    if ($lead_project_completed_days > $lead_project_total_days) {
                        $lead_project_completed_days = $lead_project_total_days;
                    }

                    if ($lead_project_total_days == 0) {
                        $project_deadline_percentage = 100;
                    } else {
                        $project_deadline_percentage = ($lead_project_completed_days / $lead_project_total_days) * 100;
                    }



                ?>
                    <!-------------- Project Details -------------->
                    <div class="col-md-8">

                        <div class="project-detail-type">
                            <div class="project-detail">
                                <div class="heading-areas">
                                    <div class="title">
                                        <img src="files/project_logo_img/<?php echo $row['lead_project_table_id'] . "/" . $row['lead_project_logo']; ?>" class="rounded-1" alt=" project">
                                        <div class="ms-15"><span class="badge text-outline-primary">In Process</span>
                                            <?php
                                            if ($row['lead_project_status'] == 0) {
                                            ?>
                                                <span class="badge disable_show_batch text-danger">Disable Project</span>
                                            <?php
                                            }
                                            ?>
                                            <h5 class="project-name">
                                                <?php echo $row['lead_project_name']; ?> </h5>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init="" data-mdb-ripple-init="" aria-expanded="false" data-mdb-dropdown-initialized="true">
                                            <i class="uil uil-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <li><a class="dropdown-item" href="edit-the-project.php?id=<?php echo $_GET['id']; ?>"><i class="uil uil-pen"></i> Edit</a></li>
                                            <li><a class="dropdown-item" href="task-assignee.php?id=<?php echo $_GET['id']; ?>"><i class="uil uil-users-alt"></i> Collaborators</a></li>
                                            <!-- <li><a class="dropdown-item" href="#"><i class="uil uil-folder-times"></i> Disable</a></li> -->
                                        </ul>
                                    </div>
                                </div>
                                <div class="project-detail-content">
                                    <span class="sub-label">Project Details:</span>
                                    <p> <?php echo $row['lead_project_description']; ?></p>


                                    <div id="project_progress_percentage_bar" style="display: none;">

                                        <!-- using load_project_progress_percentage_ba
                                        r fun to view this number -->

                                    </div>


                                    <div class="progress-bar-header">

                                        <span class="instruction-area"><i class="uil uil-calendar-alt"></i>
                                            Project-deadline <span class="project-deadline-date"> <?php echo $row['lead_project_deadline_date']; ?></span>
                                        </span>

                                        <span class="progress-deadline-target">
                                            <i class="uil uil-notes"></i>

                                            <span class="text-black">
                                                <?php echo $lead_project_completed_days; ?> Day
                                            </span>/

                                            <span>
                                                <?php echo $lead_project_total_days; ?> Day
                                            </span>
                                        </span>

                                    </div>

                                    <div>
                                        <div class='progress-bar-header'>
                                            <span>Project Deadline Bar:</span>
                                            <span class='progress-point'><?php echo number_format($project_deadline_percentage, 2); ?>%</span>
                                        </div>

                                        <div class='progress' role='progressbar' aria-label='Basic example' aria-valuenow='38' aria-valuemin='0' aria-valuemax='100'>
                                            <div class='progress-bar project_deadline_bar' style='width:<?php echo number_format($project_deadline_percentage, 2); ?>%'></div>
                                        </div>
                                    </div>

                                </div>
                                <div class="project-info">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="info-card">
                                                <div class="icon">
                                                    <i class="uil uil-chart-bar"></i>
                                                </div>
                                                <div class="content">
                                                    <h4>Total Task:</h4>
                                                    <p id="project_total_task_id">
                                                        <!-- using load_project_total_task fun to view this number -->
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="info-card">
                                                <div class="icon">
                                                    <i class="uil uil-chart-bar"></i>
                                                </div>

                                                <div class="content">
                                                    <h4>Completed Task:</h4>
                                                    <p id="project_total_completed_task_id">
                                                        <!-- using load_project_total_completed_task fun to view this number -->
                                                    </p>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="info-card">
                                                <div class="icon">
                                                    <i class="uil uil-chart-bar"></i>
                                                </div>
                                                <div class="content">
                                                    <h4>Total Budget:</h4>
                                                    <p>$<?php echo $row['lead_project_deal_amount']; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="info-card">
                                                <div class="icon">
                                                    <i class="uil uil-chart-bar"></i>
                                                </div>
                                                <div class="content">
                                                    <h4>Duration:</h4>
                                                    <p><?php echo $lead_project_total_days; ?> Day's</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>



                    </div>
                <?php
                }
                ?>

                <!-- progress and budget charts plugin -->
                <div class="col-md-4">
                    <div class="piechart-area-project-details">
                        <div class="piechart-1">
                            <h3>Progress Chart</h3>
                            <canvas id="myChart1"></canvas>
                        </div>
                        <div class="piechart-2">
                            <h3>Budget Chart</h3>
                            <canvas id="myChart2"></canvas>
                        </div>
                    </div>
                </div>

                <!-------------- team mamber area -------------->
                <div class="col-md-4">

                    <div class="meeting-area">
                        <div class="heading-area-report">
                            <div class="heading-box">
                                <h2 class="total-icome-heading">Team Members</h2>
                            </div>
                            <!-- <div class="heading-box1">
                                <div class="dropdown">
                                    <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init="" data-mdb-ripple-init="" aria-expanded="false" data-mdb-dropdown-initialized="true">
                                        <i class="uil uil-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                    </ul>
                                </div>
                            </div> -->
                        </div>

                        <div class="team-body comment-scroll" id="task_staff_table_id">
                            <!-- using load_project_team_staff_table fun to load it  -->
                        </div>
                    </div>

                </div>

                <!--------------- add task area ---------------->
                <div class="col-md-4">
                    <div class="task-area">
                        <div class="task-area-header">
                            <h3>Task List</h3>
                            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Add new task</button>
                        </div>

                        <div class="task-area-content comment-scroll" id="task_list_table_id">
                            <!-- using ajax.php calling fun load_task_list_table(); -->
                        </div>

                    </div>

                </div>

                <!------------- project Attachments ------------>
                <div class="col-md-4">
                    <div class="task-area">

                        <div class="task-area-header">
                            <form id="upload_project_attachments_form_id">
                                <h3>Attachments</h3>
                                <input type="file" name="project_attachments_path[]" id="project_attachments_path" multiple>
                                <input type="hidden" id="project_attachments_lead_project_table_id" name="project_attachments_lead_project_table_id" value="<?php echo $lead_project_table_id_secure_decode; ?>">
                                <p><a id="upload_project_attachments_btn">Upload New File</a></p>
                            </form>
                        </div>

                        <div class="comment-scroll" id="project_attachments_table_id">
                            <!-- using ajax.php as load fun to view -->

                        </div>



                    </div>
                </div>

                <!------------- Activity Timeline -------------->
                <div class="col-md-4">
                    <div class="activity-timeline-area">

                        <div class="heading-areas">
                            <h2>Activity Timeline</h2>
                            <div class="dropdown">
                                <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init="" data-mdb-ripple-init="" aria-expanded="false" data-mdb-dropdown-initialized="true">
                                    <i class="uil uil-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                                    <li><a class="dropdown-item" href="#">Another action</a></li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </div>
                        </div>

                        <ul class="main-activity comment-scroll" id="project_activity_log_view_id">
                            <!-- using load_project_activity_log fun to view activity log -->
                        </ul>
                    </div>
                </div>

                <!--------------- Meeting area ----------------->
                <div class="col-md-12 col-lg-12 col-xl-4">

                    <div class="meeting-area">
                        <div class="heading-area-report">
                            <div class="heading-box">
                                <h2 class="total-icome-heading">Meeting Schedule</h2>
                            </div>

                            <div class="heading-box1">
                                <div class="dropdown">
                                    <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init="" data-mdb-ripple-init="" aria-expanded="false" data-mdb-dropdown-initialized="true">
                                        <i class="uil uil-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="view-meeting.php">View All</a></li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                        <div class="team-body comment-scroll">

                            <?php
                            $sql1 = "SELECT meeting_title,meeting_date,meeting_data_table_id FROM meeting_data_table WHERE meeting_type_id = 3 AND meeting_with_id = '$lead_project_table_id_secure_decode'";
                            $result1 = mysqli_query($conn, $sql1);
                            if (mysqli_num_rows($result1) > 0) {
                                while ($row1 = mysqli_fetch_assoc($result1)) {
                            ?>
                                    <div class="team-box mb-3">
                                        <div class="team-img">
                                            <img src="images\icons\online-meeting.png" alt="">
                                            <div class="team-box-content">
                                                <h4><?php echo $row1['meeting_title']; ?></h4>
                                                <p><i class="uil uil-schedule"></i> <?php echo $row1['meeting_date']; ?></p>
                                            </div>
                                        </div>

                                        <div class="team-request">
                                            <a class='meeting_data_table_id_class_btn' data-meeting_data_table_id='<?php echo $row1['meeting_data_table_id']; ?>' data-bs-toggle='modal' data-bs-target='#meeting_data_modal'>
                                                <span class="team-badge">View</span>
                                            </a>

                                        </div>
                                    </div>

                            <?php

                                }
                            }

                            ?>


                        </div>
                        
                    </div>
                </div>

                <!--------------- comment area ----------------->
                <div class="col-md-12">

                    <div class="comment-area">
                        <div class="comment-heading">
                            <h3>Comment (<span>13</span>)</h3>
                        </div>

                        <div class="comment-scroll" id="project_comment_box_id">

                            <!-- using load_project_comment fun to load comments -->

                        </div>



                        <form id="project_comment_add_form_id">

                            <div class="write-your-comment">
                                <div class="write-comment">
                                    <input type="text" id="project_comment" name="project_comment" class="input-comment d-block w-100" placeholder="Type your message here">
                                    <input type="file" name="project_comment_attachments[]" id="project_comment_file_add" style="display: none;" multiple>
                                    <input type="hidden" name="project_comment_lp_table_id" value="<?php echo $lead_project_table_id_secure_decode ?>">

                                </div>
                                <div class="buttons-list">
                                    <!-- <button type="button" class="project-comment-btn"><i class="uil uil-images"></i></button> -->

                                    <button type="button" id="project_comment_file_add_btn" class="project-comment-btn"><i class="uil uil-paperclip"></i></button>
                                    <button type="button" id="project_comment_add_btn_id" class="project-comment-btn-send"><i class="fa-regular fa-paper-plane"></i></button>
                                </div>
                            </div>

                        </form>


                        <form id="project_comment_reply_add_form_id" style="display: none;">

                            <div class="write-your-comment">
                                <div class="write-comment">
                                    <!-- <input type="text"  value="@user_name" readonly> -->
                                    <span>@</span><span id="project_main_comment_reply_to_name">username</span>
                                    <input type="text" id="project_comment_reply" name="project_comment_reply" class="input-comment d-block w-100" placeholder="Type your message here">
                                    <input type="file" name="project_comment_attachments_reply[]" id="project_comment_file_add_reply" style="display: none;" multiple>
                                    <input type="hidden" id="project_comment_table_id_reply" name="reply_project_comment_table_id" value="">
                                    <input type="hidden" id="project_comment_staff_login_id_reply" name="reply_project_comment_staff_login_id" value="">

                                </div>
                                <div class="buttons-list">

                                    <button type="button" id="project_comment_file_add_btn_reply" class="project-comment-btn"><i class="uil uil-paperclip"></i></button>
                                    <button type="button" id="project_comment_add_reply_btn_id" class="project-comment-btn-send"><i class="fa-regular fa-paper-plane"></i></button>
                                    <button type="button" id="project_comment_reply_cancel_btn" class="project-comment-btn"><i class="uil uil-times-circle"></i></button>
                                </div>
                            </div>

                        </form>



                    </div>

                </div>

            </div>
        </section>





    </main>



    <!---------------------- add task model ---------------------->
    <div class="offcanvas offcanvas-add-task  offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasRightLabel">Add New Task</h5>
            <button type="button" id="add_task_close_btn_id" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="add-task-form">

                <form class="row g-3 form-inner" id="task_assignee_form_id">

                    <?php
                    $sql1 = "SELECT lead_project_name FROM lead_project_data_table WHERE lead_project_table_id ='$lead_project_table_id_secure_decode'";
                    $result1 = mysqli_query($conn, $sql1) or die('query not run');
                    if (mysqli_num_rows($result1) > 0) {
                        $row1 = mysqli_fetch_array($result1);
                    ?>

                        <div class=" col-md-12">
                            <div class="form-outline">
                                <!-- using task_assignee_project_id in many forms to load diff diff portion of this page -->
                                <!-- important -->
                                <input type="hidden" id="task_assignee_project_id" name="task_assignee_project_id" value="<?php echo $lead_project_table_id_secure_decode ?>" class="form-control" required />
                                <!-- important -->
                                <input type="text" name="" value="<?php echo $row1['lead_project_name']; ?>" class="form-control" required readonly />
                                <label class="form-label">Project Name</label>
                            </div>
                        </div>

                    <?php
                    }
                    ?>


                    <div class=" col-md-12">
                        <div class="form-outline">
                            <input type="text" name="task_name" class="form-control" required />
                            <label class="form-label">Task Name</label>
                        </div>
                    </div>

                    <div class="col-md-12">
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

                    <div class="col-md-12">
                        <div class="form-outline">
                            <input type="file" name="task_attachments[]" class="form-control" id="" required multiple />
                            <label for="" class="form-label">Attachments</label>
                        </div>
                    </div>


                    <div class="col-md-12">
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


                    <div class="col-md-12">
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

                    <div class="col-md-12">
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


    <!-- View Task Details Modal -->
    <div class="modal fade modal-fullscreen-lg-down" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Task Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="task_assignee_details_modal_id">
                    <!-- using ajax.php -->
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div class="modal fade modal-fullscreen-lg-down" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Task Update</h1>
                    <button type="button" id="edit_task_close_btn" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form class='row g-3 form-inner' id='task_assignee_update_form_id'>
                        <!-- using ajax.php -->

                    </form>

                </div>

            </div>
        </div>
    </div>

    <!-- Task Comment Modal -->
    <div class="modal fade  " id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Task Comments</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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

    <!-- View Project Meeting Details Modal -->
    <div class="modal fade modal-fullscreen-lg-down" id="meeting_data_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Task Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="project_meeting_data_model_id">
                    <!-- using ajax.php -->
                </div>
            </div>
        </div>
    </div>



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>


    <!-- adding cdn jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>


    <!-- select2 mltiple selector js link -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <?php
    $sql3 = "SELECT lead_project_amount_recieved,lead_project_amount_pending FROM lead_project_data_table WHERE lead_project_table_id = '$lead_project_table_id_secure_decode'";
    $result3 = mysqli_query($conn, $sql3);


    ?>

    <script>
        const ctx1 = document.getElementById('myChart1').getContext('2d');
        const ctx2 = document.getElementById('myChart2').getContext('2d');

        const projectProgressChart = new Chart(ctx1, {
            type: 'pie',
            data: {
                labels: ['pending', 'completed'],
                datasets: [{
                    label: 'Task',
                    data: [0, 0], // Initialize with 0 values
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)'
                    ],
                    hoverOffset: 4
                }]
            }
        });

        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Panding Amount', 'Recived Amount'],
                datasets: [{
                    label: 'Amount',
                    data: [<?php if (mysqli_num_rows($result3) > 0) {
                                $row3 = mysqli_fetch_assoc($result3);
                                $lead_project_amount_recieved = $row3['lead_project_amount_recieved'];
                                $lead_project_amount_pending = $row3['lead_project_amount_pending'];

                                echo "$lead_project_amount_pending, $lead_project_amount_recieved";
                            } else {
                                echo 0, 0;
                            } ?>],
                    backgroundColor: [
                        'rgb(255, 205, 86)',
                        'rgb(0, 185, 114)',

                    ],
                    hoverOffset: 4
                }]
            }
        });
    </script>

    <script>
        $("#collaborator_select_id").select2({});

        $("#project_comment_file_add_btn").on("click", function() {
            $("#project_comment_file_add").click();

        });

        $("#project_comment_file_add_btn_reply").on("click", function() {
            $("#project_comment_file_add_reply").click();

        });
    </script>








</body>

</html>