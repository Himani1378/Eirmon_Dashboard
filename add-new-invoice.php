<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}

?>
<?php
include ("connection.php");

function generateInvoiceNumber($conn)
    {
    do
        {
        $invoice_no = 'INV-' . mt_rand(1, 9999); // Generates a random number between 1 and 9999
        $sql_check = "SELECT invoice_no FROM invoice_data_table WHERE invoice_no = '$invoice_no'";
        $result_check = mysqli_query($conn, $sql_check);
        } while (mysqli_num_rows($result_check) > 0);
    return $invoice_no;
    }

$generated_invoice_no = generateInvoiceNumber($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['savebtn']))
    {
    // Retrieve form data
    $invoice_no = $_POST['invoice_no'];
    $invoice_client_id = $_POST['invoice_client_id'];
    $invoice_project_name_id = $_POST['invoice_project_name_id'];
    $invoice_branch_id = $_POST['invoice_branch_id'];
    $date_issued = $_POST['date_issued'];
    $due_date = $_POST['due_date'];
    $invoice_note = $_POST['invoice_note'];
    $sub_total = $_POST['sub_total'];
    $discount_rate = $_POST['discount_rate'];
    $tax_rate = $_POST['tax_rate'];
    $total_amt = $_POST['total_amt'];

    // Insert data into invoice_data_table without invoice_product_id
    $sql_invoice_data = "INSERT INTO invoice_data_table (invoice_no, invoice_client_id, invoice_project_name_id, invoice_branch_id, date_issued, due_date, sub_total, discount_rate, tax_rate, total_amt, invoice_note) VALUES ('$invoice_no', '$invoice_client_id', '$invoice_project_name_id','$invoice_branch_id', '$date_issued', '$due_date','$sub_total','$discount_rate','$tax_rate','$total_amt', '$invoice_note')";
    $result_invoice_data = mysqli_query($conn, $sql_invoice_data);

    if ($result_invoice_data)
        {
        // Get the last inserted invoice_id
        $invoice_id = mysqli_insert_id($conn);

        // Loop through the item details to insert into invoice_product_data_table
        $item_names = $_POST['item_names'];
        $costs = $_POST['cost_per_item'];
        $quantities = $_POST['quantity'];
        $prices = $_POST['price'];
        $item_info = $_POST['item_info'];

        // Loop through each item and insert into invoice_product_data_table
        for ($i = 0; $i < count($item_names); $i++)
            {
            $item_name_id = $item_names[$i];
            $cost_per_item = $costs[$i];
            $quantity = $quantities[$i];
            $price = $prices[$i];
            $item_info_val = $item_info[$i]; // Assuming you have a field named item_info in your form

            // Insert data into invoice_product_data_table
            $sql_invoice_product_data = "INSERT INTO invoice_product_data_table (invoice_number, item_names, cost_per_item, quantity, price, item_info) VALUES ('$invoice_id', '$item_name_id', '$cost_per_item', '$quantity', '$price', '$item_info_val')";
            mysqli_query($conn, $sql_invoice_product_data) or die("Error: " . mysqli_error($conn));
            }

        // Redirect to view-domain.php after successful insertion
        header("Location: view-invoice.php");
        exit(); // Terminate the script after redirection
        } else
        {
        echo "Error: " . mysqli_error($conn);
        }
    }
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add New Invoice</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.2/css/dataTables.bootstrap5.css">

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
    <link rel="stylesheet" media="print" href="css/print.css">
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
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1>Add New Invoice</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active">
                                Add New Invoice
                            </li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-6">
                    <div class="btn-new-invoice">
                        <a href="add-new-invoice.php">Create New Invoices</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Title -->





        <form method="POST" action="" autocomplete='off'>
            <div class="select-area-invoice">

                <div class="client-select">
                    <select class='item_type form-select' name='invoice_client_id' id='invoice_client_id'
                        class='form-control type' data-mdb-autocomplete='true' required>
                        <option value='' disabled selected>Client Name</option>
                        <!-- data fatch by ajax -->
                    </select>
                </div>
                <div class="project-list">
                    <select class='item_type form-select' name='invoice_project_name_id' id='invoice_project_name_id'
                        class='form-control type' data-mdb-autocomplete='true' required>
                        <option value='' disabled selected>Project Name</option>
                        <!-- data fatch by ajax -->
                    </select>
                </div>
                <div class="branch-list">
                    <select class='item_type form-select' name='invoice_branch_id' id='invoice_branch_id'
                        class='form-control type' data-mdb-autocomplete='true' required>
                        <option value="" disabled selected>Branch Name</option>
                        <!-- data fatch by ajax -->
                        </option>

                    </select>
                </div>

            </div>

            <section class="add-invoices-area">
                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-12 col-xl-9">
                        <div class="card invoice-preview-card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <?php
                                        include ("connection.php");

                                        // Fetch branch details from the database
                                        $branches = [];
                                        $branchQuery = "SELECT branch_id, branch_complete_address, branch_email, branch_phone_number,branch_abn_pan_type,branch_abn_pan_no FROM branch_data_table";
                                        $branchResult = mysqli_query($conn, $branchQuery);
                                        while ($row = mysqli_fetch_assoc($branchResult))
                                            {
                                            $branches[$row['branch_id']] = $row;
                                            }
                                        ?>


                                        <?php foreach ($branches as $branch_id => $branch)
                                        { ?>
                                            <input type="hidden" id="branch_complete_address<?php echo $branch_id; ?>"
                                                value="<?php echo $branch['branch_complete_address']; ?>">
                                            <input type="hidden" id="branch_email<?php echo $branch_id; ?>"
                                                value="<?php echo $branch['branch_email']; ?>">
                                            <input type="hidden" id="branch_phone_number<?php echo $branch_id; ?>"
                                                value="<?php echo $branch['branch_phone_number']; ?>">
                                            <input type="hidden" id="branch_abn_number<?php echo $branch_id; ?>"
                                                value="<?php echo $branch['branch_abn_pan_type'] == 0 ? $branch['branch_abn_pan_no'] : ''; ?>">


                                        <?php } ?>


                                        <div class="invoices-details">
                                            <div class="logo-area-invoice">
                                                <img src="images/logo.png" alt="">
                                            </div>
                                            <p id="branch_complete_address" class="mb-1"></p>
                                            <p id="branch_email" class="mb-0"></p>
                                            <p id="branch_phone_number" class="mb-0"></p>
                                            <p id="branch_abn_number" class="mb-0"></p>
                                        </div>





                                    </div>
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-sm-6 d-flex align-items-center justify-content-end mb-3">
                                                <span class="h4 text-capitalize mb-0 text-nowrap">Invoice</span>
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <div class="input-group input-group-merge disabled">
                                                    <span class="input-group-text">#</span>
                                                    <input type='text' name='invoice_no' id='number' required
                                                        class='form-control'
                                                        value='<?php echo $generated_invoice_no; ?>' readonly>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-3 d-flex align-items-center justify-content-end">
                                                <span class="fw-normal">Date Issued:</span>
                                            </div>
                                            <div class="col-sm-6 mb-3 ">
                                                <input type="date" name="date_issued"
                                                    class="form-control date-picker flatpickr-input"
                                                    placeholder="DD-MM-YYYY">
                                            </div>

                                            <div class="col-sm-6 mb-3 d-flex align-items-center justify-content-end">
                                                <span class="fw-normal">Due Date:</span>
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <input type="date" name="due_date"
                                                    class="form-control date-picker flatpickr-input"
                                                    placeholder="DD-MM-YYYY">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-0">

                            <div class="card-body">
                                <div class="d-flex justify-content-between flex-wrap">

                                    <div class=" invoices-to-details">
                                        <div class="my-3">
                                            <h6>Invoice To:</h6>
                                            <p class="mb-1"></p>
                                            <p class="mb-0"></p>
                                            <p class="mb-0"></p>
                                        </div>
                                    </div>


                                    <div class="my-3 bill-to-area">
                                        <div class=" invoices-bill-to-details">
                                            <h6>Bill To:</h6>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td class="pe-3">
                                                            <div id="branch_bank_details">
                                                                <!-- Bank details will be displayed here -->
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td class="pe-3"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pe-3"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pe-3"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div>

                                <hr class="my-0">


                                <div class="card-body">
                                    <form class="source-item pt-1">
                                        <div class="mb-3" data-repeater-list="group-a">
                                            <div class="repeater-wrapper pt-0 pt-md-4">
                                                <div class="d-flex border rounded position-relative pe-0">
                                                    <div class="row w-100 p-3">
                                                        <div class="col-md-6 col-12 mb-md-0 mb-3">
                                                            <h6 class="mb-2 repeater-title">Item Name</h6>
                                                            <input type="text" name='item_names[]'
                                                                class='form-control mb-3 name'>
                                                            <textarea class="form-control" name='item_info[]' rows="2"
                                                                placeholder="Item Information"></textarea>
                                                        </div>
                                                        <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                            <h6 class="mb-2 repeater-title">Cost</h6>
                                                            <input type="text" name='cost_per_item[]'
                                                                class='form-control cost' placeholder="00" min="12">

                                                        </div>
                                                        <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                            <div class="d-flex flex-column gap-2">
                                                                <h6 class="mb-2 repeater-title">Quantity</h6>
                                                                <input type="text" name='quantity[]'
                                                                    class='form-control quantity' placeholder="00">
                                                            </div>

                                                        </div>

                                                        <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                            <div class="d-flex flex-column gap-2">
                                                                <h6 class="mb-2 repeater-title">Price</h6>
                                                                <input type="text" name='price[]'
                                                                    class='form-control price' placeholder="00" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex flex-column align-items-center justify-content-between border-start p-2">
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="repeater-wrapper"
                                                            aria-label="Close"></button>

                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-3">
                                                <button type="button"
                                                    class="btn-add-item btn btn-primary btn-sm waves-effect waves-light"
                                                    data-repeater-create=""><i class="mdi mdi-plus me-1"></i> Add
                                                    Item</button>
                                            </div>
                                            <div class="col-9">
                                                <input type='text' name='sub_total' id='sub_total2' value="Sub Total"
                                                    class='form-control' required readonly>
                                            </div>
                                        </div>
                                    </form>
                                </div>



                                <hr class="my-0">

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-md-0 mb-3">
                                            <!-- <div class="d-flex align-items-center gap-2 mb-3 mt-2">
                                                <label for="salesperson" class="text-heading">Salesperson: </label>
                                                <input type="text" class="form-control w-50" id="salesperson"
                                                    placeholder="Edward Crowley">
                                            </div> -->
                                            <div class="mb-4">
                                                <h6>Thanks For Your Business</h6>
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-flex justify-content-md-end mt-2">
                                            <div class="invoice-calculations">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span style="width:100px">Subtotal:</span>
                                                    <input type='text' id='sub_total' class='form-control' required readonly>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="style=" width:100px">Discount(%):</span>
                                                    <input type='text' name='discount_rate' id='discount_rate'
                                                        class='form-control' required>

                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span style="width:100px">GST(%):</span>
                                                    <input type='text' name='tax_rate' id='tax_rate'
                                                        class='form-control' required>
                                                </div>
                                                <hr>
                                                <div class="d-flex justify-content-between">
                                                    <span style="width:100px">Total:</span>
                                                    <input type='text' name='total_amt' id='total_amt'
                                                        class='form-control' required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <hr class="my-0">


                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="note" class="form-label fw-medium">Note:</label>
                                                <textarea class="form-control" name="invoice_note" rows="2" id="note"
                                                    placeholder="Invoice note"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3  invoice-actions">
                        <div class="card mb-4">
                            <div class="card-body">
                                <button class="btn btn-primary d-grid w-100 mb-3 waves-effect waves-light"
                                    data-bs-toggle="offcanvas" data-bs-target="#sendInvoiceOffcanvas">
                                    <span class="d-flex align-items-center justify-content-center text-nowrap"><i
                                            class="uil uil-message me-2"></i>Send Invoice</span>
                                </button>
                                <!-- <a href="" class="btn btn-outline-secondary d-grid w-100 mb-3 waves-effect">Preview</a> -->
                                <button type="submit" class="btn btn-outline-secondary d-grid w-100 waves-effect"
                                    name="savebtn">Save Invoice</button>

                            </div>
                        </div>
                    </div>

                </div>

            </section>
        </form>

    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.0.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.2/js/dataTables.bootstrap5.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>
    <script>
        $(document).ready(function () {
            $('#example').DataTable();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const addItemButton = document.querySelector('.btn-add-item');

            addItemButton.addEventListener('click', function () {
                const repeaterWrapper = document.querySelector('.repeater-wrapper').cloneNode(true);
                const inputs = repeaterWrapper.querySelectorAll('input[type="text"], textarea');

                inputs.forEach(input => {
                    input.value = ''; // Clearing the value
                });

                document.querySelector('.mb-3[data-repeater-list="group-a"]').appendChild(repeaterWrapper);

                // Add event listener for the close button
                // const closeButton = repeaterWrapper.querySelector('.btn-close');
                // closeButton.addEventListener('click', function () {
                //     repeaterWrapper.remove();
                // });

            });

        });
    </script>
    <script>
        $(document).ready(function () {
            $(".add-invoices-area").on("click", ".btn-close", function () {
                var container = $(this).closest(".repeater-wrapper");
                container.remove();
                subTotal();
            });

            $(".add-invoices-area").on("keyup", ".cost, .quantity", function () {
                var container = $(this).closest(".repeater-wrapper");
                var cost = Number(container.find(".cost").val());
                var quantity = Number(container.find(".quantity").val());
                var price = cost * quantity;
                container.find(".price").val(price);
                subTotal();
            });

            // Calculate total when discount or tax percentage is changed
            $(".add-invoices-area").on("keyup", ".cost, .quantity, #discount_rate, #tax_rate", function () {
                var container = $(this).closest(".add-invoices-area");
                var subTotal = Number(container.find("#sub_total").val());
                var discountPercentage = Number(container.find("#discount_rate").val());
                var taxPercentage = Number(container.find("#tax_rate").val());

                // Calculate total after applying discount
                var totalAfterDiscount = subTotal - (subTotal * (discountPercentage / 100));

                // Calculate total after applying tax
                var total = totalAfterDiscount + (totalAfterDiscount * (taxPercentage / 100));

                // Update total input field
                $("#total_amt").val(total.toFixed(2));
            });


            function subTotal() {
                var tot = 0;
                $(".price").each(function () {
                    tot += Number($(this).val());
                });
                $("#sub_total").val(tot);
                $("#sub_total2").val(tot);
            }
        });
    </script>


    <script>
        $(document).ready(function () {
            function loaddata(type, category_id) {
                $.ajax({
                    url: "ajax-invoice.php",
                    type: "POST",
                    data: {
                        type: type,
                        id: category_id
                    },
                    success: function (data) {
                        if (type == "project_name_data") {
                            $("#invoice_project_name_id").html(data);
                        } else if (type == "client_details") {
                            // Update HTML elements with client details
                            $(".invoices-to-details").html(data);
                        } else {
                            $("#invoice_client_id").append(data);
                        }
                    }
                });
            }

            // Load client data on page load
            loaddata();

            $("#invoice_client_id").on("change", function () {
                var invoice_client_id = $(this).val();

                // Load project data based on selected client ID
                loaddata("project_name_data", invoice_client_id);

                // Load client details based on selected client ID
                loaddata("client_details", invoice_client_id);
            });
        });
    </script>


    <script>
        $(document).ready(function () {
            function loaddata_branch() {
                $.ajax({
                    url: "ajax_data.php",
                    type: "POST",
                    data: {
                        type: "branch_details" // Pass type as empty string
                    },
                    success: function (data) {
                        $("#invoice_branch_id").html(data); // Populate dropdown with received data
                    }
                });
            }
            loaddata_branch();
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#invoice_branch_id').on('change', function () {
                var branchId = $(this).val();
                var address = $('#branch_complete_address' + branchId).val();
                var email = $('#branch_email' + branchId).val();
                var phone = $('#branch_phone_number' + branchId).val();
                var abn = $('#branch_abn_number' + branchId).val();

                $('#branch_complete_address').text('Address: ' + address);
                $('#branch_email').text('Email: ' + email);
                $('#branch_phone_number').text('Phone: ' + phone);
                $('#branch_abn_number').text('Abn Number: ' + abn);

                // Fetch branch bank details
                $.ajax({
                    url: "ajax_data.php",
                    type: "POST",
                    data: {
                        type: "branch_bank_details",
                        branch_id: branchId
                    },
                    success: function (data) {
                        // Display bank details received from PHP directly
                        $('#branch_bank_details').html(data);
                    }
                });
            });
        });
    </script>





</body>

</html>