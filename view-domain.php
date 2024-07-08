
<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
  {
  header("Location: login.php");
  }
?>
<?php
include ("connection.php");


if (isset($_GET["user_id"]) && isset($_GET['value']))
  {
  $user_id = $_GET['user_id'];
  $value = $_GET['value'];
  $sql1 = "UPDATE domain_data_table SET payment_status_id='$value' WHERE domain_id ='$user_id'";
  mysqli_query($conn, $sql1) or die(mysqli_error($conn));
  header("Location: view-domain.php");
  }

?>
<?php
function calculateDateDifference($specificDate)
  {
  $specificDateObj = DateTime::createFromFormat('Y-m-d', $specificDate);
  $today = new DateTime();
  $difference = $today->diff($specificDateObj)->days;
  return $difference;
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Domain</title>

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
      margin-bottom: 17px;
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
    }
    </style>
</head>

<body>
  <!--==================Sidebar Import Start=======================-->


  <?php

  include ('sidebar.php')


    ?>




  <!--==================Sidebar Import End=======================-->



  <main id="main" class="main">

    <!--==================Header-topbar Import Start=======================-->

    <?php

    include ('header-topbar.php')


      ?>
    <!--==================Header-topbar Import End=======================-->

    <div class="pagetitle">
      <h1>View Domain</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">View Domain</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->


    <section class="lead-project-table">
      <div class="row">
        <div class="col-md-12">
          <div class="main-table">
            <div class="btn-class">
              <h2 class="table-heading">User's Domain List</h2>
              <div class="add-domain-btn">
                <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                  data-mdb-placement="top" title="Add new Domain">
                  <a href="add-new-domain.php">Add <i class="fa-solid fa-plus"></i></a>
                </button>
              </div>


            </div>
            <div class="lead-table">
              <div class="table-responsive box">
                <?php include ("connection.php");
                $sql = "SELECT * FROM  domain_data_table JOIN lead_project_data_table ON domain_data_table.domain_project_id = lead_project_data_table.lead_project_table_id JOIN domain_names_data_table ON domain_data_table.domain_provider_id = domain_names_data_table.domain_name_id JOIN domain_hosting ON domain_data_table.domain_and_hosting = domain_hosting.domain_hosting_id";
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0)
                  {

                  ?>
                  <table id="example" class="table table-striped" style="width:100%">
                    <thead>
                      <tr>
                        <th>Domain Name</th>
                        <th>Project Name</th>
                        <th>Domain/Hosting</th>
                        <th>Domain Provider</th>
                        <th>Expiry Date</th>
                        <th>Domain Status</th>
                        <th>Payment Status</th>
                        <th>Hosting </th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Notes</th>
                        <th>Edit</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php while ($row = mysqli_fetch_array($result))
                      {

                      $id_secure = $row["domain_id"];
                      $id_secure_url = urlencode($id_secure);
                      $id_secure_code = base64_encode($id_secure_url);

                      ?>
                        <tr>
                          <td>
                            <div class="projects-heading">
                              <h3> <?php echo $row['domain_name']; ?></h3>
                            </div>
                          </td>
                          <td><?php echo $row['lead_project_name']; ?></td>
                          <td><?php echo $row['domain_hosting_names']; ?></td>
                          <td><?php echo $row['domain_provider_name']; ?></td>
                          <td><?php echo $row['expiry_date']; ?></td>
                          <!-- fun for date diff -->
                          <?php
                          $specificDate = $row['expiry_date'];
                          $daysDifference = calculateDateDifference($specificDate);


                          ?>

                          <td>
                            <?php
                            if ($daysDifference > 60)
                              {
                              echo "Active";
                              } elseif ($daysDifference <= 60 && $daysDifference > 15)
                              {
                              echo "Expiring Soon";
                              } else
                              {
                              echo "Need Immediate Action";
                              }
                            ?>
                          </td>

                          <td>
                            <select name="payment_status_id" id=""
                              onchange="status_update(this.options[this.selectedIndex].value,<?php echo $row['domain_id']; ?>)">
                              <option value="" disabled selected>Select Status</option>
                              <option value="1" <?php
                              if ($row['payment_status_id'] == 1)
                                {
                                echo 'selected';
                                }
                              ?>>
                                Invoice Sent
                              </option>

                              <option value="2" <?php
                              if ($row['payment_status_id'] == 2)
                                {
                                echo 'selected';
                                }
                              ?>>
                                Payment Received
                              </option>
                            </select>
                          </td>
                          <td><?php echo $row['hosting']; ?></td>
                          <td><?php echo $row['username']; ?></td>
                          <td><?php echo $row['password']; ?></td>
                          <td><?php echo $row['domain_notes']; ?></td>
                          <td>
                            <div class="action-eye">
                              <a class="" href="edit-domain.php?id=<?php echo $id_secure_code; ?>"><i
                                  class="uil uil-pen"></i></a>
                            </div>
                          </td>
                        </tr>
                        <?php
                      }
                    ?>
                    </tbody>
                    <tfoot>
                      <tr>
                      <th>Domain Name</th>
                        <th>Project Name</th>
                        <th>Domain/Hosting</th>
                        <th>Domain Provider</th>
                        <th>Expiry Date</th>
                        <th>Domain Status</th>
                        <th>Payment Status</th>
                        <th>Hosting </th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Notes</th>
                        <th>Edit</th>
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
</body>

</html>