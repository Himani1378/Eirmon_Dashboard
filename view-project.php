<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
  {
  header("Location: login.php");
  }
include ("connection.php");

if (isset($_GET["user_id"]) && isset($_GET['value']))
  {
  $user_id = $_GET['user_id'];
  $value = $_GET['value'];
  $sql1 = "UPDATE lead_project_data_table SET lead_project_status_id='$value' WHERE lead_project_table_id ='$user_id'";
  mysqli_query($conn, $sql1) or die(mysqli_error($conn));
  header("Location: view-project.php");
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>View Project</title>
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
    .archive {
        background-color: #19aeff;
        color: white;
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

    section.lead-project-table .main-table .btn-class {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    section.lead-project-table .main-table .btn-class h2 {
        margin-bottom: 0;
    }

    .dt-search {
        display: none;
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
            <h1>View Project</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">
                        View Project
                    </li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->
        <section class="lead-project-table">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-table">
                        <div class="btn-class">
                            <h2 id="active_project_list_heading" class="table-heading">Project List</h2>
                            <!-- <h2 id="disable_project_list_heading" class="table-heading" style="display: none;">Disable
                                Project List</h2> -->
                            <button type="button" id="project_archive_btn_id" class="archive btn">
                                <i class="uil uil-archive"></i>
                            </button>
                        </div>


                        <div class="lead-table">
                            <div class="table-responsive box">





                                <table id="example" class="table align-middle mb-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Project Title </th>
                                            <th>Client Name </th>
                                            <th>Team Members</th>
                                            <th>Lead Status</th>
                                            <th>Budget</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="active_project_table_id">
                                        <?php
                    $sql = "SELECT lead_project_table_id,lead_project_logo,lead_project_name,client_name,lead_status,lead_project_deal_amount,lead_project_deadline_date,lead_project_status_id FROM lead_project_data_table JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id JOIN lead_status_data_table ON lead_status_data_table.lead_status_id = lead_project_data_table.lead_project_lead_status_id WHERE lead_status_data_table.lead_status_id = 3 AND lead_project_data_table.lead_project_status = 1 ";

                    $result = mysqli_query($conn, $sql) or die("query not run");
                    if (mysqli_num_rows($result) > 0)
                      {
                      while ($row = mysqli_fetch_assoc($result))
                        {
                        $id_secure = $row["lead_project_table_id"];
                        $id_secure_url = urlencode($id_secure);
                        $id_secure_code = base64_encode($id_secure_url);
                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="files/project_logo_img/<?php echo $row['lead_project_table_id'] . "/" . $row['lead_project_logo']; ?>"
                                                        alt="" style="width: 45px; height: 45px"
                                                        class="rounded-circle" />
                                                    <div class="ms-3">
                                                        <p class="fw-bold mb-1"><?php echo $row['lead_project_name'] ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-muted mb-0"><?php echo $row['client_name'] ?></p>
                                            </td>
                                            <td>
                                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">

                                                    <?php
                              $sql1 = "SELECT staff_details_first_name,staff_details_last_name,task_name FROM task_assignee_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_assignee_data.task_assignee_id WHERE task_assignee_project_id = '$row[lead_project_table_id]' GROUP BY task_assignee_data.task_assignee_id LIMIT 3";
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
                                                            title="<?php echo $row1['staff_details_first_name'] . $row1['staff_details_last_name']; ?>">
                                                    </li>

                                                    <?php
                                  }
                                }
                              $sql2 = "SELECT COUNT(DISTINCT task_assignee_id) AS total_task_assignee FROM task_assignee_data WHERE task_assignee_project_id = '$row[lead_project_table_id]'";
                              $result2 = mysqli_query($conn, $sql2);
                              $row2 = mysqli_fetch_assoc($result2);
                              if ($row2['total_task_assignee'] >= 4)
                                {
                                $total_task_assignee = $row2['total_task_assignee'] - 3;

                                ?>


                                                    <?php
                                }
                              ?>

                                                </ul>
                                            </td>
                                            <td>
                                                <p class="text-muted mb-0"><?php echo $row['lead_status'] ?></p>
                                            </td>
                                            <td>
                                                <p class="fw-normal mb-1"><?php echo $row['lead_project_deal_amount'] ?>
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-muted mb-0">
                                                    <?php echo $row['lead_project_deadline_date'] ?></p>
                                            </td>
                                            <td>
                                                <select name="lead_project_status_id" id=""
                                                    onchange="status_update(this.options[this.selectedIndex].value,<?php echo $row['lead_project_table_id']; ?>)">
                                                    <option value="" disabled selected>Select Status</option>
                                                    <option value="1" <?php
                              if ($row['lead_project_status_id'] == 1)
                                {
                                echo 'selected';
                                }



                              ?>>
                                                        To do
                                                    </option>

                                                    <option value="2" <?php
                              if ($row['lead_project_status_id'] == 2)
                                {
                                echo 'selected';
                                }
                              ?>>
                                                        In Progress
                                                    </option>
                                                    <option value="3" <?php
                              if ($row['lead_project_status_id'] == 3)
                                {
                                echo 'selected';
                                }
                              ?>>
                                                        Halted
                                                    </option>
                                                    <option value="4" <?php
                              if ($row['lead_project_status_id'] == 4)
                                {
                                echo 'selected';
                                }
                              ?>>
                                                        Requirement Analysis
                                                    </option>
                                                    <option value="5" <?php
                              if ($row['lead_project_status_id'] == 5)
                                {
                                echo 'selected';
                                }
                              ?>>
                                                        Done
                                                    </option>
                                                </select>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="profile-edit-btn" id="dropdownMenuButton"
                                                        data-mdb-dropdown-init data-mdb-ripple-init
                                                        aria-expanded="false">
                                                        <i class="uil uil-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <li><a class="dropdown-item"
                                                                href="project-details.php?id=<?php echo $id_secure_code; ?>"><i
                                                                    class="uil uil-eye"></i>View</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="edit-the-project.php?id=<?php echo $id_secure_code; ?>"><i
                                                                    class="uil uil-pen"></i> Edit</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="task-assignee.php?id=<?php echo $id_secure_code; ?>"><i
                                                                    class="uil uil-users-alt"></i> Collaborators</a>
                                                        </li>
                                                        <li><a class="project_disable_btn dropdown-item"
                                                                data-project_disable_table_id="<?php echo $row['lead_project_table_id'] ?>"
                                                                href="#"><i class="uil uil-folder-times"></i>Disable</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                        }
                      }
                    ?>

                                    </tbody>

                                    <tbody id="disable_project_table_id" style="display: none;">
                                        <?php
                    $sql = "SELECT lead_project_table_id,lead_project_logo,lead_project_name,client_name,lead_status,lead_project_deal_amount,lead_project_deadline_date FROM lead_project_data_table JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id JOIN lead_status_data_table ON lead_status_data_table.lead_status_id = lead_project_data_table.lead_project_lead_status_id WHERE lead_status_data_table.lead_status_id = 3 AND lead_project_data_table.lead_project_status = 0 ";

                    $result = mysqli_query($conn, $sql) or die("query not run");
                    if (mysqli_num_rows($result) > 0)
                      {
                      while ($row = mysqli_fetch_assoc($result))
                        {
                        $id_secure = $row["lead_project_table_id"];
                        $id_secure_url = urlencode($id_secure);
                        $id_secure_code = base64_encode($id_secure_url);
                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="files/project_logo_img/<?php echo $row['lead_project_table_id'] . "/" . $row['lead_project_logo']; ?>"
                                                        alt="" style="width: 45px; height: 45px"
                                                        class="rounded-circle" />
                                                    <div class="ms-3">
                                                        <p class="fw-bold mb-1"><?php echo $row['lead_project_name'] ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo $row['client_name'] ?></td>
                                            <td>
                                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">

                                                    <?php
                              $sql1 = "SELECT staff_details_first_name,staff_details_last_name,task_name FROM task_assignee_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_assignee_data.task_assignee_id WHERE task_assignee_project_id = '$row[lead_project_table_id]' GROUP BY task_assignee_data.task_assignee_id LIMIT 3";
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
                                                            title="<?php echo $row1['staff_details_first_name'] . $row1['staff_details_last_name']; ?>">
                                                    </li>

                                                    <?php
                                  }
                                }
                              $sql2 = "SELECT COUNT(DISTINCT task_assignee_id) AS total_task_assignee FROM task_assignee_data WHERE task_assignee_project_id = '$row[lead_project_table_id]'";
                              $result2 = mysqli_query($conn, $sql2);
                              $row2 = mysqli_fetch_assoc($result2);
                              if ($row2['total_task_assignee'] >= 4)
                                {
                                $total_task_assignee = $row2['total_task_assignee'] - 3;

                                ?>

                                                    <li class="avatar">
                                                        <span class="avatar-initial rounded-circle"
                                                            data-bs-toggle="tooltip" data-mdb-ripple-init
                                                            data-mdb-tooltip-init data-mdb-placement="bottom"
                                                            title="<?php echo $total_task_assignee ?> more">+<?php echo $total_task_assignee ?></span>
                                                    </li>
                                                    <?php
                                }
                              ?>

                                                </ul>
                                            </td>
                                            <td><?php echo $row['lead_status'] ?></td>
                                            <td>
                                                <p class="fw-normal mb-1"><?php echo $row['lead_project_deal_amount'] ?>
                                                </p>
                                            </td>
                                            <td><?php echo $row['lead_project_deadline_date'] ?></td>
                                            <td>
                                                <span class="badge badge-success rounded-pill d-inline">In
                                                    Progress</span>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="profile-edit-btn" id="dropdownMenuButton"
                                                        data-mdb-dropdown-init data-mdb-ripple-init
                                                        aria-expanded="false">
                                                        <i class="uil uil-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <li><a class="dropdown-item"
                                                                href="project-details.php?id=<?php echo $id_secure_code; ?>"><i
                                                                    class="uil uil-eye"></i>View</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="edit-the-project.php?id=<?php echo $id_secure_code; ?>"><i
                                                                    class="uil uil-pen"></i> Edit</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="task-assignee.php?id=<?php echo $id_secure_code; ?>"><i
                                                                    class="uil uil-users-alt"></i> Collaborators</a>
                                                        </li>
                                                        <li><a class="project_disable_btn dropdown-item"
                                                                data-project_disable_table_id="<?php echo $row['lead_project_table_id'] ?>"
                                                                href="#"><i class="uil uil-folder-check"></i>Active</a>
                                                        </li>
                                                    </ul>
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
                                            <th>Project Title </th>
                                            <th>Client Name </th>
                                            <th>Team Members</th>
                                            <th>Lead Status</th>
                                            <th>Budget</th>
                                            <th>Due Date</th>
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
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/5.0.1/js/dataTables.fixedColumns.js"></script>

    <script>
    $(document).ready(function() {
        // Setup - add a text input to each footer cell
        $('#example tfoot th').each(function(i) {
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
        $(table.table().container()).on('keyup', 'tfoot input', function() {
            table
                .column($(this).data('index'))
                .search(this.value)
                .draw();
        });
    });
    </script>
    <script type="text/javascript">
    function status_update(value, user_id) {
        //alert(user_id);
        let url = "view-project.php";
        window.location.href = url + "?user_id=" + user_id + "&value=" + value;
    };
    </script>
</body>

</html>