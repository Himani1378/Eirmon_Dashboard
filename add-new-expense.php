<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}
include('connection.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add New Expense</title>


  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

  <!-- MDB -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/responsive.css" />
  <!--============= Icon Link========= -->
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
  <script src="https://kit.fontawesome.com/348356cdb0.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!--============= Icon Link========= -->

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet" />

  <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet" />
</head>

<body>

  <!--==================Sidebar Import Start=======================-->


  <?php

  include('sidebar.php')


  ?>




  <!--==================Sidebar Import End=======================-->


  <main id="main" class="main">


    <!--==================Header-topbar Import Start=======================-->

    <?php

    include('header-topbar.php')


    ?>
    <!--==================Header-topbar Import End=======================-->

    <div class="pagetitle">
      <h1>Add New Expense</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Add New Expense</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->


    <?php
    require("connection.php");
    ?>



    <section class="lead-form-area">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <form class="row g-3 form-inner" action="load-exp-type.php" method="POST">

            <div class="col-md-6">
              <select class="form-select" name="exp_mode_id" data-mdb-autocomplete="true" required>
                <option value="" disabled selected>Mode</option>
                <?php
                $query4 = "SELECT * FROM expense_mode_data_table";
                $query4_run = mysqli_query($conn, $query4);
                if (mysqli_num_rows($query4_run) > 0) {
                  foreach ($query4_run as $row) {

                ?>
                    <option value="<?php echo $row['exp_mode_id']; ?>">
                      <?php echo $row['exp_mode_names']; ?>
                    </option>
                <?php
                  }
                } else {
                  echo "No Record Found";
                }
                ?>
              </select>

            </div>

            <div class="col-md-6">
              <select class="form-select" name="exp_type_id" id="employee" data-mdb-autocomplete="true" required>
                <option value="" disabled selected>Expense Type</option>
                <?php
                $query2 = "SELECT * FROM expense_type_data_table";
                $query2_run = mysqli_query($conn, $query2);
                if (mysqli_num_rows($query2_run) > 0) {
                  foreach ($query2_run as $row) {

                ?>
                    <option value="<?php echo $row['exp_type_id']; ?>">
                      <?php echo $row['exp_type_names']; ?>
                    </option>
                <?php
                  }
                } else {
                  echo "No Record Found";
                }
                ?>
              </select>

            </div>

            <div class="col-md-6">
              <select class="form-select" name="exp_source_type_id" id="exp_source_type_id" data-mdb-autocomplete="true">
                <option value="" disabled selected>Expense Source Type</option>
                 <!-- data fatch by ajax -->


              </select>

            </div>

            <div class="col-md-6">
              <select class="form-select" name="exp_ref_source_id" id="exp_ref_source_id" data-mdb-autocomplete="true">
                <option value="" disabled selected>Ref Source</option>
               <!-- data fatch by ajax -->


              </select>

            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="number" name="exp_amount" class="form-control" id="deal_amount" required />
                <label for="" class="form-label">Expense Amount</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="number" name="exp_paid_amount" class="form-control" id="amount_received" required />
                <label for="" class="form-label">Paid Amount</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="number" name="exp_pending_amount" class="form-control" id="amount_pending" required readonly />
                <label for="" class="form-label">Pending Amount</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-outline">
                <input type="date" name="exp_date" class="form-control" id="" required />
                <label for="" class="form-label">Date</label>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-outline d-flex align-items-center justify-content-between">
                <label class="form-label mb-0">type</label>
                <div class="gender-inner">
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="exp_pay_type" id="inlineRadio1" value="credit" />
                    <label class="form-check-label" for="inlineRadio1">credit</label>
                  </div>

                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="exp_pay_type" id="inlineRadio2" value="debit" />
                    <label class="form-check-label" for="inlineRadio2">debit</label>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-outline">
                <input type="text" name="exp_narration" class="form-control" id=""  />
                <label for="" class="form-label">Narration</label>
              </div>
            </div>

            <div class="col-12">
              <button class="btn btn-primary w-100" name="savebtn" type="submit">Add
                Expense</button>
            </div>

          </form>
        </div>
      </div>
    </section>


  </main>






  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>


  <!-- JS for calculation deal amount -->
  <script>
    // Function to calculate pending amount
    function calculatePendingAmount() {
      var dealAmount = parseFloat(document.getElementById('deal_amount').value);
      var amountReceived = parseFloat(document.getElementById('amount_received').value);

      // Calculate pending amount
      var pendingAmount = dealAmount - amountReceived;

      // Display pending amount
      document.getElementById('amount_pending').value = pendingAmount.toFixed(2);
    }

    // Attach the function to input change events
    document.getElementById('deal_amount').addEventListener('input', calculatePendingAmount);
    document.getElementById('amount_received').addEventListener('input', calculatePendingAmount);

    // Calculate pending amount on page load
    calculatePendingAmount();
  </script>
   <script>
    $(document).ready(function () {
      function loaddata(type, category_id) {
        $.ajax({
          url: "load-exp-type.php",
          type: "POST",
          data: {
            type: type,
            id: category_id
          },
          success: function (data) {
            if (type == "ref_source_data") {
              $("#exp_ref_source_id").html(data);
            } else {
              $("#exp_source_type_id").append(data);
            }

          }
        });
      }
      loaddata();

      $("#exp_source_type_id").on("change", function () {
        var exp_source_type_id = $('#exp_source_type_id').val();

        loaddata("ref_source_data", exp_source_type_id);

      });


      // $(document).on("click","#btn-add-row" function () {
      //   loaddata();

      // });




    });
  </script>





</body>

</html>