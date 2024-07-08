<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
    {
    header("Location: login.php");
    }
include ("connection.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profile</title>
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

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
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet" />
    <style>
        .profile-cover__img {
            display: flex;
            border-radius: 11px;
            z-index: 1;
            /* border: 1px solid #edebeb !important; */
            background-color: #fff !important;
            padding: 0;
        }

        .profile-cover__img .card-body {
            flex: 1 1 auto;
            padding: 1.25rem;
            margin: 0;
            position: relative;
        }

        .profile-cover__img .profile-img-1 {
            position: relative;
            display: inline-block;
        }

        .profile-cover__img .profile-img-1 img {
            /* border: 1px solid #017e90; */
            border-radius: 0;
            /* Changed from 50% to 0 to make the image square */
            width: 7rem;
            height: 7rem;
        }

        .profile-cover__img .profile-img-1 .avatar-icons {
            inset-block-end: 2%;
            inset-inline-end: 0.4rem;
        }

        .tx-fixed-white {
            color: #ffffff !important;
        }

        .bg-primary {
            background-color: #19aeff !important;
        }

        .avatar-icons {
            position: absolute;
            inset-block-end: -10%;
            inset-inline-end: -0.5rem;
            width: 1.5rem;
            height: 1.5rem;
            font-size: 0.7rem;
            border: 1px solid #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-photo {
            position: absolute;
            opacity: 0;
            height: 100%;
            width: 100%;
        }

        .btn-info {
            color: #ffffff !important;
            background: #19aeff !important;
            border-color: #19aeff;
            font-size: 12px;
            margin: 5px 0px 5px 0px;
        }

        .btn-primary:hover {
            color: #fff;
            background-color: #00a5a2 !important;
            border-color: #00a5a2 !important;
            opacity: 0.8;
        }

        .btn-primary {
            color: #fff;
            background-color: #00a5a2 !important;
            border-color: #00a5a2 !important;
            font-size: 12px;
        }

        .btn-list>.btn:not(:last-child),
        .btn-list>.button-slide-out__above:not(:last-child),
        .btn-list>.dropdown:not(:last-child) {
            margin-inline-end: 0.5rem;
        }

        .btn {
            box-shadow: none !important;
        }
    </style>
</head>

<body>
    <!--==================Sidebar Import Start=======================-->


    <?php

    include ('sidebar.php');


    ?>




    <!--==================Sidebar Import End=======================-->

    <!--==================Header-topbar Import Start=======================-->

    <?php

include ('header-topbar.php');


?>
<!--==================Header-topbar Import End=======================-->



    <main id="main" class="main">

        

        <div class="pagetitle">
            <h1>Profile</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->


        <section class="profile-area">
            <div class="profile-inner">
                <div class="card text-center shadow-none border profile-cover__img">
                    <?php
                    $sql2 = "SELECT * FROM staff_details_data_table JOIN staff_login_data_table ON staff_login_data_table.staff_login_id = staff_details_data_table.staff_details_login_id WHERE staff_login_id = '$_SESSION[staff_login_id]'";
                    $result2 = mysqli_query($conn, $sql2) or die('query not run');
                    if (mysqli_num_rows($result2) > 0)
                        {
                        $row2 = mysqli_fetch_assoc($result2);
                        ?>

                        <form action="personal_img_update.php" method="POST" enctype="multipart/form-data">
                            <div class="profile-img-area">
                                <div class="profile-img-1">
                                    <img src="images/<?php echo $_SESSION['staff_login_id'];
                                    echo "/" . $row2['sphoto']; ?>" alt="img" id="profile-img" />

                                    <a aria-label="anchor" href="#"
                                        class="rounded-pill avatar-icons bg-primary tx-fixed-white p-2">
                                        <input type="file" name="sphoto" class="input-photo" id="profile-change" />
                                        <input type="hidden" name="sphoto_old" value="<?php echo $row2['sphoto']; ?>" />
                                        <i class="fa-solid fa-camera"></i>
                                    </a>

                                </div>
                                <div>
                                    <button type="submit" name="img_savebtn" class="btn btn-sm btn-info">Save Image</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php
                        }
                    ?>
                <!-- staff_details_first_name,staff_details_last_name,staff_details_phone_no,staff_details_address -->
                <?php
                $sql = "SELECT * FROM staff_details_data_table JOIN staff_login_data_table ON staff_login_data_table.staff_login_id = staff_details_data_table.staff_details_login_id WHERE staff_login_id = '$_SESSION[staff_login_id]'";

                $result = mysqli_query($conn, $sql) or die('query not run');
                if (mysqli_num_rows($result) > 0)
                    {
                    $row = mysqli_fetch_assoc($result);
                    ?>
                    <div class="profile-details">
                        <h1> <?php echo $row['staff_details_first_name'] . ' ' . $row['staff_details_last_name']; ?></h1>
                        <?php
                        $sql1 = "SELECT * FROM team_data_table JOIN branch_data_table ON branch_data_table.branch_id = team_data_table.team_staff_branch_id JOIN staff_type_data_table ON staff_type_data_table.staff_type_id = team_data_table.team_staff_type_id";

                        $result1 = mysqli_query($conn, $sql1) or die('query not run');
                        if (mysqli_num_rows($result1) > 0)
                            {
                            $row1 = mysqli_fetch_assoc($result1);
                            ?>
                            <p> <span class="user-designation"><i class="bi bi-droplet-half"></i>
                                    <?php echo $row1['staff_type_name']; ?> </span>
                                <span class="user-location"><i class="uil uil-map-marker"></i>
                                    <?php echo $row1['branch_name']; ?></span>
                                <!-- <span class="user-joining"><i class="uil uil-schedule"></i> Joined Dec 2023</span> -->
                            </p>
                        </div>

                        <div class="profile-setting">
                            <div class="dropdown">
                                <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init
                                    data-mdb-ripple-init aria-expanded="false">
                                    <i class="uil uil-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <li><a class="dropdown-item" href="edit-profile.php">Edit Profile</a></li>
                                </ul>
                            </div>

                        </div>
                        <?php
                            }
                    }
                ?>
            </div>
        </section>




        <section class="tabs-area">
            <!-- Tabs navs -->
            <ul class="nav nav-tabs mb-3" id="ex-with-icons" role="tablist">
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link active" id="ex-with-icons-tab-1" href="#ex-with-icons-tabs-1"
                        role="tab" aria-controls="ex-with-icons-tabs-1" aria-selected="true"><i
                            class="uil uil-user"></i>Profile</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="ex-with-icons-tab-2" href="#ex-with-icons-tabs-2"
                        role="tab" aria-controls="ex-with-icons-tabs-2" aria-selected="false"><i
                            class="bi bi-people"></i>Teams</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="ex-with-icons-tab-3" href="#ex-with-icons-tabs-3"
                        role="tab" aria-controls="ex-with-icons-tabs-3" aria-selected="false"><i
                            class="uil uil-apps"></i>Projects</a>
                </li>



            </ul>
            <!-- Tabs navs -->

            <!-- Tabs content -->
            <div class="tab-content" id="ex-with-icons-content">
                <div class="tab-pane fade show active" id="ex-with-icons-tabs-1" role="tabpanel"
                    aria-labelledby="ex-with-icons-tab-1">

                    <section class="profile-about-area">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="profile-about">
                                    <h2>About</h2>
                                    <ul>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Full Name: <span
                                                class="profile-name">
                                                <?php echo $row['staff_details_first_name'] . ' ' . $row['staff_details_last_name']; ?></span>
                                        </li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Status: <span
                                                class="profile-name"> Active</span></li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Role: <span
                                                class="profile-name"> <?php echo $row1['staff_type_name']; ?></span>
                                        </li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Branch <span
                                                class="profile-name"> <?php echo $row1['branch_name']; ?></span></li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Languages: <span
                                                class="profile-name"> English, Hindi</span></li>

                                    </ul>
                                    <hr>
                                    <h2>Contacts</h2>
                                    <ul>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Contact: <span
                                                class="profile-name"><?php echo $row['staff_details_phone_no']; ?></span>
                                        </li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Address: <span
                                                class="profile-name"><?php echo $row['staff_details_address']; ?></span>
                                        </li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Email: <span
                                                class="profile-name"> <?php echo $row['staff_login_email']; ?></span>
                                        </li>
                                    </ul>
                                    <hr>
                                    <h2>Teams</h2>
                                    <ul>
                                        <p><?php echo $row1['staff_type_name']; ?> Team</p>
                                        <!-- <p>Front Developer Developer(106 Members)</p> -->
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="activity-timeline-area">
                                    <div class="heading-areas">
                                        <h2>Activity Timeline</h2>
                                        <div class="dropdown">
                                            <button class="profile-edit-btn" id="dropdownMenuButton"
                                                data-mdb-dropdown-init="" data-mdb-ripple-init="" aria-expanded="false"
                                                data-mdb-dropdown-initialized="true">
                                                <i class="uil uil-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                                            </ul>
                                        </div>
                                    </div>


                                    <ul class="main-activity comment-scroll" id="profile_activity_log_view_id">
                                        <input type="hidden" id="logged_in_user_id"
                                            value="<?php echo htmlspecialchars($logged_in_user_id); ?>">
                                        <!-- using load_profile_activity_log fun to view activity log -->
                                    </ul>
                                </div>

                            </div>

                            <div class="col-md-5 col-lg-5 col-xl-4">
                                <div class="overview-area">
                                    <h2>Overview</h2>
                                    <ul>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Task Compiled:
                                            <span class="profile-name"></span>
                                        </li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Connections:
                                            <span class="profile-name"> 500</span>
                                        </li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Project Compiled:
                                            <span class="profile-name"> 146k</span>
                                        </li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Task Compiled:
                                            <span class="profile-name"> 150k</span>
                                        </li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Project Compiled:
                                            <span class="profile-name"> 180k</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-7 col-lg-7 col-xl-4">
                                <div class="connection-area">
                                    <div class="connection-header">
                                        <h2>Meetings
                                        </h2>
                                        <div class="dropdown">
                                            <button class="profile-edit-btn" id="dropdownMenuButton"
                                                data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                                                <i class="uil uil-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                                            </ul>
                                        </div>
                                    </div>


                                    <div class="connections-body">
                                       
                                                <?php
                                                $logged_in_user_id = $_SESSION['staff_login_id'];
                                                $sql1 = "SELECT * FROM meeting_with_staff_data JOIN meeting_data_table ON meeting_data_table.meeting_data_table_id = meeting_with_staff_data.meeting_with_staff_meeting_data_table_id   WHERE  meeting_with_staff_login_id = '$logged_in_user_id'";
                                                $result1 = mysqli_query($conn, $sql1);
                                                if (mysqli_num_rows($result1) > 0)
                                                    {
                                                    while ($row1 = mysqli_fetch_assoc($result1))
                                                        {
                                                        ?>
                                                        <div class="connection-box mb-3">
                                                        <div class="connection-img">
                                                                <img src="images\icons\meeting.png" alt="">
                                                                <div class="team-box-content">
                                                                    <h4><?php echo $row1['meeting_title']; ?></h4>
                                                                    <p><i class="uil uil-schedule"></i>
                                                                        <?php echo $row1['meeting_date']; ?></p>
                                                                </div>
                                                            </div>

                                                            <div class="team-request">
                                                                <a class='meeting_data_table_id_class_btn'
                                                                    data-meeting_data_table_id='<?php echo $row1['meeting_data_table_id']; ?>'
                                                                    data-bs-toggle='modal' data-bs-target='#meeting_data_modal'>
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

                            <div class="col-md-12 col-lg-12 col-xl-4">
                                <div class="team-area">
                                    
                                            <div class="team-header">
                                                <h2>Projects And Teams</h2>

                                                <div class="dropdown">
                                                    <button class="profile-edit-btn" id="dropdownMenuButton"
                                                        data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                                                        <i class="uil uil-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="team-body">
                                            <?php
                                    // Ensure the session is started and the user ID is available
                                    $logged_in_user_id = $_SESSION['staff_login_id'];

                                    // Modified SQL query to filter projects by the logged-in user's ID and count tasks
                                    $sql = "SELECT DISTINCT lead_project_data_table.lead_project_table_id, lead_project_logo, lead_project_name, client_name, lead_status, lead_project_deal_amount, lead_project_deadline_date, lead_project_status_id, lead_project_description, 
                                    (SELECT COUNT(*) FROM task_assignee_data WHERE task_assignee_project_id = lead_project_data_table.lead_project_table_id) AS total_tasks, 
                                   (SELECT COUNT(*) FROM task_assignee_data WHERE task_assignee_project_id = lead_project_data_table.lead_project_table_id AND task_status_id = '1') AS completed_tasks
                                  FROM lead_project_data_table 
                                 JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id 
                                  JOIN lead_status_data_table ON lead_status_data_table.lead_status_id = lead_project_data_table.lead_project_lead_status_id 
                                 JOIN task_assignee_data ON task_assignee_data.task_assignee_project_id = lead_project_data_table.lead_project_table_id 
                                 WHERE lead_status_data_table.lead_status_id = 3 
                                   AND lead_project_data_table.lead_project_status = 1 
                                   AND task_assignee_data.task_assignee_id = '$logged_in_user_id'";

                                    $result = mysqli_query($conn, $sql) or die("query not run");
                                    if (mysqli_num_rows($result) > 0)
                                        {
                                        while ($row = mysqli_fetch_assoc($result))
                                            {
                                            $id_secure = $row["lead_project_table_id"];
                                            $id_secure_url = urlencode($id_secure);
                                            $id_secure_code = base64_encode($id_secure_url);

                                            $total_tasks = $row['total_tasks'];
                                            $completed_tasks = $row['completed_tasks'];
                                            $completion_percentage = ($total_tasks > 0) ? ($completed_tasks / $total_tasks) * 100 : 0;
                                            ?>

                                                <h3><img src="files/project_logo_img/<?php echo $row['lead_project_table_id'] . "/" . $row['lead_project_logo']; ?>"
                                                        alt="" style="width: 45px; height: 45px"
                                                        class="rounded-circle" /><?php echo $row['lead_project_name'] ?></h3>

                                                <?php
                                                // Fetch team members for the current project
                                                $team_sql = "SELECT * FROM task_assignee_data JOIN staff_details_data_table ON task_assignee_data.task_assignee_id = staff_details_data_table.staff_details_login_id
                                 WHERE task_assignee_project_id = '{$row['lead_project_table_id']}'";
                                                $sql1 = "SELECT * FROM team_data_table JOIN branch_data_table ON branch_data_table.branch_id = team_data_table.team_staff_branch_id JOIN staff_type_data_table ON staff_type_data_table.staff_type_id = team_data_table.team_staff_type_id";
                                                $team_result = mysqli_query($conn, $team_sql) or die("query not run");

                                                if (mysqli_num_rows($team_result) > 0)
                                                    {
                                                    while ($team_row = mysqli_fetch_assoc($team_result))
                                                        {

                                                        $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                                        if (mysqli_num_rows($result1) > 0)
                                                            {
                                                            $row1 = mysqli_fetch_assoc($result1);


                                                            ?>
                                                            <div class="team-box mb-3">
                                                                <div class="team-img">
                                                                    <img src="images/react.png" alt="">
                                                                    <div class="team-box-content">
                                                                        <h4><?php echo $team_row['staff_details_first_name'] ?>
                                                                            <?php echo $team_row['staff_details_last_name'] ?>
                                                                        </h4>
                                                                    </div>
                                                                </div>
                                                                <div class="team-request">
                                                                    <span class="team-badge"><?php echo $row1['staff_type_name'] ?></span>
                                                                </div>
                                                            </div>
                                                            <?php
                                                            }
                                                        }
                                                    } else
                                                    {
                                                    echo "<p>No team members found for this project.</p>";
                                                    }
                                                ?>
                                                 <?php
                                            }
                                        }
                                    ?>


                                            </div>
                                           
                                </div>
                            </div>

                        </div>
                    </section>

                    <section class="lead-project-table">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="main-table">
                                    <h2 class="table-heading">User's Project List</h2>
                                    
                                            <div class="lead-table">
                                                <div class="table-reponsive box">
                                                    <table id="example" class="table table-striped" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th>Project Name</th>
                                                                <th>Client Name</th>
                                                                <th>Budget</th>
                                                                <th>Total Tasks</th>
                                                                <th>Task Completed </th>
                                                                <th>Due Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
                                    // Ensure the session is started and the user ID is available
                                    $logged_in_user_id = $_SESSION['staff_login_id'];

                                    // Modified SQL query to filter projects by the logged-in user's ID and count tasks
                                    $sql = "SELECT DISTINCT lead_project_data_table.lead_project_table_id, lead_project_logo, lead_project_name, client_name, lead_status, lead_project_deal_amount, lead_project_deadline_date, lead_project_status_id, lead_project_description, 
                    (SELECT COUNT(*) FROM task_assignee_data WHERE task_assignee_project_id = lead_project_data_table.lead_project_table_id) AS total_tasks, 
                    (SELECT COUNT(*) FROM task_assignee_data WHERE task_assignee_project_id = lead_project_data_table.lead_project_table_id AND task_status_id = '1') AS completed_tasks
                    FROM lead_project_data_table 
                    JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id 
                    JOIN lead_status_data_table ON lead_status_data_table.lead_status_id = lead_project_data_table.lead_project_lead_status_id 
                    JOIN task_assignee_data ON task_assignee_data.task_assignee_project_id = lead_project_data_table.lead_project_table_id 
                    WHERE lead_status_data_table.lead_status_id = 3 
                    AND lead_project_data_table.lead_project_status = 1 
                    AND task_assignee_data.task_assignee_id = '$logged_in_user_id'";

                                    $result = mysqli_query($conn, $sql) or die("query not run");
                                    if (mysqli_num_rows($result) > 0)
                                        {
                                        while ($row = mysqli_fetch_assoc($result))
                                            {
                                            $id_secure = $row["lead_project_table_id"];
                                            $id_secure_url = urlencode($id_secure);
                                            $id_secure_code = base64_encode($id_secure_url);


                                            $total_tasks = $row['total_tasks'];
                                            $completed_tasks = $row['completed_tasks'];
                                            $completion_percentage = ($total_tasks > 0) ? ($completed_tasks / $total_tasks) * 100 : 0;
                                            ?>
                                                            <tr>
                                                                <td>
                                                                    <div class="projects-heading">
                                                                        <h3><?php echo $row['lead_project_name'] ?></h3>
                                                                        <!-- <p>UI/UX Project</p> -->
                                                                    </div>
                                                                </td>
                                                                <td><?php echo $row['client_name'] ?></td>
                                                                <td>
                                                                    <?php echo $row['lead_project_deal_amount'] ?>
                                                                </td>
                                                                <td> <?php echo $total_tasks; ?></td>
                                                                <td> <?php echo $completed_tasks; ?></td>
                                                                <td><?php echo $row['lead_project_deadline_date'] ?></td>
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
                </div>

                <div class="tab-pane fade" id="ex-with-icons-tabs-2" role="tabpanel"
                    aria-labelledby="ex-with-icons-tab-2">
                    <?php
                    // Assuming you have the logged-in user's staff_login_id stored in a variable $logged_in_staff_login_id
                    $logged_in_staff_login_id = $_SESSION['staff_login_id']; // or however you retrieve it
                    
                    // Query to get the branch_id for the logged-in user
                    $sql1 = "SELECT team_staff_branch_id,team_staff_member_login_id FROM team_data_table WHERE team_staff_member_login_id = ?";
                    $stmt1 = $conn->prepare($sql1);
                    $stmt1->bind_param('s', $logged_in_staff_login_id);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();

                    if ($result1->num_rows > 0)
                        {
                        $row1 = $result1->fetch_assoc();
                        $logged_in_branch_id = $row1['team_staff_branch_id'];

                        // Query to get branch details for the logged-in user's branch
                        $sql2 = "SELECT branch_id, branch_name FROM branch_data_table WHERE branch_id = ?";
                        $stmt2 = $conn->prepare($sql2);
                        $stmt2->bind_param('s', $logged_in_branch_id);
                        $stmt2->execute();
                        $result2 = $stmt2->get_result();

                        if ($result2->num_rows > 0)
                            {
                            while ($row2 = $result2->fetch_assoc())
                                {
                                $branch_id_secure = $row2["branch_id"];
                                $branch_id_secure_url = urlencode($branch_id_secure);
                                $branch_id_secure_code = base64_encode($branch_id_secure_url);
                                ?>
                                <div class="tab-pane fade show" id="ex-with-icons-tabs-<?php echo $row2['branch_id']; ?>"
                                    role="tabpanel" aria-labelledby="ex-with-icons-tab-<?php echo $row2['branch_id']; ?>">
                                    <?php
                                    $sql3 = "SELECT staff_type_id, staff_type_name FROM staff_type_data_table";
                                    $result3 = $conn->query($sql3);

                                    if ($result3->num_rows > 0)
                                        {
                                        while ($row3 = $result3->fetch_assoc())
                                            {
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
                                                                $sql4 = "SELECT COUNT(team_staff_member_login_id) AS total_users FROM team_data_table WHERE team_staff_branch_id = ? AND team_staff_type_id = ?";
                                                                $stmt4 = $conn->prepare($sql4);
                                                                $stmt4->bind_param('ss', $row2['branch_id'], $row3['staff_type_id']);
                                                                $stmt4->execute();
                                                                $result4 = $stmt4->get_result();
                                                                $row4 = $result4->fetch_assoc();
                                                                ?>
                                                                <p class="mb-0">Total <?php echo $row4['total_users']; ?> users</p>
                                                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                                                    <?php
                                                                    $sql5 = "SELECT staff_details_first_name, staff_details_last_name 
                                                             FROM team_data_table 
                                                             JOIN staff_details_data_table 
                                                             ON staff_details_data_table.staff_details_login_id = team_data_table.team_staff_member_login_id 
                                                             WHERE team_staff_branch_id = ? 
                                                             AND team_staff_type_id = ? 
                                                             LIMIT 3";
                                                                    $stmt5 = $conn->prepare($sql5);
                                                                    $stmt5->bind_param('ss', $row2['branch_id'], $row3['staff_type_id']);
                                                                    $stmt5->execute();
                                                                    $result5 = $stmt5->get_result();
                                                                    if ($result5->num_rows > 0)
                                                                        {
                                                                        while ($row5 = $result5->fetch_assoc())
                                                                            {
                                                                            ?>
                                                                            <li class="avatar pull-up">
                                                                                <img class="rounded-circle" src="images/user-img1.png" alt="Avatar"
                                                                                    data-mdb-ripple-init data-mdb-tooltip-init
                                                                                    data-mdb-placement="top"
                                                                                    title="<?php echo $row5['staff_details_first_name'] . " " . $row5['staff_details_last_name']; ?>">
                                                                            </li>
                                                                            <?php
                                                                            }
                                                                        }
                                                                    ?>
                                                                    <?php
                                                                    if ($row4['total_users'] > 3)
                                                                        {
                                                                        $total_users = $row4['total_users'] - 3;
                                                                        ?>
                                                                        <li class="avatar">
                                                                            <span class="avatar-initial rounded-circle" data-bs-toggle="tooltip"
                                                                                data-mdb-ripple-init data-mdb-tooltip-init
                                                                                data-mdb-placement="bottom"
                                                                                title="<?php echo $total_users; ?> more">+<?php echo $total_users; ?></span>
                                                                        </li>
                                                                        <?php
                                                                        }
                                                                    ?>
                                                                </ul>
                                                            </div>
                                                            <div class="d-flex justify-content-between align-items-end">
                                                                <div class="role-heading">
                                                                    <h5 class="mb-1">
                                                                        <?php echo $row3['staff_type_name']; ?>(<?php echo $row2['branch_name']; ?>)
                                                                    </h5>
                                                                    <a href="team_edit.php?staff_type_id=<?php echo $staff_type_id_secure_code; ?>&branch_id=<?php echo $branch_id_secure_code; ?>"
                                                                        class="role-edit-modal"><span>Edit Role</span></a>

                                                                </div>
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
                        }
                    ?>
                </div>

                <div class="tab-pane fade" id="ex-with-icons-tabs-3" role="tabpanel"
                    aria-labelledby="ex-with-icons-tab-3">

                    <?php
                    // Ensure the session is started and the user ID is available
                    $logged_in_user_id = $_SESSION['staff_login_id'];

                    // Modified SQL query to filter projects by the logged-in user's ID and count tasks
                    $sql = "SELECT DISTINCT lead_project_data_table.lead_project_table_id, lead_project_logo, lead_project_name, client_name, lead_status, lead_project_deal_amount, lead_project_deadline_date, lead_project_status_id, lead_project_description, 
                    (SELECT COUNT(*) FROM task_assignee_data WHERE task_assignee_project_id = lead_project_data_table.lead_project_table_id) AS total_tasks, 
                    (SELECT COUNT(*) FROM task_assignee_data WHERE task_assignee_project_id = lead_project_data_table.lead_project_table_id AND task_status_id = '1') AS completed_tasks
                    FROM lead_project_data_table 
                    JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id 
                    JOIN lead_status_data_table ON lead_status_data_table.lead_status_id = lead_project_data_table.lead_project_lead_status_id 
                    JOIN task_assignee_data ON task_assignee_data.task_assignee_project_id = lead_project_data_table.lead_project_table_id 
                    WHERE lead_status_data_table.lead_status_id = 3 
                    AND lead_project_data_table.lead_project_status = 1 
                    AND task_assignee_data.task_assignee_id = '$logged_in_user_id'";

                    $result = mysqli_query($conn, $sql) or die("query not run");
                    if (mysqli_num_rows($result) > 0)
                        {
                        while ($row = mysqli_fetch_assoc($result))
                            {
                            $id_secure = $row["lead_project_table_id"];
                            $id_secure_url = urlencode($id_secure);
                            $id_secure_code = base64_encode($id_secure_url);

                            $total_tasks = $row['total_tasks'];
                            $completed_tasks = $row['completed_tasks'];
                            $completion_percentage = ($total_tasks > 0) ? ($completed_tasks / $total_tasks) * 100 : 0;
                            ?>
                            <section class="user-project">
                                <div class="row">

                                    <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                                        <div class="users-project-box">
                                            <div class="users-project-header">
                                                <div class="user-img-area">
                                                    <div class="avtar">
                                                        <img src="images/react.png" alt="">
                                                    </div>
                                                    <div class="heading-part">
                                                        <h5><a href=""><?php echo $row['lead_project_name'] ?></a></h5>
                                                        <div class="client-info text-body"><span
                                                                class="fw-medium">Client:</span><span><?php echo $row['client_name'] ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="dropdown-area ms-auto">
                                                    <div class="dropdown">
                                                        <button class="profile-edit-btn" id="dropdownMenuButton"
                                                            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                                                            <i class="uil uil-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                                                            <li><a class="dropdown-item" href="#">Another action</a></li>
                                                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="users-project-body">
                                                <p><?php echo $row['lead_project_description'] ?></p>
                                                <div class="team-lead mb-4">
                                                    <h3>Spending:</h3>
                                                    <h4><?php echo $row['lead_project_deal_amount'] ?> USD</h4>
                                                </div>
                                                <div class="team-lead mb-4">
                                                    <h3>Other Team Members:</h3>
                                                    <div class="members-list">
                                                        <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                                            <?php
                                                            $sql1 = "SELECT staff_details_first_name, staff_details_last_name, task_name 
                                                     FROM task_assignee_data 
                                                     JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_assignee_data.task_assignee_id 
                                                     WHERE task_assignee_project_id = '$row[lead_project_table_id]' 
                                                     GROUP BY task_assignee_data.task_assignee_id 
                                                     LIMIT 3";
                                                            $result1 = mysqli_query($conn, $sql1) or die("query not run");
                                                            if (mysqli_num_rows($result1) > 0)
                                                                {
                                                                while ($row1 = mysqli_fetch_assoc($result1))
                                                                    {
                                                                    ?>
                                                                    <li class="avatar pull-up">
                                                                        <img class="rounded-circle" src="images/user-img1.png"
                                                                            alt="Avatar" data-mdb-ripple-init data-mdb-tooltip-init
                                                                            data-mdb-placement="top"
                                                                            title="<?php echo $row1['staff_details_first_name'] . ' ' . $row1['staff_details_last_name']; ?>">
                                                                    </li>
                                                                    <?php
                                                                    }
                                                                }
                                                            ?>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="btn-area">
                                                    <li><a class="dropdown-item"
                                                            href="project-details.php?id=<?php echo $id_secure_code; ?>">View
                                                            Details</a></li>
                                                </div>
                                            </div>
                                            <div class="users-project-timeline">
                                                <div class="progress" role="progressbar" aria-label="Basic example"
                                                    aria-valuenow="<?php echo $completion_percentage; ?>" aria-valuemin="0"
                                                    aria-valuemax="100">
                                                    <div class="progress-bar"
                                                        style="width: <?php echo $completion_percentage; ?>%"></div>
                                                </div>
                                                <div class="content-bar">
                                                    <h5>Task Done: <?php echo $completed_tasks; ?>/<?php echo $total_tasks; ?>
                                                    </h5>
                                                    <p><?php echo round($completion_percentage); ?>%</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                            }
                        }
                    ?>
                        </div>
                    </section>
                </div>

            </div>
            <!-- Tabs content -->
        </section>


    </main>


    <!-- View Project Meeting Details Modal -->
    <div class="modal fade modal-fullscreen-lg-down" id="meeting_data_modal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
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





    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.0.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.2/js/dataTables.bootstrap5.js"></script>
    <script src="css/ajax_function.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script>
        $(document).ready(function () {
            $('#example').DataTable();
        });
    </script>
</body>

</html>