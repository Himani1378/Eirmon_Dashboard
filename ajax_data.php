<?php
include ("connection.php");

if (
    isset($_POST['lead_project_client_name_id']) &&
    isset($_POST['lead_project_name']) &&
    isset($_POST['lead_project_location']) &&
    isset($_POST['lead_project_phone_no']) &&
    isset($_POST['lead_project_lead_by_id']) &&
    isset($_POST['lead_project_lead_status_id'])
)
    {
    $lead_project_name = mysqli_real_escape_string($conn, $_POST['lead_project_name']);
    $lead_project_client_name_id = mysqli_real_escape_string($conn, $_POST['lead_project_client_name_id']);
    $lead_project_phone_no = mysqli_real_escape_string($conn, $_POST['lead_project_phone_no']);
    $lead_project_location = mysqli_real_escape_string($conn, $_POST['lead_project_location']);
    $lead_project_followup_date = isset($_POST['lead_project_followup_date']) ? mysqli_real_escape_string($conn, $_POST['lead_project_followup_date']) : null;
    $lead_project_lead_by_id = mysqli_real_escape_string($conn, $_POST['lead_project_lead_by_id']);
    $lead_project_lead_status_id = mysqli_real_escape_string($conn, $_POST['lead_project_lead_status_id']);
    $lead_project_notes = isset($_POST['lead_project_notes']) ? mysqli_real_escape_string($conn, $_POST['lead_project_notes']) : null;

    // Check if the client already exists in client_data_table
    $check_client_sql = "SELECT * FROM client_data_table WHERE client_name = '$lead_project_client_name_id' AND client_phone_no = '$lead_project_phone_no' AND client_location = '$lead_project_location'";
    $check_client_result = mysqli_query($conn, $check_client_sql);

    if (mysqli_num_rows($check_client_result) > 0)
        {
        // Client exists, update the existing entry
        $client_row = mysqli_fetch_assoc($check_client_result);
        $client_id = $client_row['client_id'];

        $update_client_sql = "UPDATE client_data_table SET 
            client_name = '$lead_project_client_name_id',
            client_phone_no = '$lead_project_phone_no',
            client_location = '$lead_project_location'
            WHERE client_id = '$client_id'";

        if (mysqli_query($conn, $update_client_sql))
            {
            // Now check if the lead_project_client_name_id already exists in lead_project_data_table
            $check_lead_sql = "SELECT * FROM lead_project_data_table WHERE lead_project_client_name_id = '$client_id'";
            $check_lead_result = mysqli_query($conn, $check_lead_sql);

            if (mysqli_num_rows($check_lead_result) > 0)
                {
                // Lead exists, update the existing entry
                $update_lead_sql = "UPDATE lead_project_data_table SET 
                    lead_project_name = '$lead_project_name',
                    lead_project_phone_no = '$lead_project_phone_no',
                    lead_project_location = '$lead_project_location',
                    lead_project_followup_date = '$lead_project_followup_date',
                    lead_project_lead_by_id = '$lead_project_lead_by_id',
                    lead_project_lead_status_id = '$lead_project_lead_status_id',
                    lead_project_notes = '$lead_project_notes'
                    WHERE lead_project_client_name_id = '$client_id'";

                if (mysqli_query($conn, $update_lead_sql))
                    {
                    echo ($lead_project_lead_status_id == 3) ? 2 : 1; // Success: 2 for status 3, 1 for others
                    } else
                    {
                    echo "Failed to update lead data: " . mysqli_error($conn); // Detailed error message
                    }
                } else
                {
                // Insert data into lead_project_data_table
                $insert_lead_sql = "INSERT INTO lead_project_data_table (lead_project_name, lead_project_client_name_id, lead_project_phone_no, lead_project_location, lead_project_followup_date, lead_project_lead_by_id, lead_project_lead_status_id, lead_project_notes) VALUES ('$lead_project_name', '$client_id', '$lead_project_phone_no', '$lead_project_location', '$lead_project_followup_date', '$lead_project_lead_by_id', '$lead_project_lead_status_id', '$lead_project_notes')";

                if (mysqli_query($conn, $insert_lead_sql))
                    {
                    echo ($lead_project_lead_status_id == 3) ? 2 : 1; // Success: 2 for status 3, 1 for others
                    } else
                    {
                    echo "Failed to insert lead data: " . mysqli_error($conn); // Detailed error message
                    }
                }
            } else
            {
            echo "Failed to update client data: " . mysqli_error($conn); // Detailed error message
            }
        } else
        {
        // Insert data into client_data_table
        $insert_client_sql = "INSERT INTO client_data_table (client_name, client_phone_no, client_location) VALUES ('$lead_project_client_name_id', '$lead_project_phone_no', '$lead_project_location')";

        if (mysqli_query($conn, $insert_client_sql))
            {
            $client_id = mysqli_insert_id($conn);

            // Insert data into lead_project_data_table
            $insert_lead_sql = "INSERT INTO lead_project_data_table (lead_project_name, lead_project_client_name_id, lead_project_phone_no, lead_project_location, lead_project_followup_date, lead_project_lead_by_id, lead_project_lead_status_id, lead_project_notes) VALUES ('$lead_project_name', '$client_id', '$lead_project_phone_no', '$lead_project_location', '$lead_project_followup_date', '$lead_project_lead_by_id', '$lead_project_lead_status_id', '$lead_project_notes')";

            if (mysqli_query($conn, $insert_lead_sql))
                {
                echo ($lead_project_lead_status_id == 3) ? 2 : 1; // Success: 2 for status 3, 1 for others
                } else
                {
                echo "Failed to insert lead data: " . mysqli_error($conn); // Detailed error message
                }
            } else
            {
            echo "Failed to insert client data: " . mysqli_error($conn); // Detailed error message
            }
        }
    mysqli_close($conn);
    } else
    {
    // Detailed error message for missing fields
    }



//.................................................invoice view modal.................................

if (!empty($_GET['type']) && $_GET['type'] == 'invoice_id' && isset($_POST['invoice_id']))
    {
    $invoice_id = $_POST['invoice_id'];

    $sql = "SELECT * FROM  invoice_data_table JOIN client_data_table ON client_data_table.client_id = invoice_data_table.invoice_client_id  JOIN lead_project_data_table ON lead_project_data_table.lead_project_table_id = invoice_data_table.invoice_project_name_id  JOIN invoice_product_data_table ON invoice_product_data_table.invoice_number = invoice_data_table.invoice_id  WHERE invoice_id = '$invoice_id' LIMIT 1";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0)
        {
        $row = mysqli_fetch_assoc($result);


        $output .= "
            <table class='table table-dark table-striped'>
                <tbody>
                    
                    <tr>
                        <td>Invoice Number</td>
                        <td>{$row['invoice_no']}</td>
                    </tr>
                    <tr>
                        <td>Client Name</td>
                        <td>{$row['client_name']}</td>
                    </tr>
                    <tr>
                        <td>Project Name</td>
                        <td>{$row['lead_project_name']}</td>
                    </tr>
                    <tr>
                        <td>Date Issued</td>
                        <td>{$row['date_issued']}</td>
                    </tr>
                    <tr>
                        <td>Due Date</td>
                        <td>{$row['due_date']}</td>
                    </tr>
                    <tr>
                        <td>Sub Total</td>
                        <td>₹{$row['sub_total']}</td>
                    </tr>
                    <tr>
                        <td>Discount</td>
                        <td>{$row['discount_rate']}%</td>
                    </tr>
                    <tr>
                        <td>Tax</td>
                        <td>{$row['tax_rate']}%</td>
                    </tr>
                    <tr>
                    <td>Total Amount</td>
                    <td>₹{$row['total_amt']}</td>
                </tr>
                <tr>
                <td>Note</td>
                <td>{$row['invoice_note']}</td>
            </tr>";


        $output .= "
                </tbody>
            </table> ";
        echo $output;
        }
    }

//.................................adding expense source type .......................................


if (isset($_POST['source_names']))
    {
    $source_names = $_POST['source_names'];

    $sql = "INSERT INTO exp_source_type_data_table (source_names) VALUES ('$source_names')";
    if (mysqli_query($conn, $sql))
        {
        echo 1;
        } else
        {
        echo 0;
        }
    }


//  ------------------------------- source type table view ------------------------------------------------

if (!empty($_GET['type']) && $_GET['type'] == 'source_type_table')
    {

    $sql = "SELECT * FROM exp_source_type_data_table";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0)
        {
        while ($row = mysqli_fetch_assoc($result))
            {
            $source_type_status = $row['source_type_status'];
            if ($source_type_status == 1)
                {
                $source_type_status = 'Active';
                }
            if ($source_type_status == 0)
                {
                $source_type_status = 'Disable';
                }

            $output .= "
        <tr>
            <td>
                <div class='d-flex align-items-center'>
                    <div class='ms-3'>
                        <p class='fw-bold mb-1'>{$row['source_names']}</p>
                    </div>
                </div>
            </td>
        
            <td>
                <span class='badge badge-success rounded-pill d-inline'>{$source_type_status}</span>
            </td>
        
            <td>
                <div class='dropdown'>
                <button class='profile-edit-btn' id='update_exp_source_type_btn' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false' data-exp_source_type_id='{$row['exp_source_type_id']}'>
                <i class='uil uil-pen'></i> 
            </button>          
                    <button class='source_type_delete_btn profile-edit-btn' data-exp_source_type_id='{$row['exp_source_type_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                    <i class='uil uil-trash-alt'></i> 
                    </button>
                </div>
            </td>
        </tr>
    ";
            }
        }

    echo $output;
    }

//........................................loading exp source type in ref source.........................


if (isset($_POST['type']) && $_POST['type'] == "ref-source")
    {
    $sql = "SELECT * FROM exp_source_type_data_table";
    $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");
    $str = "<option value=''>Select Source Type</option>"; // Add the default option
    while ($row = mysqli_fetch_assoc($query))
        {
        $str .= "<option value='{$row['exp_source_type_id']}'>{$row['source_names']}</option>";
        }
    echo $str; // Echo the generated HTML options
    }


//.......................adding ref source..........................
if (isset($_POST['source_type_id']) && isset($_POST['ref_source_names']))
    {
    $source_type_id = $_POST['source_type_id'];
    $ref_source_names = $_POST['ref_source_names'];

    $sql = "INSERT INTO  expense_ref_source_data_table (source_type_id,ref_source_names) VALUES ('$source_type_id','$ref_source_names')";
    if (mysqli_query($conn, $sql))
        {
        echo 1;
        } else
        {
        echo 0;
        }
    }


//  ------------------------------- Ref Source table view ------------------------------------------------

if (!empty($_GET['type']) && $_GET['type'] == 'ref_source_table')
    {

    $sql = "SELECT * FROM expense_ref_source_data_table JOIN exp_source_type_data_table ON exp_source_type_data_table.exp_source_type_id = expense_ref_source_data_table.source_type_id ";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0)
        {
        while ($row = mysqli_fetch_assoc($result))
            {
            $ref_source_status = $row['ref_source_status'];
            if ($ref_source_status == 1)
                {
                $ref_source_status = 'Active';
                }
            if ($ref_source_status == 0)
                {
                $ref_source_status = 'Disable';
                }

            $output .= "
    <tr>
        <td>
            <div class='d-flex align-items-center'>
                <div class='ms-3'>
                    <p class='fw-bold mb-1'>{$row['source_names']}</p>
                </div>
            </div>
        </td>

        <td>
            <div class='d-flex align-items-center'>
                <div class='ms-3'>
                    <p class='fw-bold mb-1'>{$row['ref_source_names']}</p>
                </div>
            </div>
        </td>
    
        <td>
            <span class='badge badge-success rounded-pill d-inline'>{$ref_source_status}</span>
        </td>
    
        <td>
            <div class='dropdown'>
            <button class='ref_source_update_btn profile-edit-btn' data-exp_ref_source_id='{$row['exp_ref_source_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
            <i class='uil uil-pen'></i>
        </button>
                <button class='ref_source_delete_btn profile-edit-btn' data-ref_source_update_id='{$row['exp_ref_source_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                <i class='uil uil-trash-alt'></i>
                </button>

            </div>
        </td>
    </tr>
";
            }
        }

    echo $output;
    }

// ------------------------------- ref source delete ----------------------------------------------

if (isset($_POST['ref_source_update_id']))
    {
    $ref_source_id = $_POST['ref_source_update_id'];
    $sql = "DELETE FROM `expense_ref_source_data_table` WHERE exp_ref_source_id = '$ref_source_id'";
    if (mysqli_query($conn, $sql))
        {
        echo 1;
        } else
        {
        echo 0;
        }
    }

//........................................loading branch details in invoice.........................


if (isset($_POST['type']) && $_POST['type'] == "branch_details")
    {
    $sql = "SELECT * FROM branch_data_table";
    $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");
    $str = "<option value=''>Select Branch</option>"; // Add the default option
    while ($row = mysqli_fetch_assoc($query))
        {
        $str .= "<option value='{$row['branch_id']}'>{$row['branch_name']}</option>";
        }
    echo $str; // Echo the generated HTML options
    }



//................................................load bank account details in invoice...............................

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['type']) && $_POST['type'] == "branch_bank_details")
    {
    $branchId = $_POST['branch_id'];
    // Query to fetch branch bank details
    $sql = "SELECT bb.branch_bank_account_name, bb.branch_bank_code, bb.branch_bank_account_no 
                FROM branch_bank_data bb
                INNER JOIN branch_data_table bd ON bb.branch_data_table_id = bd.branch_id
                WHERE bd.branch_id = '$branchId'";
    $result = mysqli_query($conn, $sql);
    $bankDetails = mysqli_fetch_assoc($result);

    // Display branch bank details directly
    echo "<div id='branch_bank_account_name'>Bank Account Name: " . $bankDetails['branch_bank_account_name'] . "</div>";
    echo "<div id='branch_bank_code'>Bank Code: " . $bankDetails['branch_bank_code'] . "</div>";
    echo "<div id='branch_bank_account_no'>Bank Account Number: " . $bankDetails['branch_bank_account_no'] . "</div>";
    }












//.................................view contact modal............................................
if (!empty($_GET['type']) && $_GET['type'] == 'client_id' && isset($_POST['client_id']))
    {
    $client_id = $_POST['client_id'];

    $sql = "SELECT * FROM  client_data_table JOIN lead_project_data_table ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id  JOIN lead_status_data_table ON lead_status_data_table.lead_status_id = lead_project_data_table.lead_project_lead_status_id  JOIN lead_by_data_table ON lead_by_data_table.lead_by_id = lead_project_data_table.lead_project_lead_by_id  WHERE client_id = '$client_id' LIMIT 1";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0)
        {
        $row = mysqli_fetch_assoc($result);


        $output .= "
            <table class='table table-dark table-striped'>
                <tbody>
                    
                    <tr>
                        <td>Client Name</td>
                        <td>{$row['client_name']}</td>
                    </tr>
                    <tr>
                        <td>Phone Number</td>
                        <td>{$row['client_phone_no']}</td>
                    </tr>
                    <tr>
                        <td>Location</td>
                        <td>{$row['client_location']}</td>
                    </tr>
                    <tr>
                        <td>Project Name</td>
                        <td>{$row['lead_project_name']}</td>
                    </tr>
                    <tr>
                        <td>Start Date</td>
                        <td>{$row['lead_project_start_date']}</td>
                    </tr>
                    <tr>
                        <td>Due Date</td>
                        <td>{$row['lead_project_deadline_date']}</td>
                    </tr>
                    <tr>
                        <td>Lead By</td>
                        <td>{$row['lead_by']}</td>
                    </tr>
                    <tr>
                        <td>Lead Status</td>
                        <td>{$row['lead_status']}</td>
                    </tr>
                    <tr>
                    <td>Budget</td>
                    <td>₹{$row['lead_project_deal_amount']}</td>
                </tr>";


        $output .= "
                </tbody>
            </table> ";
        echo $output;
        }
    }


//  ------------------------------- load project activity log ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_profile_activity_log')
    {
    session_start();
    if (!isset($_SESSION["staff_login_id"]))
        {
        header("Location: login.php");
        }
    $logged_in_user_id = $_SESSION['staff_login_id'];
    $profile_staff_login_id = $_POST['profile_staff_login_id'];
    $sql = "SELECT * FROM `profile_activity_log` JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = profile_activity_log.profile_staff_login_id WHERE profile_activity_log.profile_staff_login_id = '$logged_in_user_id'  ORDER BY `profile_activity_log`.`profile_activity_log_date` DESC";

    // $sql = "SELECT * FROM profile_activity_log 
    //         JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = profile_activity_log.profile_staff_login_id 
    //         WHERE profile_activity_log.profile_staff_login_id = '$profile_staff_login_id' 
    //         ORDER BY profile_activity_log_id DESC LIMIT 5";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0)
        {
        while ($row = mysqli_fetch_assoc($result))
            {
            $project_activity = "";

            if ($row['login_yn'] == 1)
                {
                $project_activity = "User logged in at {$row['profile_activity_log_date']} {$row['profile_activity_log_time']}";
                } else if ($row['logout_yn'] == 1)
                {
                $project_activity = "User logged out at {$row['profile_activity_log_date']} {$row['profile_activity_log_time']}";
                } else if ($row['add_new_lead_yn'] == 1)
                {
                $sql1 = "SELECT lead_project_name FROM lead_project_data_table WHERE lead_project_table_id = '$row[add_new_lead_table_id]' LIMIT 1";
                $result1 = mysqli_query($conn, $sql1);
                $row1 = mysqli_fetch_assoc($result1);

                $project_activity = "Added New Lead ({$row1['lead_project_name']}) at {$row['profile_activity_log_date']} {$row['profile_activity_log_time']}";
                }

            $output .= "
                <li>
                    <div class='title-area'>
                        <p>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</p>
                    </div>
                    <div class='content-area-activity-timeline'>
                        <span class='activity-timeline-date-time'>{$row['profile_activity_log_date']}, {$row['profile_activity_log_time']}</span>
                        <p>{$project_activity}</p>
                    </div>
                </li>";
            }
        } else
        {
        $output .= "<li>No Activity found</li>";
        }

    echo $output;
    }





?>