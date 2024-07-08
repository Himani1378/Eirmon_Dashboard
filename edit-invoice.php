<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}

?>
<?php
include ("connection.php");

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
    $invoice_id = $_POST['invoice_id'];

    // Check if invoice data already exists
    $sql_check_invoice = "SELECT * FROM invoice_data_table WHERE invoice_no = '$invoice_no'";
    $result_check_invoice = mysqli_query($conn, $sql_check_invoice);

    if (mysqli_num_rows($result_check_invoice) > 0)
        {
        // Update invoice data
        $sql_update_invoice_data = "UPDATE invoice_data_table SET 
            invoice_client_id = '$invoice_client_id', 
            invoice_project_name_id = '$invoice_project_name_id',
            invoice_branch_id = '$invoice_branch_id', 
            date_issued = '$date_issued', 
            due_date = '$due_date', 
            sub_total = '$sub_total', 
            discount_rate = '$discount_rate', 
            tax_rate = '$tax_rate', 
            total_amt = '$total_amt', 
            invoice_note = '$invoice_note' 
            WHERE invoice_no = '$invoice_no'";
        $result_update_invoice_data = mysqli_query($conn, $sql_update_invoice_data);

        if ($result_update_invoice_data)
            {
            // Update or insert invoice product data
            $item_names = $_POST['item_names'];
            $costs = $_POST['cost_per_item'];
            $quantities = $_POST['quantity'];
            $prices = $_POST['price'];
            $item_info = $_POST['item_info'];
            $invoice_product_ids = $_POST['invoice_product_id'];

            // Loop through each item and update or insert invoice_product_data_table
            for ($i = 0; $i < count($item_names); $i++)
                {
                $item_name_id = $item_names[$i];
                $cost_per_item = $costs[$i];
                $quantity = $quantities[$i];
                $price = $prices[$i];
                $item_info_val = $item_info[$i];
                $invoice_product_id = $invoice_product_ids[$i];

                if (!empty($invoice_product_id))
                    {
                    // Update invoice product data
                    $sql_update_product_data = "UPDATE invoice_product_data_table SET 
                        item_names = '$item_name_id', 
                        cost_per_item = '$cost_per_item', 
                        quantity = '$quantity', 
                        price = '$price', 
                        item_info = '$item_info_val' 
                        WHERE invoice_product_id = '$invoice_product_id' AND invoice_number = '$invoice_id'";
                    mysqli_query($conn, $sql_update_product_data) or die("Error: " . mysqli_error($conn));
                    } else
                    {
                    // Insert new invoice product data
                    $sql_insert_product_data = "INSERT INTO invoice_product_data_table 
                        (invoice_number, item_names, cost_per_item, quantity, price, item_info) 
                        VALUES ('$invoice_id', '$item_name_id', '$cost_per_item', '$quantity', '$price', '$item_info_val')";
                    mysqli_query($conn, $sql_insert_product_data) or die("Error: " . mysqli_error($conn));
                    }
                }

            // Redirect to view-domain.php after successful update
            header("Location: view-invoice.php");
            exit(); // Terminate the script after redirection
            } else
            {
            echo "Error: " . mysqli_error($conn);
            }
        } else
        {
        echo "Invoice not found.";
        }
    }
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Invoice</title>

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
                    <h1>Edit Invoice</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active">
                                Edit Invoice
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- End Page Title -->




        <?php
        $invoice_id = mysqli_real_escape_string($conn, $_GET["id"]);
        $id_decode_url = urldecode($invoice_id);
        $id_secure_decode = base64_decode($id_decode_url);


        $sql = "SELECT * FROM  invoice_data_table WHERE invoice_id = {$id_secure_decode}";
        $result = mysqli_query($conn, $sql) or die('query not run');

        if (mysqli_num_rows($result) > 0)
            {
            while ($row = mysqli_fetch_array($result))
                {

                ?>

                <form method="POST" action="" autocomplete='off'>
                    <div class="select-area-invoice">
                        <div class="client-select">
                            <input type="hidden" name="invoice_id" class="form-control"
                                value="<?php echo $row['invoice_id']; ?>" required />
                            <select class="form-select" name="invoice_client_id" data-mdb-autocomplete="true"
                                onchange="updateInvoiceTo()">
                                <?php
                                $sql1 = "SELECT * FROM  client_data_table";
                                $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                if (mysqli_num_rows($result1) > 0)
                                    {
                                    while ($row1 = mysqli_fetch_array($result1))
                                        {
                                        $select = ($row['invoice_client_id'] == $row1['client_id']) ? 'selected' : '';
                                        ?>
                                        <option <?php echo $select; ?> value="<?php echo $row1['client_id']; ?>">
                                            <?php echo $row1['client_name']; ?>
                                        </option>
                                        <?php
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="project-list">
                            <select class="form-select" name="invoice_project_name_id" data-mdb-autocomplete="true">
                                <?php
                                $sql1 = "SELECT * FROM  lead_project_data_table";
                                $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                if (mysqli_num_rows($result1) > 0)
                                    {
                                    while ($row1 = mysqli_fetch_array($result1))
                                        {
                                        $select = ($row['invoice_project_name_id'] == $row1['lead_project_table_id']) ? 'selected' : '';
                                        ?>
                                        <option <?php echo $select; ?> value="<?php echo $row1['lead_project_table_id']; ?>">
                                            <?php echo $row1['lead_project_name']; ?>
                                        </option>
                                        <?php
                                        }
                                    }

                                       


                                ?>
                            </select>
                        </div>
                        <div class="branch-list">
                            <select class="form-select" name="invoice_branch_id" data-mdb-autocomplete="true"
                                onchange="updateInvoiceTo()">
                                <?php
                                $sql1 = "SELECT * FROM  branch_data_table";
                                $result1 = mysqli_query($conn, $sql1) or die('query not run');
                                if (mysqli_num_rows($result1) > 0)
                                    {
                                    while ($row1 = mysqli_fetch_array($result1))
                                     {
                                        $select = ($row['invoice_branch_id'] == $row1['branch_id']) ? 'selected' : '';
                                        ?>
                                        <option <?php echo $select; ?> value="<?php echo $row1['branch_id']; ?>">
                                            <?php echo $row1['branch_name']; ?>
                                            
                                            
                                        </option>
                                        <?php
                                        }
                                    }
                                ?>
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
                                                <div class="invoices-details">
                                                    <div class="logo-area-invoice">
                                                        <img src="images/logo.png" alt="">
                                                    </div>
                                                    <p>
                                                        <span id="branch-address"></span><br>
                                                        <span id="branch-email"></span><br>
                                                        <span id="branch-phone"></span>
                                                        <span id="branch_abn_number"></span>
                                                    </p>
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
                                                            <input type='text' name='invoice_no' id='number'
                                                                value="<?php echo $row['invoice_no'] ?>" required readonly
                                                                class='form-control'>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 mb-3 d-flex align-items-center justify-content-end">
                                                        <span class="fw-normal">Date Issued:</span>
                                                    </div>
                                                    <div class="col-sm-6 mb-3 ">
                                                        <input type="date" name="date_issued"
                                                            value="<?php echo $row['date_issued'] ?>"
                                                            class="form-control date-picker flatpickr-input"
                                                            placeholder="DD-MM-YYYY">
                                                    </div>

                                                    <div class="col-sm-6 mb-3 d-flex align-items-center justify-content-end">
                                                        <span class="fw-normal">Due Date:</span>
                                                    </div>
                                                    <div class="col-sm-6 mb-3">
                                                        <input type="date" name="due_date"
                                                            value="<?php echo $row['due_date'] ?>"
                                                            class="form-control date-picker flatpickr-input"
                                                            placeholder="DD-MM-YYYY">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr class="my-0">

                                    <div class="card-body">
                                        <div class="d-flex justify-content-between flex-wrap invoices-to-details">
                                            <div class="my-3">
                                                <h6>Invoice To :</h6>
                                                <p>
                                                    <span id="invoice-to-name"></span><br>
                                                    <span id="invoice-to-address"></span>
                                                </p>
                                            </div>
                                            <div class="my-3 bill-to-area">
                                                <h6>Bill To:</h6>
                                                <p>
                                                    <span id="bank-account-name"></span><br>
                                                    <span id="bank-code"></span><br>
                                                    <span id="bank-account-number"></span>
                                                </p>
                                            </div>
                                        </div>

                                        <?php
                                        // Fetch all rows of invoice product data associated with the invoice ID
                                        $sql_invoice_products = "SELECT * FROM invoice_product_data_table WHERE invoice_number = {$id_secure_decode}";
                                        $result_invoice_products = mysqli_query($conn, $sql_invoice_products);

                                        // Check if any rows are found
                                        if (mysqli_num_rows($result_invoice_products) > 0)
                                            {
                                            // Display a form for each row of invoice product data
                                            while ($product_row = mysqli_fetch_assoc($result_invoice_products))
                                                {
                                                ?>
                                                <hr class="my-0">
                                            </div>
                                            <div class="card-body">
                                                <form class="source-item pt-1">
                                                    <input type="hidden" name="invoice_product_id[]"
                                                        value="<?php echo $product_row['invoice_product_id']; ?>">
                                                    <div class="mb-3" data-repeater-list="group-a">

                                                        <div class="repeater-wrapper pt-0 pt-md-4">
                                                            <div class="d-flex border rounded position-relative pe-0">
                                                                <div class="row w-100 p-3">
                                                                    <div class="col-md-6 col-12 mb-md-0 mb-3">
                                                                        <h6 class="mb-2 repeater-title">Item</h6>
                                                                        <input type="text" name="item_names[]"
                                                                            class='form-control mb-3 name'
                                                                            value="<?php echo $product_row['item_names']; ?>">
                                                                        <textarea class="form-control" name='item_info[]' rows="2"
                                                                            placeholder="Item Information"><?php echo $product_row['item_info']; ?></textarea>
                                                                    </div>
                                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                                        <h6 class="mb-2 repeater-title">Cost</h6>
                                                                        <input type="text" name="cost_per_item[]"
                                                                            class='form-control cost'
                                                                            value="<?php echo $product_row['cost_per_item']; ?>">
                                                                    </div>
                                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                                        <div class="d-flex flex-column gap-2">
                                                                            <h6 class="mb-2 repeater-title">Quantity</h6>
                                                                            <input type="text" name="quantity[]"
                                                                                class='form-control quantity'
                                                                                value="<?php echo $product_row['quantity']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                                        <div class="d-flex flex-column gap-2">
                                                                            <h6 class="mb-2 repeater-title">Price</h6>
                                                                            <input type="text" name="price[]" class='form-control price'
                                                                                value="<?php echo $product_row['price']; ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="d-flex flex-column align-items-center justify-content-between border-start p-2">
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="repeater-wrapper" aria-label="Close"></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                        ?>


                                            <div class="row">
                                                <div class="col-3">
                                                    <button type="button"
                                                        class="btn-add-item btn btn-primary btn-sm waves-effect waves-light"
                                                        data-repeater-create=""><i class="mdi mdi-plus me-1"></i> Add
                                                        Item</button>
                                                </div>
                                                <div class="col-9">
                                                    <input type='text' name='sub_total' id='sub_total2' value="Sub Total"
                                                        class='form-control' required>
                                                </div>
                                            </div>
                                        </form>





                                        <hr class="">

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
                                                            <input type='text' id='sub_total' name='sub_total'
                                                                value="<?php echo $row['sub_total'] ?>" class='form-control'
                                                                required>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="style=" width:100px">Discount(%):</span>
                                                            <input type='text' name='discount_rate'
                                                                value="<?php echo $row['discount_rate'] ?>" id='discount_rate'
                                                                class='form-control' required>

                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span style="width:100px">GST(%):</span>
                                                            <input type='text' name='tax_rate'
                                                                value="<?php echo $row['tax_rate'] ?>" id='tax_rate'
                                                                class='form-control' required>
                                                        </div>
                                                        <hr>
                                                        <div class="d-flex justify-content-between">
                                                            <span style="width:100px">Total:</span>
                                                            <input type='text' name='total_amt'
                                                                value="<?php echo $row['total_amt'] ?>" id='total_amt'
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
                                                            placeholder="Invoice note"><?php echo $row['invoice_note'] ?></textarea>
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
                                            name="savebtn">Update Invoice</button>

                                    </div>
                                </div>
                            </div>

                        </div>

                    </section>
                </form>


                <?php

                }
            }
        ?>
        <?php
        $sql_clients = "SELECT * FROM client_data_table";
        $result_clients = mysqli_query($conn, $sql_clients) or die('query not run');
        if (mysqli_num_rows($result_clients) > 0)
            {
            while ($client = mysqli_fetch_array($result_clients))
                {
                echo "<div id='client-info-{$client['client_id']}' data-name='{$client['client_name']}' data-address='{$client['client_location']}' style='display: none;'></div>";
                }
                
            }
        ?>
        <?php
        $sql_branches = "SELECT * FROM branch_data_table";
        $result_branches = mysqli_query($conn, $sql_branches) or die('query not run');
        if (mysqli_num_rows($result_branches) > 0)
            {
            while ($branch = mysqli_fetch_array($result_branches))
                {
                $abn_number = ($branch['branch_abn_pan_type'] == 0) ? $branch['branch_abn_pan_no'] : '';
                echo "<div id='branch-info-{$branch['branch_id']}' 
                  data-address='Address: {$branch['branch_complete_address']}' 
                  data-email='Email: {$branch['branch_email']}' 
                  data-abn-number='Abn Number: {$abn_number}' 
                  style='display: none;'></div>";
                }
            }
        ?>

        <?php
        $sql_bank = "SELECT * FROM branch_bank_data JOIN branch_data_table ON branch_bank_data.branch_data_table_id = branch_data_table.branch_id";
        $result_bank = mysqli_query($conn, $sql_bank) or die('query not run');
        if (mysqli_num_rows($result_bank) > 0)
            {
            while ($bank = mysqli_fetch_array($result_bank))
                {
                echo "<div id='bank-info-{$bank['branch_data_table_id']}' data-account-name='{$bank['branch_bank_account_name']}' data-bank-code='{$bank['branch_bank_code']}' data-account-no='{$bank['branch_bank_account_no']}' style='display: none;'></div>";
                }
            }
        ?>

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
                const closeButton = repeaterWrapper.querySelector('.btn-close');
                closeButton.addEventListener('click', function () {
                    repeaterWrapper.remove();
                });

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
        // JavaScript function to update the Invoice To section based on the selected client and branch
        function updateInvoiceTo() {
            var clientSelect = document.getElementsByName("invoice_client_id")[0];
            var selectedClient = clientSelect.options[clientSelect.selectedIndex];
            var clientId = selectedClient.value;
            var clientInfoDiv = document.getElementById("client-info-" + clientId);
            if (clientInfoDiv) {
                document.getElementById("invoice-to-name").innerText = clientInfoDiv.getAttribute("data-name");
                document.getElementById("invoice-to-address").innerText = clientInfoDiv.getAttribute("data-address");
            }

            var branchSelect = document.getElementsByName("invoice_branch_id")[0];
            var selectedBranch = branchSelect.options[branchSelect.selectedIndex];
            var branchId = selectedBranch.value;
            var branchInfoDiv = document.getElementById("branch-info-" + branchId);
            if (branchInfoDiv) {
                document.getElementById("branch-address").innerText = branchInfoDiv.getAttribute("data-address");
                document.getElementById("branch-email").innerText = branchInfoDiv.getAttribute("data-email");
                document.getElementById("branch-phone").innerText = branchInfoDiv.getAttribute("data-phone");
                document.getElementById("branch_abn_number").innerText = branchInfoDiv.getAttribute("data-abn-number");
            }

            var bankSelect = document.getElementsByName("invoice_branch_id")[0];
            var selectedBank = bankSelect.options[bankSelect.selectedIndex];
            var bankId = selectedBank.value;
            var bankInfoDiv = document.getElementById("bank-info-" + bankId);
            if (bankInfoDiv) {
                document.getElementById("bank-account-name").innerText = bankInfoDiv.getAttribute("data-account-name");
                document.getElementById("bank-code").innerText = bankInfoDiv.getAttribute("data-bank-code");
                document.getElementById("bank-account-number").innerText = bankInfoDiv.getAttribute("data-account-no");
            }
        }

        // Run updateInvoiceTo on page load to set the initial values
        document.addEventListener("DOMContentLoaded", function () {
            updateInvoiceTo();
        });
    </script>



</body>

</html>