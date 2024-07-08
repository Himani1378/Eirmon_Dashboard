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
        align-items: center;
        margin-bottom: 10px;
    }

    .btn-class h2 {
        margin-bottom: 0px;

    }

    button.archive-btn {
        background-color: #19aeff;
        border: none;
        padding: 7px 8px;
        border-radius: 5px;
        color: #fff;
        font-weight: 500;
        font-size: 12px;
        letter-spacing: 0.6px;
    }

    button.archive-btn a {
        color: #fff;
        font-weight: 500;
        font-size: 12px;
        letter-spacing: 0.6px;
    }

    a.user-status {
        color: #fff;
        padding: 8px;
    }

    button.tooltip-btn {
        background-color: #19aeff;
        border: none;
        padding: 7px 8px;
        border-radius: 5px;
        color: #fff;
        font-weight: 500;
        font-size: 12px;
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

    .table-filter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .table-filter .entries-container {
        display: flex;
    }

    .table-filter .entries-container {
        display: flex;
        align-items: center;
    }

    .table-filter .entries-container .form-select {
        width: 70px;
        margin-right: 10px;
        color: #000;
        font-weight: 500;
        display: inline-block;
        margin-bottom: 0;
    }

    .table-filter .entries-container label {
        color: #000;
        font-weight: 500;
    }

    .table-filter .search-container {
        display: flex;
        align-items: center;
    }

    .table-filter .search-container input {
        margin-left: 5px;
        padding: 5px 10px;
        color: #666;
        font-size: 15px;
    }

    td.todo-bg {
        background-color: #37C020;
        color: #fff;
    }

    td.in-progress-bg {
        background-color: #18C7FF;
        color: #fff;
    }


    a.lead-view i {
        color: #00639A;
    }

    a.lead-edit {
        background-color: #0AB39C;
        color: #fff;
        padding: 3px 6px;
        margin: 0 5px;
        border-radius: 2px;
    }

    a.lead-delete {
        background-color: #FF0A0A;
        color: #fff;
        padding: 3px 6px;
        border-radius: 2px;
        border-radius: 2px;
    }


    /*  */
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
                            <h2 class="table-heading">Leads</h2>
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
                                <div class="table-filter">
                                    <div class="entries-container">
                                        <select id="entriesPerPage" onchange="updateTable()" class="form-select">
                                            <option value="5">5</option>
                                            <option value="10">10</option>
                                            <option value="15">15</option>
                                        </select>
                                        <label for="entriesPerPage">Entries Per Page</label>
                                    </div>
                                    <div class="search-container">
                                        <label class="search-filter">Search:</label>
                                        <input type="text" id="searchInput" class="form-control"
                                            placeholder="Search for names.." oninput="updateTable()">
                                    </div>
                                </div>

                                <?php
include("connection.php");
$sql = "SELECT * FROM lead_project_data_table 
        JOIN lead_by_data_table ON lead_project_data_table.lead_project_lead_by_id = lead_by_data_table.lead_by_id 
        JOIN lead_status_data_table ON lead_project_data_table.lead_project_lead_status_id = lead_status_data_table.lead_status_id 
        JOIN client_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id 
        WHERE lead_project_user_status = 1";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
?>
                                <table id="tableBody" class="display table align-middle m-0 bg-white">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Lead Name</th>
                                            <th>Client Name</th>
                                            <th>Phone No.</th>
                                            <th>Location</th>
                                            <th>Lead By</th>
                                            <th>Lead Status</th>
                                            <th>Followup Date </th>

                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                while ($row = mysqli_fetch_array($result)) {
                                    $id_secure = $row["lead_project_table_id"];
                                    $id_secure_url = urlencode($id_secure);
                                    $id_secure_code = base64_encode($id_secure_url);

                                    // Determine the color based on the lead status
                                    $status_color = '';
                                    switch ($row['lead_status'])
                                        {
                                        case 'Todo':
                                            $status_color = 'background-color: #37C020; color: #fff; padding:5px 12px;';
                                            break;
                                        case 'In Talks':
                                            $status_color = 'background-color: #FFB119; color: #fff;  padding:5px 12px;';
                                            break;
                                            case 'Matured':
                                                $status_color = 'background-color: #00639A; color: #fff; padding:5px 12px;';
                                                break;
                                                case 'Halted':
                                                    $status_color = 'background-color: #FF0A0A; color: color: #fff; padding:5px 12px;';
                                                    break;
                                                    case 'In Process':
                                                        $status_color = 'background-color: #18C7FF; color: #fff; padding:5px 12px;';
                                                        break;
                                        // Add more cases if needed
                                        default:
                                            $status_color = 'background-color: #666; color: #fff;';
                                            break;
                                        }

                                ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="">
                                                        <p class="fw-bold mb-1">
                                                            <a class="projects-heading"
                                                                href="action-view-leads.php?id=<?php echo $id_secure_code; ?>">
                                                                <?php echo $row['lead_project_name']; ?>
                                                            </a>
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
                                            <td>
                                                <span class="badge rounded-pill d-inline "
                                                    style="<?php echo $status_color; ?>">
                                                    <?php echo $row['lead_status']; ?>
                                                </span>

                                            </td>


                                            <td><?php echo date('d/m/Y', strtotime($row['lead_project_followup_date'])); ?>
                                            </td>



                                            <td>
                                                <div class="action-eye">
                                                    <?php
                                            $query = "SELECT lead_project_user_status FROM lead_project_data_table WHERE lead_project_table_id = $id_secure";
                                            $result_status = mysqli_query($conn, $query);

                                            if ($result_status) {
                                                $row_status = mysqli_fetch_assoc($result_status);
                                                $status = $row_status['lead_project_user_status'];

                                                $actionText = ($status == 1) ? '<i class="uil uil-toggle-on"></i>' : '<i class="uil uil-toggle-off"></i>';

                                                echo '<a class="user-status" href="lead-user-status.php?lead_project_table_id=' . $id_secure_code . '">' . $actionText . '</a>';
                                            } else {
                                                echo "Error fetching status from the database: " . mysqli_error($conn);
                                            }
                                            ?>
                                                    <a class="lead-view" href="">
                                                        <i class="uil uil-eye"></i>
                                                    </a>

                                                    <a class="lead-edit"
                                                        href="edit-leads.php?id=<?php echo $id_secure_code; ?>">
                                                        Edit
                                                    </a>

                                                    <a class="lead-delete" href="">
                                                        Delete
                                                    </a>

                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                }
                                ?>
                                    </tbody>
                                </table>
                                <?php
                        } else {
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



    <script>
    let entriesPerPage = 5;

    function updateTable() {
        entriesPerPage = parseInt(document.getElementById('entriesPerPage').value);
        const tableBody = document.getElementById('tableBody');
        const rows = tableBody.getElementsByTagName('tr');
        const totalEntries = rows.length;

        let filter = document.getElementById('searchInput').value.toLowerCase();
        let filteredRows = Array.from(rows).filter(row => {
            // Iterate through all cells in the row
            let cells = row.getElementsByTagName("td");
            for (let cell of cells) {
                if (cell.textContent.toLowerCase().includes(filter)) {
                    return true;
                }
            }
            return false;
        });

        // Hide all rows
        for (let i = 0; i < totalEntries; i++) {
            rows[i].style.display = 'none';
        }

        // Display filtered rows within the pagination limits
        let start = 0;
        let end = Math.min(start + entriesPerPage, filteredRows.length);

        for (let i = start; i < end; i++) {
            filteredRows[i].style.display = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateTable();
    });
    </script>



</body>

</html>