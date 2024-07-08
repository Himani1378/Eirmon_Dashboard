<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
  {
  header("Location: login.php");
  }
?>
<?php
include ("connection.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>View Leads</title>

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
    .btn-class {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0px;
        align-items: center;

    }
    .btn-class h2 {
        margin-bottom: 0px;
        
    }

    button.archive-btn {
        background-color: #19aeff;
        border: none;
        padding: 10px;
        border-radius: 5px;
    }

    button.archive-btn a {
        color: #fff;
        font-size: 15px;
        font-weight: 700;
    }

    a.user-status {
        color: #fff;
        padding: 8px;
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

    a.projects-heading {
        color: #19aeff;
        font-family: "Jost", sans-serif;
        font-weight: 500;
        font-size: 13px;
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
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 500;
    }

    th input::placeholder {
        font-size: 12px;
        font-weight: 500;
    }

    section.lead-project-table .dt-search {
        display: none;
    }
    </style>
</head>
 

<body>
    <!--==================Sidebar Import Start=======================-->


    <?php include "sidebar.php"; ?>


    <!--==================Header-topbar Import Start=======================-->

    <?php include "header-topbar.php"; ?>
    <!--==================Header-topbar Import End=======================-->

    <!--==================Sidebar Import End=======================-->



    <main id="main" class="main">

       

        <div class="pagetitle">
            <h1>View Leads</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">View Leads</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->


        <section class="lead-project-table">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-table">
                        <div class="btn-class">
                            <h2 class="table-heading">Lead's List</h2>
                            <div class="add-lead-btn">
                                <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                                    data-mdb-placement="top" title="Add new Lead">
                                    <a href="add-new-leads.php">Add <i class="fa-solid fa-plus"></i></a>
                                </button>
                                <button class="archive-btn"><a href="archive-leads.php">Archive</a></button>
                            </div>


                        </div>
                        <div class="lead-table">
                            <div class="table-responsive box">
                                <?php include ("connection.php");
                $sql = "SELECT * FROM  lead_project_data_table JOIN lead_by_data_table ON lead_project_data_table.lead_project_lead_by_id = lead_by_data_table.lead_by_id JOIN lead_status_data_table ON lead_project_data_table.lead_project_lead_status_id = lead_status_data_table.lead_status_id JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id WHERE lead_project_user_status = 1";
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0)
                  {
                  ?>
                                <table id="add_lead" class="table align-middle mb-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Lead Project Name</th>
                                            <th>Client Name</th>
                                            <th>Phone No.</th>
                                            <th>Location</th>
                                            <th>Lead By</th>
                                            <th>Lead Status</th>
                                            <th>Followup Date </th>

                                            <th>Edit </th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_array($result))
                      {

                      $id_secure = $row["lead_project_table_id"];
                      $id_secure_url = urlencode($id_secure);
                      $id_secure_code = base64_encode($id_secure_url);

                      ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ms-3">
                                                        <p class="fw-bold mb-1"><a class="projects-heading"
                                                                href="action-view-leads.php?id=<?php echo $id_secure_code; ?>"><?php echo $row['lead_project_name']; ?></a>
                                                        </p>

                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="fw-normal mb-1"><?php echo $row['client_name']; ?></p>

                                            </td>
                                            <td>
                                                <p class="fw-normal mb-1"><?php echo $row['lead_project_phone_no']; ?>
                                                </p>

                                            </td>
                                            <td><?php echo $row['lead_project_location']; ?></td>
                                            <td><?php echo $row['lead_by']; ?></td>
                                            <td><?php echo $row['lead_status']; ?></td>
                                            <td><?php echo $row['lead_project_followup_date']; ?></td>


                                            <td>
                                                <div class="action-eye">
                                                    <a class=""
                                                        href="edit-leads.php?id=<?php echo $id_secure_code; ?>"><i
                                                            class="uil uil-pen"></i></a>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-eye">
                                                    <?php
                              $query = "SELECT lead_project_user_status FROM lead_project_data_table WHERE lead_project_table_id = $id_secure_url";
                              $result_status = mysqli_query($conn, $query);

                              if ($result_status)
                                {
                                $row_status = mysqli_fetch_assoc($result_status);
                                $status = $row_status['lead_project_user_status'];

                                $actionText = ($status == 1) ? '<i class="uil uil-toggle-on"></i>' : '<i class="uil uil-toggle-off"></i>';

                                echo '<a class="user-status" href="lead-user-status.php?lead_project_table_id=' . $id_secure_code . '">' . $actionText . '</a>';
                                } else
                                {
                                echo "Error fetching status from the database: " . mysqli_error($conn);
                                }
                              ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                      }
                    ?>
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th>Lead Project Name</th>
                                            <th>Client Name</th>
                                            <th>Phone No.</th>
                                            <th>Location</th>
                                            <th>Lead By</th>
                                            <th>Lead Status</th>
                                            <th>Followup Date </th>
                                            <th>Edit </th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                </table>

                                <?php
                  } else
                  {
                  echo "No records found.";
                  }
                ?>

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
        $('#add_lead tfoot th').each(function(i) {
            var title = $('#add_lead thead th')
                .eq($(this).index())
                .text();
            $(this).html(
                '<input type="text" placeholder="' + title + '" data-index="' + i + '" />'
            );
        });

        // DataTable
        var table = $('#add_lead').DataTable({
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
</body>

</html>