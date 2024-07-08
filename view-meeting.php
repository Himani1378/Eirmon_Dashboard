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
    <title>View Meeting</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/5.0.1/css/fixedColumns.dataTables.css">

    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />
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
        i.uil {
            cursor: pointer;
        }

        a.download_btn {
            background-color: blanchedalmond;
            padding: 1px 4px;
            font-size: 12px;
        }

        button.tooltip-btn {
            background-color: #19aeff;
            border: none;
            padding: 10px;
            border-radius: 5px;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.6px;
        }

        button.tooltip-btn a {
            color: #fff;
        }

        th,
        td {
            white-space: nowrap;
        }

        div.dataTables_wrapper {
            width: 800px;
            margin: 0 auto;
        }

        th input {
            width: 90%;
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
            <h1>View Meeting List</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->


        <section class="lead-project-table">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-table">

                        <div class="meeting-btn">

                            <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                                data-mdb-placement="top" title="Add new Meeting">
                                <a href="meeting.php"><i class="fa-solid fa-plus"></i> Meeting</a>
                            </button>
                        </div>


                        <div class="lead-table">
                            <div class="table-responsive box">

                                <table id="meeting_view_table_id" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Meeting Title</th>
                                            <th>Meeting Type</th>
                                            <th>Meeting Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody id="active_staff_table_id">

                                        <?php
                                        $sql = "SELECT meeting_data_table_id,meeting_title,meeting_date,meeting_type_name,meeting_type_id,meeting_with_id FROM meeting_data_table JOIN meeting_type_data_table ON meeting_type_data_table.meeting_type_table_id = meeting_data_table.meeting_type_id ";
                                        $result = mysqli_query($conn, $sql);
                                        if (mysqli_num_rows($result) > 0)
                                            {
                                            while ($row = mysqli_fetch_assoc($result))
                                                {

                                                ?>

                                                <tr>
                                                    <td><?php echo $row['meeting_title']; ?></td>
                                                    <td><?php echo $row['meeting_type_name']; ?></td>
                                                    <td><?php echo $row['meeting_date']; ?></td>
                                                    <td>
                                                        <div class="action-eye">

                                                            <i class="meeting_data_edit_btn uil uil-pen"
                                                                data-meeting_type_id="<?php echo $row['meeting_type_id']; ?>"
                                                                data-meeting_with_id="<?php echo $row['meeting_with_id']; ?>"
                                                                data-meeting_data_edit_id="<?php echo $row['meeting_data_table_id']; ?>"
                                                                data-bs-toggle='modal'
                                                                data-bs-target='#meeting_data_edit_modal'></i>

                                                            <i class="meeting_data_view_btn uil uil-eye"
                                                                data-meeting_data_view_id="<?php echo $row['meeting_data_table_id']; ?>"
                                                                data-bs-toggle='modal'
                                                                data-bs-target='#meeting_data_view_modal'></i>
                                                            <i class="meeting_data_delete_btn uil uil-trash-alt"
                                                                data-meeting_data_delete_id="<?php echo $row['meeting_data_table_id']; ?>"></i>

                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php

                                                }
                                            } else
                                            {
                                            ?>
                                            <tr>
                                                <td>No Record Found</td>
                                                <td>No Record Found</td>
                                                <td>No Record Found</td>
                                                <td>No Record Found</td>
                                            </tr>
                                            <?php
                                            }
                                        ?>





                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Meeting Title</th>
                                            <th>Meeting Type</th>
                                            <th>Meeting Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>


                                </table>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>






    </main>

    <!-- Meeting Details Edit Modal -->
    <div class="modal fade modal-fullscreen-lg-down" id="meeting_data_edit_modal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Meeting</h1>
                    <button type="button" id="update_event_form_close_btn_id" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form class="event-form pt-0 add-event-framework" id="update_eventForm_id">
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
                                    if (mysqli_num_rows($result) > 0)
                                        {
                                        while ($row = mysqli_fetch_assoc($result))
                                            {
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

                            <div class="col-md-6">
                                <div class="form-outline" data-mdb-input-init>
                                    <input type="date" name="meeting_date" class="form-control" required />
                                    <label class=" form-label">Date</label>
                                    <div class="valid-feedback">Looks good!</div>
                                </div>
                            </div>

                            <div class="col-md-6">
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
                                    <textarea class="form-control" name="meeting_description"
                                        id="exampleFormControlTextarea1" placeholder="Message" rows="3"></textarea>
                                    <div class="valid-feedback">Looks good!</div>
                                </div>
                            </div>
                        </div>

                        <!-- Other form fields -->
                        <div class="mb-3 d-flex justify-content-sm-between justify-content-start my-4 gap-2">
                            <div class="d-flex">
                                <button type="submit" id="add_meeting_btn"
                                    class="btn btn-primary btn-cancel btn-add-event me-sm-2 me-1 waves-effect waves-light">Add</button>
                                <button type="reset"
                                    class="btn btn-outline-secondary btn-cancel me-sm-0 me-1 waves-effect"
                                    data-bs-dismiss="offcanvas">Cancel</button>
                            </div>
                            <button class="btn btn-outline-danger btn-delete-event d-none waves-effect">Delete</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>


    <!-- Meeting Details View Modal -->
    <div class="modal fade modal-fullscreen-lg-down" id="meeting_data_view_modal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">View Meeting Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="meeting_view_modal_id">
                    <!-- using ajax.php -->
                </div>
            </div>
        </div>
    </div>






    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/5.0.1/js/dataTables.fixedColumns.js"></script>

    <script>
        $(document).ready(function () {
            // Setup - add a text input to each footer cell
            $('#meeting_view_table_id tfoot th').each(function (i) {
                var title = $('#meeting_view_table_id thead th')
                    .eq($(this).index())
                    .text();
                $(this).html(
                    '<input type="text" placeholder="' + title + '" data-index="' + i + '" />'
                );
            });

            // DataTable
            var table = $('#meeting_view_table_id').DataTable({
                scrollY: '300px',
                scrollX: true,
                scrollCollapse: true,
                paging: false,
                fixedColumns: true
            });

            // Filter event handler
            $(table.table().container()).on('keyup', 'tfoot input', function () {
                table
                    .column($(this).data('index'))
                    .search(this.value)
                    .draw();
            });
        });
    </script>
</body>

</html>