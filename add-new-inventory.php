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
  <title>Add New Inventory</title>

  <!-- MDB -->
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
  <style>
    section.form-area {
      margin: 25px 20px 5px;
      background-color: #fff;
      padding: 24px;
    }

    .btn:not(:disabled):not(.disabled) {
      cursor: pointer;
      margin-top: 20px;
      margin-right: 20px;
    }
  </style>
  <style>
    .btn-row-remove {
      background-color: #dc3545;
      color: #fff;
      border: none;
      padding: 6px 12px;
      border-radius: 50%;
      transition: all 0.3s ease;
    }

    .btn-row-remove:hover {
      background-color: #c82333;
      color: #fff;
    }

    .btn-row-remove i {
      font-size: 1rem;
      vertical-align: middle;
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
      <h1>Add New Inventory</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Add New Inventory</li>
        </ol>
      </nav>
    </div>
    <!-- End Page Title -->







    <section class="form-area">
      <div class='container pt-5'>
        <div class="inventory-heading">
          <h1 class='text-center'>Add New Inventory</h1>
        </div>
        <hr>

        <form method='post' action='load-type.php' autocomplete='off'>
          <div class='row'>
            <div class='col-md-12'>
              <h5 class='text-area'>Inventory Details</h5>
              <table class='table table-bordered'>
                <thead class="tr-thing">
                  <tr>
                    <th>Item Type</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Description</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody id='product_tbody'>
                  <tr>
                    <td>
                      <select class='item_type form-select' name='inventory_type_id[]' id='item_type'
                        class='form-control type' data-mdb-autocomplete='true' required>
                        <option value='' disabled selected>Item Type</option>
                        <!-- data fatch by ajax -->
                      </select>
                    </td>
                    <td> <select class="item_name form-select" name='inventory_name_id[]' id="item_name"
                        class='form-control' data-mdb-autocomplete="true" required>
                        <option value="" disabled selected>Item Name</option>
                        <!-- data fatch by ajax -->
                      </select></td>
                    <td><input type='varchar' required name='quantity[]' class='form-control price'></td>
                    <td><input type='text' required name='description[]' class='form-control qty'></td>
                    <td>
                      <button type='button' class='btn btn-sm btn-row-remove'>
                        <i class='bi bi-x'></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
                <tfoot>
                  <tr>
                    <td><input type='button' value='+ Add Row' class='btn btn-primary btn-sm' id='btn-add-row'></td>
                  </tr>
                </tfoot>
              </table>

              <form class="row g-3 form-inner" method="POST" action="">
                <!-- Your form fields -->
                <div class="col-12">
                  <input type='submit' name='submit' value='Save Inventory' class='btn btn-success float-right'>
                </div>
              </form>

            </div>
          </div>
        </form>
      </div>
    </section>
  </main>






  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="css/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
  <!-- MDB -->
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

  <!-- adding cdn jquery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script>
   $(document).ready(function () {
  // Function to load item types
  function loadItemTypes() {
    $.ajax({
      url: "load-type.php",
      type: "POST",
      data: { type: "", id: "" },
      success: function (data) {
        $(".item_type:last").html(data); // Update only the last added row
      }
    });
  }

  // Function to load item names based on selected item type
  function loadItemNames(itemTypeSelect) {
    var itemType = $(itemTypeSelect).val();
    var itemNameSelect = $(itemTypeSelect).closest("tr").find(".item_name");
    $.ajax({
      url: "load-type.php",
      type: "POST",
      data: { type: "item_name_data", id: itemType },
      success: function (data) {
        $(itemNameSelect).html(data);
      }
    });
  }

  // Add Row Button Click Event
  $("#btn-add-row").click(function () {
    var row =
      "<tr>" +
      "<td><select class='item_type form-select' name='inventory_type_id[]' class='form-control type' data-mdb-autocomplete='true' required><option value='' disabled selected>Item Type</option></select></td>" +
      "<td><select class='item_name form-select' name='inventory_name_id[]' class='form-control' data-mdb-autocomplete='true' required><option value='' disabled selected>Item Name</option></select></td>" +
      "<td><input type='text' required name='quantity[]' class='form-control price'></td>" +
      "<td><input type='text' required name='description[]' class='form-control'></td>" +
      "<td><button type='button' class='btn btn-sm btn-row-remove'><i class='bi bi-x'></i></button></td>" +
      "</tr>";

    $("table tbody").append(row);
    loadItemTypes(); // Load item types for the newly added row
  });

  // Remove Row Button Click Event
  $("table").on("click", ".btn-row-remove", function () {
    $(this).closest("tr").remove();
  });

  // Event handler for item type change
  $("table").on("change", ".item_type", function () {
    loadItemNames(this); // Load item names based on selected item type
  });

  // Initially load item types for the first row
  loadItemTypes();
});

  </script>







</body>

</html>