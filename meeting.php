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
    <title>View Staff Member</title>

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

    <!-- select 2 cdn link -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
    .fc-scroller.fc-scroller-liquid-absolute {
        scrollbar-width: none !important;
    }
    </style>

</head>

<body>

    <!--==================Sidebar Import Start=======================-->


    <?php

    include('sidebar.php');


    ?>

    <!--==================Header-topbar Import Start=======================-->

    <?php

include('header-topbar.php');


?>
    <!--==================Header-topbar Import End=======================-->


    <!--==================Sidebar Import End=======================-->


    <main id="main" class="main">





        <div class="pagetitle">
            <h1>Meeting</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->


        <section class="tf_calendar_area">
            <div class="row">
                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-2">
                    <div class="p-3 pb-2 my-sm-0 mb-3">
                        <button class="main-btn-primary " data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                            aria-controls="offcanvasRight">
                            Add Event
                        </button>
                    </div>

                    <div class='p-4'>
                        <div class='mb-4'>
                            <small class='text-small text-muted text-uppercase align-middle'>Meeting Schedule</small>
                        </div>

                        <div class='form-check form-check-secondary mb-4 d-flex align-items-center'>
                            <input class='form-check-input meeting_filter_checkbox' type='checkbox' id='selectAll'
                                value='1' data-value='General'>
                            <label class='form-check-label' for='selectAll'>General</label>
                        </div>

                        <div class='app-calendar-events-filter'>
                            <div class='form-check form-check-danger mb-4 d-flex align-items-center'>
                                <input class='form-check-input meeting_filter_checkbox' type='checkbox'
                                    id='select-personal' value='2' data-value='Business'>
                                <label class='form-check-label' for='select-personal'>Business</label>
                            </div>
                            <div class='form-check mb-3 d-flex align-items-center'>
                                <input class='form-check-input meeting_filter_checkbox' type='checkbox'
                                    id='select-business' value='3' data-value='Project'>
                                <label class='form-check-label' for='select-business'>Project</label>
                            </div>
                            <div class='form-check form-check-warning mb-4 d-flex align-items-center'>
                                <input class='form-check-input meeting_filter_checkbox' type='checkbox'
                                    id='select-family' value='4' data-value='In House'>
                                <label class='form-check-label' for='select-family'>In House</label>
                            </div>
                            <div class='form-check form-check-success mb-4 d-flex align-items-center'>
                                <input class='form-check-input meeting_filter_checkbox' type='checkbox'
                                    id='select-holiday' value='5' data-value='Holiday'>
                                <label class='form-check-label' for='select-holiday'>Holiday</label>
                            </div>
                        </div>
                    </div>



                </div>
                <div class="col-md-9 col-lg-9 col-xl-9 col-xxl-10">
                    <div class="calendar-detail" id="calendar_div_id">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </section>



    </main>


    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasRightLabel">Meeting Schedule</h5>
            <button type="button" id="add_event_form_close_btn" class="btn-close" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">

            <form class="event-form pt-0 add-event-framework" id="eventForm" onsubmit="return false"
                novalidate="novalidate">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-outline" data-mdb-input-init>
                            <input type="text" name="meeting_title" class="form-control" required />
                            <label class="form-label">Title</label>
                            <div class="valid-feedback">Looks good!</div>
                        </div>
                    </div>

                    <div class="col-md-12 form-outline">
                        <select class="form-select" name="meeting_type_id" id="meeting_type_select_id"
                            aria-label="Default select example">
                            <option disabled selected>Select Meeting Type</option>

                            <!-- using ajax -->

                        </select>
                    </div>

                    <div class="col-md-12 form-outline">
                        <select class="form-select" name="meeting_with_id" id="meeting_type_dependent_select_id"
                            aria-label="Default select example">
                            <option disabled selected>First Select Meeting Type</option>
                            <!-- using ajax -->
                        </select>
                    </div>

                    <div class="col-md-12 form-outline">
                        <select class="form-select" name="meeting_staff_add_id[]" id="meeting_staff_add_id"
                            aria-label="Default select example" multiple>
                            <option disabled>Select Meeting Staff</option>
                            <?php
                            $sql = "SELECT staff_details_first_name,staff_details_last_name,staff_details_login_id FROM staff_details_data_table";
                            $result = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <option value="<?php echo $row['staff_details_login_id']; ?>">
                                <?php echo $row['staff_details_first_name'] . " " . $row['staff_details_last_name']; ?>
                            </option>

                            <?php
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <div class="form-outline" data-mdb-input-init>
                            <input type="date" name="meeting_date" class="form-control" required />
                            <label class=" form-label">Date</label>
                            <div class="valid-feedback">Looks good!</div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-outline" data-mdb-input-init>
                            <input type="time" name="meeting_time" class="form-control" required />
                            <label class=" form-label">Time</label>
                            <div class="valid-feedback">Looks good!</div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-outline" data-mdb-input-init>
                            <input type="text" name="meeting_url" class="form-control" required />
                            <label class="form-label">Meeting Url</label>
                            <div class="valid-feedback">Looks good!</div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-outline" data-mdb-input-init>
                            <textarea class="form-control" name="meeting_description" id="exampleFormControlTextarea1"
                                placeholder="Message" rows="3"></textarea>
                            <div class="valid-feedback">Looks good!</div>
                        </div>
                    </div>
                </div>

                <!-- Other form fields -->
                <div class="mb-3 d-flex justify-content-sm-between justify-content-start my-4 gap-2">
                    <div class="d-flex">
                        <button type="submit" id="add_meeting_btn"
                            class="btn btn-primary btn-cancel btn-add-event me-sm-2 me-1 waves-effect waves-light">Add</button>
                        <button type="reset" class="btn btn-outline-secondary btn-cancel me-sm-0 me-1 waves-effect"
                            data-bs-dismiss="offcanvas">Cancel</button>
                    </div>
                    <button class="btn btn-outline-danger btn-delete-event d-none waves-effect">Delete</button>
                </div>
            </form>

        </div>
    </div>




    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>

    <!-- jquery cdn link -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- select 2 cdn link -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
    $(document).ready(function() {
        $('#meeting_staff_add_id').select2();
    });
    </script>





    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendar;
        var calendarEl = document.getElementById('calendar');

        function getevent(meeting_filter_ids = []) {
            var events = [];
            $.ajax({
                url: "json_meeting.php",
                type: "POST",
                dataType: "json",
                data: {
                    meeting_filter_ids: meeting_filter_ids
                },
                success: function(data) {
                    var result = data;
                    $.each(result, function(i, item) {
                        events.push({
                            event_id: result[i].meeting_data_table_id,
                            title: result[i].meeting_title,
                            color: result[i].meeting_type_color,
                            link: result[i].meeting_url,
                            start: result[i].meeting_date
                        });
                    });

                    if (calendar) {
                        calendar.removeAllEvents();
                        calendar.addEventSource(events);
                    } else {
                        calendar = new FullCalendar.Calendar(calendarEl, {
                            initialView: 'dayGridMonth',
                            events: events
                        });
                        calendar.render();
                    }
                }
            });
        }

        getevent();

        $('input.meeting_filter_checkbox').on('click', function() {
            let meeting_filter_ids = [];
            $('input.meeting_filter_checkbox:checked').each(function() {
                meeting_filter_ids.push($(this).val());
            });

            if (meeting_filter_ids.length === 0) {
                getevent(); // No filters selected, show all events
            } else {
                getevent(meeting_filter_ids); // Filters selected, show filtered events
            }
        });


        //------------------------------------------ for adding meeting  --------------------------------------------------------------------
        $("#add_meeting_btn").on("click", function(add_meeting_data) {
            add_meeting_data.preventDefault();
            $.ajax({
                url: "ajax.php",
                type: "POST",
                data: $('#eventForm').serialize(),
                success: function(data) {
                    alert(data);
                    // if (data == 1) {
                    //     alert('data added successfully');
                    //     $('#eventForm').trigger('reset');
                    //     $('#add_event_form_close_btn').click();
                    //     getevent();


                    // } else {
                    //     alert("can't save records.");
                    // }

                }
            });
        });

    });
    </script>







</body>

</html>