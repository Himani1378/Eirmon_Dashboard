<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}
include("connection.php");
?>

<!DOCTYPE html>
<html lang="en">





<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Account Settings</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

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

    <!-- Include CSS and JavaScript files for the SelectAreas plugin -->
    <link rel="stylesheet" href="path_to_selectareas_plugin/selectareas.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">




</head>

<body>
     <!--==================Sidebar Import Start=======================-->
     <?php
        include('sidebar.php')
        ?>
        <!--==================Sidebar Import End=======================-->

        <?php
        include('header-topbar.php');
        ?>



    <main id="main" class="main">

       


        <div class="pagetitle">
            <h1>My Profile</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Edit My Profile</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->



        <section class="profile-area">
            <div class="profile-inner">
                <div class="profile-img-area">
                    <!-- <img src="images/user-img.jpg" alt=""> -->
                    <!-- Image that acts as a clickable button -->
                    <img id="imageButton" src="images/user-img.jpg" alt="Click Me" style="cursor: pointer;">

                    <!-- Hidden file input element -->
                    <input type="file" id="fileInput" style="display: none;">

                </div>
                <div class="profile-details">
                    <h1>John Deo</h1>
                    <p> <span class="user-designation"><i class="bi bi-droplet-half"></i> UI / UX Desginer</span>
                        <span class="user-location"><i class="uil uil-map-marker"></i> Mohali</span> <span class="user-joining"><i class="uil uil-schedule"></i> Joined Dec 2023</span>
                    </p>
                </div>
                <div class="profile-setting">
                    <div class="dropdown">
                        <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                            <i class="uil uil-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                            <li><a class="dropdown-item" href="#">Account Setting</a></li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </section>


        <section class="tabs-area">
            <!-- Tabs navs -->
            <ul class="nav nav-tabs mb-3" id="ex-with-icons" role="tablist">
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link active" id="ex-with-icons-tab-1" href="#ex-with-icons-tabs-1" role="tab" aria-controls="ex-with-icons-tabs-1" aria-selected="true"><i class="uil uil-user"></i>Profile</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="ex-with-icons-tab-2" href="#ex-with-icons-tabs-2" role="tab" aria-controls="ex-with-icons-tabs-2" aria-selected="false"><i class="bi bi-people"></i>Teams</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="ex-with-icons-tab-3" href="#ex-with-icons-tabs-3" role="tab" aria-controls="ex-with-icons-tabs-3" aria-selected="false"><i class="uil uil-apps"></i>Projects</a>
                </li>

                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="ex-with-icons-tab-4" href="#ex-with-icons-tabs-4" role="tab" aria-controls="ex-with-icons-tabs-4" aria-selected="false"><i class="uil uil-link-h"></i>Connections</a>
                </li>
            </ul>
            <!-- Tabs navs -->

            <!-- Tabs content -->
            <div class="tab-content" id="ex-with-icons-content">
                <div class="tab-pane fade show active" id="ex-with-icons-tabs-1" role="tabpanel" aria-labelledby="ex-with-icons-tab-1">

                    <section class="profile-about-area">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="profile-about">
                                    <h2>About</h2>
                                    <ul>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Full Name: <span class="profile-name"> John Doe</span></li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Status: <span class="profile-name"> Active</span></li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Role: <span class="profile-name"> Front End Developer</span></li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Country: <span class="profile-name"> India</span></li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Languages: <span class="profile-name"> English, Hindi</span></li>

                                    </ul>
                                    <hr>
                                    <h2>Contacts</h2>
                                    <ul>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Contact: <span class="profile-name"> (+91) 1234567890</span></li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Skype: <span class="profile-name"> john.doe</span></li>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Email: <span class="profile-name"> john.doe@gmail.com</span></li>
                                    </ul>
                                    <hr>
                                    <h2>Teams</h2>
                                    <ul>
                                        <p>Backend Developer(126 Members)</p>
                                        <p>Front Developer Developer(106 Members)</p>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="activity-timeline-area">

                                    <div class="heading-areas">
                                        <h2>Activity Timeline</h2>
                                        <div class="dropdown">
                                            <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                                                <i class="uil uil-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                                            </ul>
                                        </div>
                                    </div>

                                    <ul class="main-activity">
                                        <li>
                                            <div class="title-area">
                                                <p>8 Invoices have been paid</p>
                                                <span class="activity-timeline-date-time">Mar 07, 01:15 PM</span>

                                            </div>
                                            <div class="content-area-activity-timeline">
                                                <p>Invoices have been paid to the company</p>
                                                <p><span class="activity-icons"><img src="images/pdf-file.png" alt=""></span> invoices.pdf</p>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="title-area">
                                                <p>8 Invoices have been paid</p>
                                                <span class="activity-timeline-date-time">Mar 07, 01:15 PM</span>

                                            </div>
                                            <div class="content-area-activity-timeline">
                                                <p>Invoices have been paid to the company</p>
                                                <p><span class="activity-icons"><img src="images/pdf-file.png" alt=""></span> invoices.pdf</p>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="title-area">
                                                <p>8 Invoices have been paid</p>
                                                <span class="activity-timeline-date-time">Mar 07, 01:15 PM</span>

                                            </div>
                                            <div class="content-area-activity-timeline">
                                                <p>Invoices have been paid to the company</p>
                                                <p><span class="activity-icons"><img src="images/pdf-file.png" alt=""></span> invoices.pdf</p>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="title-area">
                                                <p>8 Invoices have been paid</p>
                                                <span class="activity-timeline-date-time">Mar 07, 01:15 PM</span>

                                            </div>
                                            <div class="content-area-activity-timeline">
                                                <p>Invoices have been paid to the company</p>
                                                <p><span class="activity-icons"><img src="images/pdf-file.png" alt=""></span> invoices.pdf</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="overview-area">
                                    <h2>Overview</h2>
                                    <ul>
                                        <li><span class="icon"><i class="uil uil-user"></i></span> Task Compiled:
                                            <span class="profile-name"> 13.5k</span>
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
                            <div class="col-md-4">
                                <div class="connection-area">
                                    <div class="connection-header">
                                        <h2>Connections</h2>
                                        <div class="dropdown">
                                            <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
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
                                        <div class="connection-box mb-3">
                                            <div class="connection-img">
                                                <img src="images/connection-img.png" alt="">
                                                <div class="connection-box-content">
                                                    <h4>Cecilia Payne</h4>
                                                    <p>45 Connections</p>
                                                </div>
                                            </div>

                                            <div class="connection-request">
                                                <i class="uil uil-user"></i>
                                            </div>
                                        </div>

                                        <div class="connection-box mb-3">
                                            <div class="connection-img">
                                                <img src="images/connection-img.png" alt="">
                                                <div class="connection-box-content">
                                                    <h4>Cecilia Payne</h4>
                                                    <p>45 Connections</p>
                                                </div>
                                            </div>

                                            <div class="connection-request">
                                                <i class="uil uil-user"></i>
                                            </div>
                                        </div>

                                        <div class="connection-box mb-3">
                                            <div class="connection-img">
                                                <img src="images/connection-img.png" alt="">
                                                <div class="connection-box-content">
                                                    <h4>Cecilia Payne</h4>
                                                    <p>45 Connections</p>
                                                </div>
                                            </div>

                                            <div class="connection-request">
                                                <i class="uil uil-user"></i>
                                            </div>
                                        </div>

                                        <div class="connection-box">
                                            <div class="connection-img">
                                                <img src="images/connection-img.png" alt="">
                                                <div class="connection-box-content">
                                                    <h4>Cecilia Payne</h4>
                                                    <p>45 Connections</p>
                                                </div>
                                            </div>

                                            <div class="connection-request">
                                                <i class="uil uil-user"></i>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="team-area">
                                    <div class="team-header">
                                        <h2>Teams</h2>
                                        <div class="dropdown">
                                            <button class="profile-edit-btn" id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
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
                                        <div class="team-box mb-3">
                                            <div class="team-img">
                                                <img src="images/react.png" alt="">
                                                <div class="team-box-content">
                                                    <h4>Cecilia Payne</h4>
                                                    <p>45 Connections</p>
                                                </div>
                                            </div>

                                            <div class="team-request">
                                                <span class="team-badge">Developer</span>
                                            </div>
                                        </div>


                                        <div class="team-box mb-3">
                                            <div class="team-img">
                                                <img src="images/figma.png" alt="">
                                                <div class="team-box-content">
                                                    <h4>Cecilia Payne</h4>
                                                    <p>45 Connections</p>
                                                </div>
                                            </div>

                                            <div class="team-request">
                                                <span class="team-badge">Developer</span>
                                            </div>
                                        </div>


                                        <div class="team-box mb-3">
                                            <div class="team-img">
                                                <img src="images/react.png" alt="">
                                                <div class="team-box-content">
                                                    <h4>Cecilia Payne</h4>
                                                    <p>45 Connections</p>
                                                </div>
                                            </div>

                                            <div class="team-request">
                                                <span class="team-badge">Developer</span>
                                            </div>
                                        </div>


                                        <div class="team-box">
                                            <div class="team-img">
                                                <img src="images/figma.png" alt="">
                                                <div class="team-box-content">
                                                    <h4>Cecilia Payne</h4>
                                                    <p>45 Connections</p>
                                                </div>
                                            </div>

                                            <div class="team-request">
                                                <span class="team-badge">Developer</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>




                </div>
                <div class="tab-pane fade" id="ex-with-icons-tabs-2" role="tabpanel" aria-labelledby="ex-with-icons-tab-2">
                    Tab 2 content
                </div>
                <div class="tab-pane fade" id="ex-with-icons-tabs-3" role="tabpanel" aria-labelledby="ex-with-icons-tab-3">
                    Tab 3 content
                </div>
                <div class="tab-pane fade" id="ex-with-icons-tabs-4" role="tabpanel" aria-labelledby="ex-with-icons-tab-4">
                    Tab 3 content
                </div>
            </div>


            <!-- Tabs content -->
        </section>




    </main>




    <script src="css/main.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js"></script>

    <!-- Include CSS and JavaScript files for the SelectAreas plugin -->
    <script src="//code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="jquery.selectareas.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- <script>
        // Get references to the image and file input elements
        var imageButton = document.getElementById('imageButton');
        var fileInput = document.getElementById('fileInput');

        // Add a click event listener to the image button
        imageButton.addEventListener('click', function() {
            // Trigger the click event of the file input when the image button is clicked
            fileInput.click();
        });
    </script> -->


    <script>
        // Add event listener to the file input to handle file selection
        document.getElementById('fileInput').addEventListener('change', function() {
            // Get reference to the selected file
            var selectedFile = this.files[0];

            // Display the selected image
            var reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('imageButton').src = event.target.result;

                // Initialize Cropper.js when the image is selected
                var cropper = new Cropper(document.getElementById('imageButton'), {
                    aspectRatio: 1, // Set aspect ratio as square (you can change as needed)
                    viewMode: 2, // Set view mode to allow zooming and dragging
                    autoCropArea: 1, // Automatically crop the whole image
                });
            };
            reader.readAsDataURL(selectedFile);
        });

        // Add a click event listener to the image button to trigger file input click
        document.getElementById('imageButton').addEventListener('click', function() {
            document.getElementById('fileInput').click();
        });
    </script>

</body>

</html>