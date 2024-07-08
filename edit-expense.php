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
  <title>Update Lead</title>



  <!-- MDB -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css" rel="stylesheet" />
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
      <h1>Update Expense</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Update Expense</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->






    <section class="lead-form-area">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <?php
          $exp_id = mysqli_real_escape_string($conn, $_GET["id"]);
          $id_decode_url = urldecode($exp_id);
          $id_secure_decode = base64_decode($id_decode_url);


          $sql = "SELECT * FROM expense_details_data_table WHERE exp_details_id = {$id_secure_decode}";
          $result = mysqli_query($conn, $sql) or die('query not run');

          if (mysqli_num_rows($result) > 0)
            {
            while ($row = mysqli_fetch_array($result))
              {

              ?>

              <form class="row g-3 form-inner" method="POST" action="load-exp-type.php">
                <div class="col-md-6">
                  <div class="form-outline">
                    <input type="hidden" name="exp_details_id" class="form-control"
                      value="<?php echo $row['exp_details_id']; ?>" required />
                    <select class="form-select" name="exp_mode_id" value="<?php echo $row['exp_mode_id'] ?>"
                      data-mdb-autocomplete="true">

                      <?php
                      $sql1 = "SELECT * FROM  expense_mode_data_table";
                      $result1 = mysqli_query($conn, $sql1) or die('query not run');
                      if (mysqli_num_rows($result1) > 0)
                        {
                        while ($row1 = mysqli_fetch_array($result1))
                          {
                          $select = ($row['exp_mode_id'] == $row1['exp_mode_id']) ? 'selected' : '';
                          ?>
                          <option <?php echo $select; ?> value="<?php echo $row1['exp_mode_id']; ?>">
                            <?php echo $row1['exp_mode_names']; ?>
                          </option>
                          <?php
                          }
                        }
                      ?>



                    </select>

                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-outline">
                    <select class="form-select" name="exp_type_id" value="<?php echo $row['exp_type_id'] ?>"
                      data-mdb-autocomplete="true">

                      <?php
                      $sql4 = "SELECT * FROM  expense_type_data_table";
                      $result4 = mysqli_query($conn, $sql4) or die('query not run');
                      if (mysqli_num_rows($result4) > 0)
                        {
                        while ($row4 = mysqli_fetch_array($result4))
                          {
                          $select = ($row['exp_type_id'] == $row4['exp_type_id']) ? 'selected' : '';
                          ?>
                          <option <?php echo $select; ?> value="<?php echo $row4['exp_type_id']; ?>">
                            <?php echo $row4['exp_type_names']; ?>
                          </option>
                          <?php
                          }
                        }
                      ?>



                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-outline">
                    <select class="form-select" name="exp_source_type_id" id="exp_source_type_id"
                      value="<?php echo $row['exp_source_type_id'] ?>" data-mdb-autocomplete="true">





                    </select>
                  </div>
                </div>



                <div class="col-md-6">
                  <div class="form-outline">
                    <select class="form-select" name="exp_ref_source_id" id="exp_ref_source_id"
                      value="<?php echo $row['exp_ref_source_id'] ?>" data-mdb-autocomplete="true">

                      <?php
                      $sql5 = "SELECT * FROM  expense_ref_source_data_table";
                      $result5 = mysqli_query($conn, $sql5) or die('query not run');
                      if (mysqli_num_rows($result5) > 0)
                        {
                        while ($row5 = mysqli_fetch_array($result5))
                          {
                          $select = ($row['exp_ref_source_id'] == $row5['exp_ref_source_id']) ? 'selected' : '';
                          ?>
                          <option <?php echo $select; ?> value="<?php echo $row5['exp_ref_source_id']; ?>">
                            <?php echo $row5['ref_source_names']; ?>
                          </option>
                          <?php
                          }
                        }
                      ?>



                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-outline" data-mdb-input-init>
                    <input type="number" name="exp_amount" class="form-control" id="deal_amount"
                      value="<?php echo $row['exp_amount']; ?>" required />
                    <label for="" class="form-label">Total Amount</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-outline" data-mdb-input-init>
                    <input type="number" name="exp_paid_amount" class="form-control" id="amount_received"
                      value="<?php echo $row['exp_paid_amount']; ?>" required />
                    <label for="" class="form-label">Paid Amount</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-outline" data-mdb-input-init>
                    <input type="number" name="exp_pending_amount" class="form-control" id="amount_pending"
                      value="<?php echo $row['exp_pending_amount']; ?>" required readonly />
                    <label for="" class="form-label">Pending Amount</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-outline" data-mdb-input-init>
                    <input type="date" name="exp_date" class="form-control" id="" value="<?php echo $row['exp_date']; ?>"
                      required />
                    <label for="" class="form-label">Date</label>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-outline d-flex align-items-center justify-content-between">
                    <label class="form-label mb-0">Payment Type</label>
                    <div class="gender-inner">
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="exp_pay_type" id="inlineRadio1" value="credit"
                          <?php echo ($row['exp_pay_type'] == 'credit') ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="inlineRadio1">Credit</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="exp_pay_type" id="inlineRadio2" value="debit"
                          <?php echo ($row['exp_pay_type'] == 'debit') ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="inlineRadio2">Debit</label>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="col-md-12">
                  <div class="form-outline" data-mdb-input-init>
                    <input type="text" name="exp_narration" class="form-control" id=""
                      value="<?php echo $row['exp_narration']; ?>"/>
                    <label for="" class="form-label">Narration</label>
                  </div>
                </div>

                <div class="col-12">
                  <button class="btn btn-primary w-100" name="savebutton" type="submit">Update
                    Expense</button>
                </div>

              </form>
              <?php
              }
            } ?>
        </div>
      </div>
    </section>


  </main>






  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.umd.min.js"></script>
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>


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
              $("#exp_source_type_id").html(data); // Change from append to html to replace existing options
            }
          },
          error: function (xhr, status, error) {
            console.error(xhr.responseText); // Log any errors to the console
          }
        });
      }

      // Initial load
      loaddata();

      // Event listener for change in exp_source_type_id
      $("#exp_source_type_id").on("change", function () {
        var exp_source_type_id = $(this).val(); // Get the selected value

        // Call loaddata with the appropriate type
        loaddata("ref_source_data", exp_source_type_id);
      });
    });

  </script>





</body>

</html>