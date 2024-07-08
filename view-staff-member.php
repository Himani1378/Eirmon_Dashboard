<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
    {
    header("Location: login.php");
    }
include ('connection.php');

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
        span.badge.badge-success.rounded-pill.d-inline {
            background-color: #9e86ba;
        }

        .archive {
            background-color: #19aeff;
            color: white;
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



        button.staff_details_data_table_id.btn {
            box-shadow: none;
        }

        button.staff_details_data_table_id.btn:hover {
            box-shadow: none;
            border-color: #19aeff !important;
            ;
        }

        button.staff_details_data_table_id.btn a {
            color: #19aeff !important;
            font-weight: 500;
            font-size: 20px;
            margin-bottom: 5px;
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
        }
    </style>

</head>

<body>
    <!--==================Sidebar Import Start=======================-->


    <?php

    include ('sidebar.php')


        ?>




    <!--==================Sidebar Import End=======================-->

     <!--==================Header-topbar Import Start=======================-->

     <?php

include ('header-topbar.php')


    ?>
<!--==================Header-topbar Import End=======================-->



    <main id="main" class="main">

       

        <div class="pagetitle">
            <h1>View Staff Member</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">View Staff Member</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->


        <section class="lead-project-table">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-table">
                        <h2 class="table-heading">Staff Member List</h2>



                        <div class="staff-btn">
                            <button type="button" id="archive_btn_id" class="archive btn">
                                <i class="uil uil-archive"></i>
                            </button>
                            <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                                data-mdb-placement="top" title="Add new Staff">
                                <a href="add-new-staff-manager.php"><i class="fa-solid fa-plus"></i> Staff</a>
                            </button>
                            <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                                data-mdb-placement="top" title="Add new Staff To Team">
                                <a href="add_team.php"><i class="fa-solid fa-plus"></i> Staff To Team</a>
                            </button>
                            <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                                data-mdb-placement="top" title="Add new Staff Type">
                                <a href="add-new-staff-type.php"><i class="fa-solid fa-plus"></i> Staff Type</a>
                            </button>
                        </div>

                        <div class="lead-table">
                            <div class="table-responsive box">

                                <table id="example" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Phone No.</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody id="active_staff_table_id">

                                        <?php
                                        $sql = "SELECT staff_details_status,staff_details_first_name,staff_details_last_name,staff_details_phone_no,s_name,countryName,staff_details_login_id FROM staff_details_data_table JOIN countries_state ON countries_state.s_id = staff_details_data_table.staff_details_state JOIN countries ON countries.c_id = staff_details_data_table.staff_details_country WHERE staff_details_status = 1 ";
                                        $result = mysqli_query($conn, $sql);
                                        if (mysqli_num_rows($result) > 0)
                                            {
                                            while ($row = mysqli_fetch_assoc($result))
                                                {
                                                $staff_details_status = $row['staff_details_status'];
                                                if ($staff_details_status == 1)
                                                    {
                                                    $staff_details_status = 'Active';
                                                    }
                                                if ($staff_details_status == 0)
                                                    {
                                                    $staff_details_status = 'Disable';
                                                    }
                                                ?>



                                                <tr>
                                                    <td>
                                                        <h3><button type="button" class="staff_details_data_table_id btn"
                                                                data-staff_details_data_table_id="<?php echo $row['staff_details_login_id']; ?>"
                                                                data-mdb-ripple-init data-mdb-modal-init
                                                                data-mdb-target="#view_staff_details_modal">
                                                                <a> <?php echo $row['staff_details_first_name']; ?>
                                                                </a></button>
                                                        </h3>
                                                    </td>
                                                    <td><?php echo $row['staff_details_last_name']; ?></td>
                                                    <td><?php echo $row['staff_details_phone_no']; ?></td>
                                                    <td><?php echo $row['s_name'] . "," . $row['countryName']; ?></td>
                                                    <td><span
                                                            class="badge badge-success rounded-pill d-inline"><?php echo $staff_details_status; ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="action-eye">

                                                            <button type="button" class="staff_details_data_table_id_update btn"
                                                                data-staff_details_data_table_id_update="<?php echo $row['staff_details_login_id']; ?>"
                                                                data-mdb-ripple-init data-mdb-modal-init
                                                                data-mdb-target="#update_view_staff_details_modal">
                                                                <i class="uil uil-pen"></i>
                                                            </button>


                                                            <i class="staff_details_data_table_id_disable uil uil-user-times"
                                                                data-staff_details_data_table_id_disable="<?php echo $row['staff_details_login_id']; ?>"></i>

                                                        </div>
                                                    </td>
                                                </tr>

                                                <?php
                                                }
                                            }
                                        ?>




                                    </tbody>



                                    <tbody id="disable_staff_table_id" style="display: none;">

                                        <?php
                                        $sql = "SELECT staff_details_status,staff_details_first_name,staff_details_last_name,staff_details_phone_no,s_name,countryName,staff_details_login_id FROM staff_details_data_table JOIN countries_state ON countries_state.s_id = staff_details_data_table.staff_details_state JOIN countries ON countries.c_id = staff_details_data_table.staff_details_country WHERE staff_details_status = 0";
                                        $result = mysqli_query($conn, $sql);
                                        if (mysqli_num_rows($result) > 0)
                                            {
                                            while ($row = mysqli_fetch_assoc($result))
                                                {
                                                $staff_details_status = $row['staff_details_status'];
                                                if ($staff_details_status == 1)
                                                    {
                                                    $staff_details_status = 'Active';
                                                    }
                                                if ($staff_details_status == 0)
                                                    {
                                                    $staff_details_status = 'Disable';
                                                    }


                                                ?>


                                                <tr>
                                                    <td><?php echo $row['staff_details_first_name']; ?></td>
                                                    <td><?php echo $row['staff_details_last_name']; ?></td>
                                                    <td><?php echo $row['staff_details_phone_no']; ?></td>
                                                    <td><?php echo $row['s_name'] . "," . $row['countryName']; ?></td>
                                                    <td><span
                                                            class="badge badge-success rounded-pill d-inline"><?php echo $staff_details_status; ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="action-eye">

                                                            <button type="button" class="staff_details_data_table_id_update btn"
                                                                data-staff_details_data_table_id_update="<?php echo $row['staff_details_login_id']; ?>"
                                                                data-mdb-ripple-init data-mdb-modal-init
                                                                data-mdb-target="#update_view_staff_details_modal">
                                                                <i class="uil uil-pen"></i>
                                                            </button>


                                                            <i class="staff_details_data_table_id_disable uil uil-user-check"
                                                                data-staff_details_data_table_id_disable="<?php echo $row['staff_details_login_id']; ?>"></i>

                                                        </div>
                                                    </td>
                                                </tr>

                                                <?php
                                                }
                                            }
                                        ?>




                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Phone No.</th>
                                            <th>Location</th>
                                            <th>Status</th>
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



        <!-- View Staff Details Modal -->

        <div class="modal fade modal-lg" id="view_staff_details_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Staff Details</h5>
                        <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="staff_details_modal_id">
                        <!-- using ajax.php -->
                    </div>

                </div>
            </div>
        </div>


        <!-- update staff details Modal -->

        <div class="modal fade modal-lg" id="update_view_staff_details_modal" tabindex="-1"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Staff Details</h5>
                        <button type="button" id="close_update_staff_details_form_btn" class="btn-close"
                            data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form class="row g-3 form-inner" id="update_staff_details_form_id">
                            <!-- using ajax.php -->

                        </form>
                    </div>

                </div>
            </div>
        </div>
























    </main>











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
            $('#example tfoot th').each(function (i) {
                var title = $('#example thead th')
                    .eq($(this).index())
                    .text();
                $(this).html(
                    '<input type="text" placeholder="' + title + '" data-index="' + i + '" />'
                );
            });

            // DataTable
            var table = $('#example').DataTable({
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

</body>

</html>