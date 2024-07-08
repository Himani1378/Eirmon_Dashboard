<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
  {
  header("Location: login.php");
  exit; // ensure no further code execution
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
  <title>View Expense</title>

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

    td.credit {
      background-color: #6fc76f;
      color: white;
    }

    td.debit {
      background-color: #e65555;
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
      <h1>View Expenses</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">View Expenses</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->


    <section class="lead-project-table">
      <div class="row">
        <div class="col-md-12">
          <div class="main-table">
            <div class="btn-class">
              <h2 class="table-heading">Expense's List</h2>
              <div class="expense-btn">
                <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                  data-mdb-placement="top" title="Add new Expense">
                  <a href="add-new-expense.php"><i class="fa-solid fa-plus"></i> Expense</a>
                </button>
                <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                  data-mdb-placement="top" title="Add new Expense Mode">
                  <a href="add-new-expense-mode.php"><i class="fa-solid fa-plus"></i> Expense Mode</a>
                </button>
                <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                  data-mdb-placement="top" title="Add new Expense Type">
                  <a href="add-new-expense-type.php"><i class="fa-solid fa-plus"></i> Expense Type</a>
                </button>
                <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                  data-mdb-placement="top" title="Add new Expense Source Type">
                  <a href="add-new-expense-source-type.php"><i class="fa-solid fa-plus"></i> Expense Source Type</a>
                </button>
                <button type="button" class="tooltip-btn" data-mdb-ripple-init data-mdb-tooltip-init
                  data-mdb-placement="top" title="Add new Ref Source">
                  <a href="add-new-expense-ref-source.php"><i class="fa-solid fa-plus"></i> Ref Source</a>
                </button>
              </div>
            </div>
            <div class="lead-table">
              <div class="table-responsive box">
                <?php include ("connection.php");
                $sql = "SELECT * FROM  expense_details_data_table JOIN expense_mode_data_table ON expense_details_data_table.exp_mode_id = expense_mode_data_table.exp_mode_id JOIN expense_ref_source_data_table ON expense_details_data_table.exp_ref_source_id = expense_ref_source_data_table.exp_ref_source_id JOIN expense_type_data_table ON expense_details_data_table.exp_type_id = expense_type_data_table.exp_type_id JOIN exp_source_type_data_table ON expense_details_data_table.exp_source_type_id = exp_source_type_data_table.exp_source_type_id  ";
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0)
                  {




                  ?>
                  <table id="example" class="table table-striped" style="width:100%">
                    <thead>
                      <tr>
                        <th>Expense Mode</th>
                        <th>Expense Type </th>
                        <th>Empense Source Type</th>
                        <th>Empense Ref Source </th>
                        <th>Total Amount</th>
                        <th>Paid Amount</th>
                        <th>Pending Amount</th>
                        <th>Date </th>
                        <th>Paytype </th>
                        <th>Narration</th>
                        <th>Edit</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php while ($row = mysqli_fetch_array($result))
                      {

                      $id_secure = $row["exp_details_id"];
                      $id_secure_url = urlencode($id_secure);
                      $id_secure_code = base64_encode($id_secure_url);

                      ?>
                        <tr>
                          <td>
                            <div class="projects-heading">
                              <h3> <?php echo $row['exp_mode_names']; ?></h3>
                            </div>
                          </td>
                          <td><?php echo $row['exp_type_names']; ?></td>
                          <td><?php echo $row['source_names']; ?></td>
                          <td><?php echo $row['ref_source_names']; ?></td>
                          <td><?php echo $row['exp_amount']; ?></td>
                          <td><?php echo $row['exp_paid_amount']; ?></td>
                          <td><?php echo $row['exp_pending_amount']; ?></td>
                          <td><?php echo $row['exp_date']; ?></td>
                          <td class="<?php echo ($row['exp_pay_type'] == 'credit') ? 'credit' : 'debit'; ?>">
                            <?php echo $row['exp_pay_type']; ?>
                          </td>
                          <td><?php echo $row['exp_narration']; ?></td>
                          <td>
                            <div class="action-eye">
                              <a class="" href="edit-expense.php?id=<?php echo $id_secure_code; ?>"><i
                                  class="uil uil-pen"></i></a>
                            </div>
                          </td>
                          <td>
                            <div class="action-eye">
                              <?php


                              $query = "SELECT exp_details_user_status FROM expense_details_data_table WHERE exp_details_id = $id_secure_url";
                              $result_status = mysqli_query($conn, $query);

                              if ($result_status)
                                {
                                $row_status = mysqli_fetch_assoc($result_status);
                                $status = $row_status['exp_details_user_status'];


                                $actionText = ($status == 1) ? '<i class="uil uil-toggle-on"></i>' : '<i class="uil uil-toggle-off"></i>';

                                echo '<a class="user-status" href="exp-user-status.php?exp_details_id=' . $id_secure_code . '">' . $actionText . '</a>';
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
                        <th>Expense Mode</th>
                        <th>Expense Type </th>
                        <th>Empense Source Type</th>
                        <th>Empense Ref Source </th>
                        <th>Total Amount</th>
                        <th>Paid Amount</th>
                        <th>Pending Amount</th>
                        <th>Date </th>
                        <th>Paytype </th>
                        <th>Narration</th>
                        <th>Edit</th>
                        <th>Actions</th>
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