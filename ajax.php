<?php
session_start();
if (!isset($_SESSION["staff_login_id"])) {
    header("Location: login.php");
}
include('connection.php');
date_default_timezone_set("Asia/Kolkata");

//  ------------------------------- adding staff ------------------------------------------------
if (isset($_POST['staff_details_first_name']) && isset($_POST['staff_details_last_name']) && isset($_POST['staff_login_email']) && isset($_POST['staff_login_password']) && isset($_POST['staff_details_phone_no']) && isset($_POST['staff_details_dob']) && isset($_POST['staff_details_gender']) && isset($_POST['staff_details_state']) && isset($_POST['staff_details_country']) && isset($_POST['staff_details_address'])) {

    $staff_details_first_name = $_POST['staff_details_first_name'];
    $staff_details_last_name = $_POST['staff_details_last_name'];
    $staff_login_email = $_POST['staff_login_email'];
    $staff_login_password = password_hash($_POST['staff_login_password'], PASSWORD_BCRYPT);
    $staff_details_phone_no = $_POST['staff_details_phone_no'];
    $staff_details_dob = $_POST['staff_details_dob'];
    $staff_details_gender = $_POST['staff_details_gender'];
    $staff_details_state = $_POST['staff_details_state'];
    $staff_details_country = $_POST['staff_details_country'];
    $staff_details_address = $_POST['staff_details_address'];



    $sql3 = "SELECT staff_login_email FROM staff_login_data_table WHERE staff_login_email ='$staff_login_email' LIMIT 1";
    $result3 = mysqli_query($conn, $sql3);
    if (mysqli_num_rows($result3) == 0) {

        $sql = "INSERT INTO `staff_login_data_table`(`staff_login_email`, `staff_login_password`) VALUES ('$staff_login_email','$staff_login_password')";

        if (mysqli_query($conn, $sql)) {
            $sql1 = "SELECT staff_login_id FROM staff_login_data_table WHERE staff_login_email = '$staff_login_email' LIMIT 1";
            $result1 = mysqli_query($conn, $sql1) or die('error' . mysqli_error($conn));
            $row1 = mysqli_fetch_assoc($result1);
            $staff_details_login_id = $row1['staff_login_id'];


            $sql2 = "INSERT INTO `staff_details_data_table`(`staff_details_login_id`, `staff_details_first_name`, `staff_details_last_name`, `staff_details_phone_no`,`staff_details_dob`,`staff_details_gender`,`staff_details_state`,`staff_details_country`,`staff_details_address`) VALUES ('$staff_details_login_id','$staff_details_first_name','$staff_details_last_name','$staff_details_phone_no','$staff_details_dob','$staff_details_gender','$staff_details_state','$staff_details_country','$staff_details_address')";
            if (mysqli_query($conn, $sql2)) {
                echo 1;
            } else {
                echo 0;
            }
        } else {
            echo 0;
        }
    } else {
        echo 2;
    }

    mysqli_close($conn);
}


//  ------------------------------- adding events/meeting ------------------------------------------------
else if (isset($_POST['meeting_title']) && isset($_POST['meeting_type_id']) && isset($_POST['meeting_with_id']) && isset($_POST['meeting_date']) && isset($_POST['meeting_url']) && isset($_POST['meeting_description'])) {

    $meeting_title = $_POST['meeting_title'];
    $meeting_type_id = $_POST['meeting_type_id'];
    $meeting_with_id = $_POST['meeting_with_id'];
    $meeting_date = $_POST['meeting_date'];
    $meeting_time = $_POST['meeting_time'];
    $meeting_url = $_POST['meeting_url'];
    $meeting_description = $_POST['meeting_description'];




    $meeting_type_color = "";
    if ($meeting_type_id == 1) {
        $meeting_type_color = "#7FB3D5";
    }
    if ($meeting_type_id == 2) {
        $meeting_type_color = "#5CB85C";
    }
    if ($meeting_type_id == 3) {
        $meeting_type_color = "#FFA500";
    }
    if ($meeting_type_id == 4) {
        $meeting_type_color = "#A74AC7";
    }
    if ($meeting_type_id == 5) {
        $meeting_type_color = "#FF6347";
    }


    $sql1 = "INSERT INTO `meeting_data_table`(`meeting_title`, `meeting_type_id`, `meeting_with_id`, `meeting_date`,`meeting_time`,`meeting_url`,`meeting_description`,`meeting_type_color`) VALUES ('$meeting_title','$meeting_type_id','$meeting_with_id','$meeting_date','$meeting_time','$meeting_url','$meeting_description','$meeting_type_color')";
    if (mysqli_query($conn, $sql1)) {

        $sql2 = "SELECT meeting_data_table_id FROM meeting_data_table ORDER BY meeting_data_table_id DESC";
        $result2 = mysqli_query($conn, $sql2);
        $row2 = mysqli_fetch_assoc($result2);

        if (isset($_POST['meeting_staff_add_id'])) {
            $meeting_staff_add_id = $_POST['meeting_staff_add_id'];

            foreach ($meeting_staff_add_id as $meeting_with_staff_login_id) {


                $sql3 = "INSERT INTO meeting_with_staff_data (meeting_with_staff_meeting_data_table_id,meeting_with_staff_login_id) VALUES ('$row2[meeting_data_table_id]','$meeting_with_staff_login_id')";
                mysqli_query($conn, $sql3);
            }
        }

        echo 1;
    } else {
        echo 0;
    }

    mysqli_close($conn);
}

// -------------------------------- adding staff type -----------------------------------------------
else if (isset($_POST['staff_type_name'])) {
    $staff_type_name = $_POST['staff_type_name'];

    $sql = "INSERT INTO staff_type_data_table (staff_type_name) VALUES ('$staff_type_name')";
    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
}


// ------------------------------- staff type delete ----------------------------------------------
else if (isset($_POST['staff_type_delete_id'])) {
    $staff_type_id = $_POST['staff_type_delete_id'];
    $sql = "DELETE FROM `staff_type_data_table` WHERE staff_type_id = '$staff_type_id'";
    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
}


// ------------------------------- Staff Type Status Change ----------------------------------------------
else if (isset($_POST['staff_type_status_id'])) {

    $staff_type_id = $_POST['staff_type_status_id'];

    $sql = "SELECT staff_type_status FROM staff_type_data_table WHERE staff_type_id = '$staff_type_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row['staff_type_status'] == 1) {
        $sql1 = "UPDATE staff_type_data_table SET staff_type_status = 0 WHERE staff_type_id = '$staff_type_id' ";
        if (mysqli_query($conn, $sql1)) {
            echo 1;
        } else {
            echo 0;
        }
    }
    if ($row['staff_type_status'] == 0) {
        $sql1 = "UPDATE staff_type_data_table SET staff_type_status = 1 WHERE staff_type_id = '$staff_type_id' ";
        if (mysqli_query($conn, $sql1)) {
            echo 1;
        } else {
            echo 0;
        }
    }
}


//  ------------------------------- staff type table view ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'staff_type_table') {

    $sql = "SELECT staff_type_status,staff_type_name,staff_type_id FROM staff_type_data_table";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $staff_type_status = $row['staff_type_status'];
            if ($staff_type_status == 1) {
                $staff_type_status = 'Active';
                $staff_type_status_btn = '<i class="uil uil-toggle-on"></i>';
            }
            if ($staff_type_status == 0) {
                $staff_type_status = 'Disable';
                $staff_type_status_btn = '<i class="uil uil-toggle-off"></i>';
            }

            $output .= "
        <tr>
            <td>
                <div class='d-flex align-items-center'>
                    <div class='ms-3'>
                        <p class='fw-bold mb-1'>{$row['staff_type_name']}</p>
                    </div>
                </div>
            </td>
        
            <td>
                <span class='badge badge-success rounded-pill d-inline'>{$staff_type_status}</span>
            </td>
        
            <td>
                <div class='dropdown'>
                    <button class='staff_type_update_btn profile-edit-btn' data-staff_type_update_id='{$row['staff_type_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                    <i class='uil uil-pen'></i> 
                    </button>
                    <button class='staff_type_status_btn profile-edit-btn' data-staff_type_status_id='{$row['staff_type_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                    {$staff_type_status_btn}
                    </button>
                    <button class='staff_type_delete_btn profile-edit-btn' data-staff_type_id='{$row['staff_type_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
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


//  ------------------------------- Staff Type Update Form View ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'staff_type_update_id') {

    $staff_type_id  = $_POST['staff_type_update_id'];

    $sql = "SELECT staff_type_name,staff_type_id FROM staff_type_data_table WHERE staff_type_id = '$staff_type_id'";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "
        
    <div class='col-md-6'>
        <div class='form-outline'>
        <input type='hidden' name='staff_type_id_update' value='{$row['staff_type_id']}' >
            <input type='text' id='' name='staff_type_name_update' value='{$row['staff_type_name']}' class='form-control' required />
            <label class='form-label'>Add Staff Type</label>
        </div>
    </div>
    
    <div class='col-6'>
        <button class='btn btn-primary w-100' id='update_staff_type_btn' type='submit'>Update</button>
    </div>

    ";
    }

    echo $output;
}


// -------------------------------- Staff Type Update data -----------------------------------------------
else if (isset($_POST['staff_type_id_update']) && isset($_POST['staff_type_name_update'])) {

    $staff_type_id = $_POST['staff_type_id_update'];
    $staff_type_name = $_POST['staff_type_name_update'];

    $sql = "UPDATE staff_type_data_table SET staff_type_name = '$staff_type_name' WHERE staff_type_id = '$staff_type_id'";
    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }

    mysqli_close($conn);
}


// -------------------------------- adding Branch -----------------------------------------------
else if (isset($_POST['branch_name']) && isset($_POST['branch_complete_address']) && isset($_POST['branch_description']) && isset($_POST['branch_email']) && isset($_POST['branch_phone_number']) && isset($_POST['branch_abn_pan_type']) && isset($_POST['branch_abn_pan_no']) && isset($_POST['branch_bank_account_name']) && isset($_POST['branch_bank_code']) && isset($_POST['branch_bank_account_no'])) {

    $branch_name = $_POST['branch_name'];
    $branch_complete_address = $_POST['branch_complete_address'];
    $branch_description = $_POST['branch_description'];
    $branch_email = $_POST['branch_email'];
    $branch_phone_number = $_POST['branch_phone_number'];

    $branch_abn_pan_type = $_POST['branch_abn_pan_type'];
    $branch_abn_pan_no = $_POST['branch_abn_pan_no'];

    $branch_bank_account_name = $_POST['branch_bank_account_name'];
    $branch_bank_code = $_POST['branch_bank_code'];
    $branch_bank_account_no = $_POST['branch_bank_account_no'];

    $sql = "INSERT INTO branch_data_table (branch_name,branch_description,branch_complete_address,branch_email,branch_phone_number,branch_abn_pan_type,branch_abn_pan_no) VALUES ('$branch_name','$branch_description','$branch_complete_address','$branch_email','$branch_phone_number','$branch_abn_pan_type','$branch_abn_pan_no')";
    if (mysqli_query($conn, $sql)) {

        $sql1 = "SELECT branch_id FROM branch_data_table ORDER BY branch_id DESC LIMIT 1";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {
            $row = mysqli_fetch_assoc($result1);
            $last_inserted_branch_id = $row['branch_id'];

            $sql2 = "INSERT INTO branch_bank_data (branch_data_table_id,branch_bank_account_name,branch_bank_code,branch_bank_account_no) VALUES ('$last_inserted_branch_id','$branch_bank_account_name','$branch_bank_code','$branch_bank_account_no')";
            if (mysqli_query($conn, $sql2)) {
                echo 1;
            } else {
                echo 0;
            }
        } else {
            echo 0;
        }
    } else {
        echo 0;
    }
}


//  ------------------------------- Branch table view ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'branch_table') {

    $sql = "SELECT branch_status,branch_name,branch_description,branch_id FROM branch_data_table";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $branch_status = $row['branch_status'];
            if ($branch_status == 1) {
                $branch_status = 'Active';
                $branch_status_btn = '<i class="uil uil-toggle-on"></i>';
            }
            if ($branch_status == 0) {
                $branch_status = 'Disable';
                $branch_status_btn = '<i class="uil uil-toggle-off"></i>';
            }

            $output .= "
        <tr>
            <td>
                <div class='d-flex align-items-center'>
                    <div class='ms-3'>
                        <p class='fw-bold mb-1'>{$row['branch_name']}</p>
                    </div>
                </div>
            </td>

            <td>
                <div class='d-flex align-items-center'>
                    <div class='ms-3'>
                        <p class='fw-bold mb-1'>{$row['branch_description']}</p>
                    </div>
                </div>
            </td>
        
            <td>
                <span class='badge badge-success rounded-pill d-inline'>{$branch_status}</span>
            </td>
        
            <td>
                <div class='dropdown'>
                    <button class='branch_update_btn profile-edit-btn' data-branch_update_id='{$row['branch_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                    <i class='uil uil-pen'></i>
                    </button>
                    <button class='branch_status_update_btn profile-edit-btn' data-branch_status_update_id='{$row['branch_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                    {$branch_status_btn}
                    </button>

                </div>
            </td>
        </tr>
    ";
        }
    }

    echo $output;
}


//  ------------------------------- Branch Update Form View ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'branch_update_id') {

    $branch_id = $_POST['branch_update_id'];

    $sql = "SELECT branch_id,branch_name,branch_complete_address,branch_description,branch_email,branch_phone_number,branch_abn_pan_type,branch_abn_pan_no,branch_bank_account_name,branch_bank_code,branch_bank_account_no FROM branch_data_table JOIN branch_bank_data ON branch_bank_data.branch_data_table_id = branch_data_table.branch_id WHERE branch_id = '$branch_id'";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "
            <div class='col-md-6'>
            <div class='form-outline'>
                <input type='hidden' name='branch_id_update' value='{$row['branch_id']}' >
                <input type='text' id='' name='branch_name_update' value='{$row['branch_name']}' class='form-control' required />
                <label class='form-label'>Add Branch Location Name</label>
            </div>
        </div>
        <div class='col-md-6'>
            <div class='form-outline'>
                <input type='text' id='' name='branch_complete_address_update' value='{$row['branch_complete_address']}' class='form-control' required />
                <label class='form-label'>Add Branch Complete Address</label>
            </div>
        </div>
    
        <div class='col-md-6'>
            <div class='form-outline'>
                <input type='text' id='' name='branch_description_update' value='{$row['branch_description']}' class='form-control' required />
                <label class='form-label'>Add Branch Description</label>
            </div>
        </div>
    
        <div class='col-md-6'>
            <div class='form-outline'>
                <input type='email' id='' name='branch_email_update' value='{$row['branch_email']}' class='form-control' required />
                <label class='form-label'>Add Branch Email</label>
            </div>
        </div>
    
        <div class='col-md-6'>
            <div class='form-outline'>
                <input type='number' id='' name='branch_phone_number_update' value='{$row['branch_phone_number']}' class='form-control' required />
                <label class='form-label'>Add Branch Phone Number</label>
            </div>
        </div>

        <div class='col-md-6'>
            <div class='form-outline'>
        
                <div class='form-check form-check-inline'>
                    <input class='form-check-input' type='radio' name='branch_abn_pan_type_update' value='0' id='abnRadio' ";
        $output .= ($row['branch_abn_pan_type'] == '0') ? ' checked' : '';
        $output .= "/>
                    
                    <label class='form-check-label' for='abnRadio'>ABN</label>
                </div>
        
                <div class='form-check form-check-inline'>
                    <input class='form-check-input' type='radio' name='branch_abn_pan_type_update' value='1' id='panRadio' ";
        $output .= ($row['branch_abn_pan_type'] == '1') ? ' checked' : '';
        $output .= "/>
                    
                    <label class='form-check-label' for='panRadio'>PAN</label>
                </div>
        
            </div>
        </div>
      
        <div class='col-md-6'>
            <div class='form-outline'>
                <input type='text' id='' name='branch_abn_pan_no_update' value='{$row['branch_abn_pan_no']}' class='form-control' required />
                <label class='form-label'>ABN No./PAN No.</label>
            </div>
        </div>
        
        <!-- branch bank details -->
        <div class='col-md-12'>
            <h2 class='breadcrumb-item breadcrumb'>Add Branch Bank Details</h2>
        </div>
        
        <div class='col-md-6'>
            <div class='form-outline'>
                <input type='text' id='' name='branch_bank_account_name_update' value='{$row['branch_bank_account_name']}' class='form-control' required />
                <label class='form-label'>Account Name</label>
            </div>
        </div>
        
        <div class='col-md-6'>
            <div class='form-outline'>
                <input type='text' id='' name='branch_bank_code_update' value='{$row['branch_bank_code']}' class='form-control' required />
                <label class='form-label'>BSB Code/IFSE Code</label>
            </div>
        </div>
        
        <div class='col-md-6'>
            <div class='form-outline'>
                <input type='number' id='' name='branch_bank_account_no_update' value='{$row['branch_bank_account_no']}' class='form-control' required />
                <label class='form-label'>Account Number</label>
            </div>
        </div>
            
        <div class='col-12'>
            <button class='btn btn-primary w-100' id='branch_Update_btn' type='submit'>Update</button>
        </div>
    ";
    }

    echo $output;
}


// -------------------------------- Branch Update data -----------------------------------------------
else if (isset($_POST['branch_name_update']) && isset($_POST['branch_complete_address_update']) && isset($_POST['branch_description_update']) && isset($_POST['branch_email_update']) && isset($_POST['branch_phone_number_update']) && isset($_POST['branch_id_update']) && isset($_POST['branch_abn_pan_type_update']) && isset($_POST['branch_abn_pan_no_update']) && isset($_POST['branch_bank_account_name_update']) && isset($_POST['branch_bank_code_update']) && isset($_POST['branch_bank_account_no_update'])) {

    $branch_id = $_POST['branch_id_update'];

    $branch_name = $_POST['branch_name_update'];
    $branch_complete_address = $_POST['branch_complete_address_update'];
    $branch_description = $_POST['branch_description_update'];
    $branch_email = $_POST['branch_email_update'];
    $branch_phone_number = $_POST['branch_phone_number_update'];

    $branch_abn_pan_type = $_POST['branch_abn_pan_type_update'];
    $branch_abn_pan_no = $_POST['branch_abn_pan_no_update'];

    $branch_bank_account_name = $_POST['branch_bank_account_name_update'];
    $branch_bank_code = $_POST['branch_bank_code_update'];
    $branch_bank_account_no = $_POST['branch_bank_account_no_update'];



    $sql = "UPDATE branch_data_table SET branch_name = '$branch_name', branch_description = '$branch_description', branch_complete_address='$branch_complete_address', branch_email='$branch_email',branch_phone_number='$branch_phone_number',branch_abn_pan_type='$branch_abn_pan_type',branch_abn_pan_no='$branch_abn_pan_no' WHERE branch_id = '$branch_id'";
    if (mysqli_query($conn, $sql)) {

        $sql1 = "UPDATE branch_bank_data SET branch_bank_account_name = '$branch_bank_account_name', branch_bank_code='$branch_bank_code',branch_bank_account_no='$branch_bank_account_no' WHERE branch_data_table_id = '$branch_id'";
        if (mysqli_query($conn, $sql1)) {
            echo 1;
        } else {
            echo 0;
        }
    } else {
        echo 0;
    }

    mysqli_close($conn);
}


// ------------------------------- Branch Status Change ----------------------------------------------
else if (isset($_POST['branch_status_update_id'])) {
    $branch_id = $_POST['branch_status_update_id'];

    $sql = "SELECT branch_status FROM branch_data_table WHERE branch_id = '$branch_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row['branch_status'] == 1) {
        $sql1 = "UPDATE branch_data_table SET branch_status = 0 WHERE branch_id = '$branch_id' ";
        if (mysqli_query($conn, $sql1)) {
            echo 1;
        } else {
            echo 0;
        }
    }
    if ($row['branch_status'] == 0) {
        $sql1 = "UPDATE branch_data_table SET branch_status = 1 WHERE branch_id = '$branch_id' ";
        if (mysqli_query($conn, $sql1)) {
            echo 1;
        } else {
            echo 0;
        }
    }
}


// -------------------------------- adding Staff To Team -----------------------------------------------
else if (isset($_POST['team_staff_member_login_id']) && isset($_POST['team_staff_branch_id']) && isset($_POST['team_staff_type_id'])) {

    $team_staff_member_login_id = $_POST['team_staff_member_login_id'];
    $team_staff_branch_id = $_POST['team_staff_branch_id'];
    $team_staff_type_id = $_POST['team_staff_type_id'];

    $sql1 = "SELECT team_staff_member_login_id,team_staff_branch_id,team_staff_type_id FROM team_data_table WHERE team_staff_member_login_id= '$team_staff_member_login_id' AND team_staff_branch_id = '$team_staff_branch_id' AND team_staff_type_id = '$team_staff_type_id'";
    $result1 = mysqli_query($conn, $sql1);
    if (mysqli_num_rows($result1) > 0) {
        echo 2;
    } else {
        $sql = "INSERT INTO team_data_table (team_staff_member_login_id,team_staff_branch_id,team_staff_type_id) VALUES ('$team_staff_member_login_id','$team_staff_branch_id','$team_staff_type_id')";
        if (mysqli_query($conn, $sql)) {
            echo 1;
        } else {
            echo 0;
        }
    }

    mysqli_close($conn);
}


//  ------------------------------- staff view details modal ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'staff_details_login_id' && isset($_POST['staff_details_login_id'])) {
    $staff_details_login_id = $_POST['staff_details_login_id'];

    $sql = "SELECT staff_details_first_name,staff_details_last_name,staff_details_phone_no,staff_details_dob,staff_details_gender,s_name,countryName,staff_details_address,staff_login_email FROM staff_details_data_table JOIN staff_login_data_table ON staff_login_data_table.staff_login_id = staff_details_data_table.staff_details_login_id JOIN countries ON countries.c_id = staff_details_data_table.staff_details_country JOIN countries_state ON countries_state.s_id = staff_details_data_table.staff_details_state WHERE staff_details_login_id = '$staff_details_login_id' LIMIT 1";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "
            <table class='table table-dark table-striped'>
                <tbody>
                    
                    <tr>
                        <td>Full Name</td>
                        <td>{$row['staff_details_first_name']}  {$row['staff_details_last_name']}</td>
                    </tr>
                    <tr>
                        <td>Phone Number</td>
                        <td>{$row['staff_details_phone_no']}</td>
                    </tr>
                    <tr>
                        <td>D.O.B.</td>
                        <td>{$row['staff_details_dob']}</td>
                    </tr>
                    <tr>
                        <td>Gender</td>
                        <td>{$row['staff_details_gender']}</td>
                    </tr>
                    <tr>
                        <td>Country</td>
                        <td>{$row['countryName']}</td>
                    </tr>
                    <tr>
                        <td>State</td>
                        <td>{$row['s_name']}</td>
                    </tr>
                    <tr>
                        <td>Address</td>
                        <td>{$row['staff_details_address']}</td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>{$row['staff_login_email']}</td>
                    </tr>";

        $sql1 = "SELECT team_staff_branch_id,team_staff_type_id,branch_name,staff_type_name FROM team_data_table JOIN branch_data_table ON branch_data_table.branch_id =team_data_table.team_staff_branch_id JOIN staff_type_data_table ON staff_type_data_table.staff_type_id = team_data_table.team_staff_type_id WHERE team_staff_member_login_id = '$staff_details_login_id'";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {
            $i = 1;
            while ($row1 = mysqli_fetch_assoc($result1)) {
                $output .= "
                            <tr>
                                <td>Team {$i}</td>
                                <td>{$row1['staff_type_name']}  ( {$row1['branch_name']} )</td>
                            </tr>";
                $i++;
            }
        }


        $output .= "
                </tbody>
            </table> ";
        echo $output;
    }
}


// ------------------------------- adding task assignee -----------------------------------------
else if (isset($_POST['task_assignee_project_id']) && isset($_POST['task_name']) && isset($_POST['task_collaborator_id']) && isset($_POST['task_due_date']) && isset($_POST['tesk_due_time']) && isset($_FILES['task_attachments']) && isset($_POST['task_assignee_id']) && isset($_POST['task_status_id']) && isset($_POST['task_priority_id']) && isset($_POST['task_description'])) {

    $task_assignee_project_id = $_POST['task_assignee_project_id'];
    $task_name = $_POST['task_name'];
    $task_due_date = $_POST['task_due_date'];
    $tesk_due_time = $_POST['tesk_due_time'];
    $task_assignee_id = $_POST['task_assignee_id'];
    $task_status_id = $_POST['task_status_id'];
    $task_priority_id = $_POST['task_priority_id'];
    $task_description = $_POST['task_description'];

    $sql = "INSERT INTO task_assignee_data (task_assignee_project_id,task_name,task_due_date,tesk_due_time,task_assignee_id,task_status_id,task_priority_id,task_description) VALUES ('$task_assignee_project_id','$task_name','$task_due_date','$tesk_due_time','$task_assignee_id','$task_status_id','$task_priority_id','$task_description')";
    if (mysqli_query($conn, $sql)) {

        $sql1 = "SELECT task_assignee_table_id FROM task_assignee_data ORDER BY task_assignee_table_id DESC LIMIT 1";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {

            $row1 = mysqli_fetch_assoc($result1);

            $task_assignee_table_id = $row1['task_assignee_table_id'];

            // ------------------------------- adding project activity log data start -----------------------------------------------
            $project_activity_log_date = date("Y-m-d");
            $project_activity_log_time = date("h:i a");

            $sql4 = "INSERT INTO project_activity_log_data (project_activity_project_id,add_new_task_yn,add_new_task_table_id,project_activity_staff_login_id,project_activity_log_date,project_activity_log_time) VALUES ('$task_assignee_project_id','1','$task_assignee_table_id','$_SESSION[staff_login_id]','$project_activity_log_date','$project_activity_log_time')";
            mysqli_query($conn, $sql4);
            // ------------------------------- adding project activity log data end -----------------------------------------------


            $file_names = $_FILES['task_attachments']['name'];
            $file_tmp_names = $_FILES['task_attachments']['tmp_name'];

            for ($i = 0; $i < count($file_names); $i++) {
                $file_name = $file_names[$i];
                $file_tmp_name = $file_tmp_names[$i];

                $folder = "files/task_assignee_attachments/" . $task_assignee_table_id . "/";
                if (!file_exists($folder)) {
                    $folder_make = "files/task_assignee_attachments/" . $task_assignee_table_id;
                    mkdir($folder_make);
                }

                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                $new_file_name = rand() . "." . $extension;
                $path = $folder . $new_file_name;

                $sql2 = "INSERT INTO task_attachments_data (attachments_task_assignee_table_id, task_attachments) VALUES ('$task_assignee_table_id', '$path')";
                if (mysqli_query($conn, $sql2)) {
                    move_uploaded_file($file_tmp_name, $path);
                }
            }



            $task_collaborator_ids = $_POST['task_collaborator_id'];
            foreach ($task_collaborator_ids as $task_collaborator_id) {
                $sql3 = "INSERT INTO task_assignee_collaborator_data (collaborator_task_assignee_table_id,task_collaborator_id) VALUES ('$task_assignee_table_id','$task_collaborator_id')";

                mysqli_query($conn, $sql3);
            }
            echo 1;
        } else {
            echo 0;
        }
    } else {
        echo 0;
    }
}


//  ------------------------------- for view Task Assignee details ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'task_assignee_table_id' && isset($_POST['task_assignee_table_id'])) {
    $task_assignee_table_id = $_POST['task_assignee_table_id'];

    $sql = "SELECT lead_project_name,task_name,task_due_date,staff_details_first_name,staff_details_last_name,task_status,tesk_due_time,task_priority_name,task_description FROM task_assignee_data JOIN lead_project_data_table ON lead_project_data_table.lead_project_table_id = task_assignee_data.task_assignee_project_id JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_assignee_data.task_assignee_id JOIN task_status_data ON task_status_data.task_status_data_id = task_assignee_data.task_status_id JOIN task_priority_data ON task_priority_data.task_priority_data_id =task_assignee_data.task_priority_id WHERE task_assignee_table_id = '$task_assignee_table_id' ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "
            <table class='table table-dark table-striped'>
                <tbody>
                    
                    <tr>
                        <td>Project Name</td>
                        <td>{$row['lead_project_name']}</td>
                    </tr>
                    <tr>
                        <td>Task Name</td>
                        <td>{$row['task_name']}</td>
                    </tr>
                    <tr>
                        <td>Due Date</td>
                        <td>{$row['task_due_date']}</td>
                    </tr>

                    <tr>
                        <td>Due Time</td>
                        <td>{$row['tesk_due_time']}</td>
                    </tr>

                    <tr>
                        <td>Assignee To</td>
                        <td>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</td>
                    </tr>
                    <tr>
                        <td>Task Status</td>
                        <td>{$row['task_status']}</td>
                    </tr>

                    <tr>
                        <td>Priority</td>
                        <td>{$row['task_priority_name']}</td>
                    </tr>

                    <tr>
                        <td>Task Description</td>
                        <td>{$row['task_description']}</td>
                    </tr>

                    <tr>
                    <td>Collaborator</td>
                    <td>
                    ";


        $sql1 = "SELECT staff_details_first_name,staff_details_last_name FROM task_assignee_collaborator_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_assignee_collaborator_data.task_collaborator_id WHERE collaborator_task_assignee_table_id = '$task_assignee_table_id'";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {
            while ($row1 = mysqli_fetch_assoc($result1)) {
                $output .= "@{$row1['staff_details_first_name']} {$row1['staff_details_last_name']} ";
            }
        }

        $output .= "</td></tr>";


        $sql1 = "SELECT task_attachments FROM task_attachments_data WHERE attachments_task_assignee_table_id = '$task_assignee_table_id'";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {
            $i = 1;
            while ($row1 = mysqli_fetch_assoc($result1)) {
                $output .= "
                                        <tr>
                                            <td>Attachment {$i}</td> 
                                            <td><a class='btn download_btn' href='{$row1['task_attachments']}' download>Download</a></td>
                                        </tr>";
                $i++;
            }
        }





        $output .= "
                </tbody>
            </table> ";
        echo $output;
    }
}


//  ------------------------------- view Comment modal ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'task_assignee_table_id_comment' && isset($_POST['task_assignee_table_id_comment'])) {

    $task_assignee_table_id_comment = $_POST['task_assignee_table_id_comment'];

    $sql = "SELECT task_comment_table_id,staff_details_first_name,staff_details_last_name,task_comment,task_comment_staff_login_id FROM task_comment_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_comment_data.task_comment_staff_login_id WHERE task_comment_assignee_table_id = '$task_assignee_table_id_comment' ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));


    $output = "<input type='hidden' id='task_assignee_table_id_comment' value='" . $task_assignee_table_id_comment . "'>";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {




            $output .= "
    <div class='container my-2 py-2 text-body'>
        <div class='row d-flex justify-content-start'>
            <div class='col-md-12'>";

            $output .= "
                <div class='d-flex flex-start mb-2'>
                    <img class='rounded-circle shadow-1-strong me-3' src='images\user-img.jpg' alt='avatar' width='50' height='50' />
                    <div class='card w-100'>
                        <div class='card-body p-4'>
                            <div class=''>
                                <h5>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</h5>
                                <p class='small'>3 hours ago</p>
                                <p>
                                {$row['task_comment']}
                                </p>
                                <div class='d-flex justify-content-between align-items-center'>
                                    <button type='submit' class='task_comment_reply_btn_id link-muted' data-reply_to_name='{$row['staff_details_first_name']} {$row['staff_details_last_name']}' data-reply_to_id='{$row['task_comment_staff_login_id']}' value='{$row['task_comment_table_id']}' ><i class='fas fa-reply me-1'></i> Reply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            ";



            $sql1 = "SELECT task_comment_reply_to_staff_login_id,staff_details_first_name,staff_details_last_name,task_comment_reply,task_comment_reply_staff_login_id FROM task_comment_reply_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_comment_reply_data.task_comment_reply_staff_login_id WHERE reply_task_comment_table_id= '$row[task_comment_table_id]'";
            $result1 = mysqli_query($conn, $sql1) or die(mysqli_error($conn));


            if (mysqli_num_rows($result1) > 0) {
                while ($row1 = mysqli_fetch_assoc($result1)) {

                    $output .= "
            <div class='d-flex flex-start mb-2 reply'>
                <img class='rounded-circle shadow-1-strong me-3' src='images\user-img.jpg' alt='avatar' width='50' height='50' />
                <div class='card w-100'>
                    <div class='card-body p-4'>
                        <div class=''>
                            <h5>{$row1['staff_details_first_name']} {$row1['staff_details_last_name']} {$row1['task_comment_reply_to_staff_login_id']}</h5>
                            <p class='small'>3 hours ago</p>
                            <p>
                            {$row1['task_comment_reply']}
                            </p>
                            <div class='d-flex justify-content-between align-items-center'>
                                <button type='submit' class='task_comment_reply_btn_id link-muted' data-reply_to_name='{$row1['staff_details_first_name']} {$row1['staff_details_last_name']}' data-reply_to_id='{$row1['task_comment_reply_staff_login_id']}' value='{$row['task_comment_table_id']}' ><i class='fas fa-reply me-1'></i> Reply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            ";
                }
            }


            $output .= "
            </div>
        </div>
    </div>
    ";
        }
    }
    echo $output;
}


// ------------------------------ add task comment --------------------------------------------------------
else if (isset($_POST['task_assignee_table_id_comment']) && isset($_POST['comment_user_id']) &&  isset($_POST['task_comment'])) {

    $task_comment_assignee_table_id = $_POST['task_assignee_table_id_comment'];
    $task_comment_staff_login_id = $_POST['comment_user_id'];
    $task_comment = $_POST['task_comment'];

    $sql = "INSERT INTO task_comment_data (task_comment_assignee_table_id,task_comment_staff_login_id,task_comment) VALUES ('$task_comment_assignee_table_id','$task_comment_staff_login_id','$task_comment')";
    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
}


// ------------------------------ add task comment Reply --------------------------------------------------------
else if (isset($_POST['reply_task_comment_table_id']) && isset($_POST['task_comment_reply']) && isset($_POST['task_comment_reply_to_staff_login_id'])) {

    $reply_task_comment_table_id = $_POST['reply_task_comment_table_id'];
    $task_comment_reply = $_POST['task_comment_reply'];
    $task_comment_reply_to_staff_login_id = $_POST['task_comment_reply_to_staff_login_id'];

    $sql = "INSERT INTO task_comment_reply_data (reply_task_comment_table_id,task_comment_reply,task_comment_reply_staff_login_id,task_comment_reply_to_staff_login_id) VALUES ('$reply_task_comment_table_id','$task_comment_reply','$_SESSION[staff_login_id]','$task_comment_reply_to_staff_login_id')";
    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
}


//  ------------------------------- View Task Assignee details Update modal ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'task_assignee_table_id_update') {
    $task_assignee_table_id_update = $_POST['task_assignee_table_id_update'];

    $sql = "SELECT lead_project_name,task_assignee_table_id,task_name,task_due_date,tesk_due_time,task_assignee_id,task_status_id,task_priority_id,task_description FROM task_assignee_data JOIN lead_project_data_table ON lead_project_data_table.lead_project_table_id = task_assignee_data.task_assignee_project_id WHERE task_assignee_table_id = '$task_assignee_table_id_update' ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "
    <div class=' col-md-6'>
        <div class='form-outline' data-mdb-input-init>
            <input type='hidden' value='{$row['task_assignee_table_id']}' name='task_assignee_table_id_update' class='form-control' required readonly/>
            <input type='text' value='{$row['lead_project_name']}' name='' class='form-control' required readonly/>
            <label class='form-label'>Project Name</label>
        </div>
    </div>


    <div class=' col-md-6'>
        <div class='form-outline' data-mdb-input-init>
            <input type='text' value='{$row['task_name']}' name='task_name_update' class='form-control' required />
            <label class='form-label'>Task Name</label>
        </div>
    </div>



    <div class='col-md-6'>
        <div class='form-outline'>
            <input type='date' value='{$row['task_due_date']}' name='task_due_date_update' class='form-control' required />
            <label class='form-label'>Due Date</label>
        </div>
    </div>

    <div class='col-md-6'>
        <div class='form-outline'>
            <input type='time' value='{$row['tesk_due_time']}' class='form-control' name='tesk_due_time_update' required />
            <label for='' class='form-label'>Due Time</label>
        </div>
    </div>

    <div class='col-md-6'>
        <div class='form-outline'>
            <input type='file'  name='task_attachments_update[]' class='form-control' id='' required multiple />
        </div>
    </div>

    <div class='col-md-6'>
        <select class='form-select' id='collaborator_select_id_update' name='task_collaborator_id_update[]' data-mdb-autocomplete='true' multiple>
            <option value='' disabled selected>Select Collaborator</option>
            ";
        $sql1 = 'SELECT staff_details_login_id,staff_details_first_name,staff_details_last_name FROM staff_details_data_table';
        $result1 = mysqli_query($conn, $sql1) or die('query not run');
        if (mysqli_num_rows($result1) > 0) {
            $selectedOptions = array(); // Array to hold selected values
            // Fetching selected options from database
            $sql5 = "SELECT task_collaborator_id FROM task_assignee_collaborator_data WHERE collaborator_task_assignee_table_id ='$row[task_assignee_table_id]' ";
            $result5 = mysqli_query($conn, $sql5);
            while ($row5 = mysqli_fetch_assoc($result5)) {
                $selectedOptions[] = $row5['task_collaborator_id'];
            }

            while ($row1 = mysqli_fetch_array($result1)) {
                // Check if current option's value exists in the selectedOptions array
                $select = (in_array($row1['staff_details_login_id'], $selectedOptions)) ? 'selected' : '';

                $output .= "<option {$select} value='{$row1['staff_details_login_id']}'>{$row1['staff_details_first_name']} {$row1['staff_details_last_name']}</option>";
            }
        }
        $output .= "
         
        </select>
    </div>

    <div class='col-md-6'>
        <select class='form-select' name='task_assignee_id_update' data-mdb-autocomplete='true'>
            <option value='' disabled selected>Assignee</option>
            ";
        $sql2 = 'SELECT staff_details_login_id,staff_details_first_name,staff_details_last_name FROM staff_details_data_table';
        $result2 = mysqli_query($conn, $sql2) or die('query not run');
        if (mysqli_num_rows($result2) > 0) {
            while ($row2 = mysqli_fetch_array($result2)) {

                $select = ($row2['staff_details_login_id'] == $row['task_assignee_id']) ? 'selected' : '';

                $output .= "<option {$select} value='{$row2['staff_details_login_id']}'>{$row2['staff_details_first_name']} {$row2['staff_details_last_name']}</option>";
            }
        }

        $output .= "
         
        </select>
    </div>
    <div class='col-md-6'>
        <select class='form-select' name='task_status_id_update' data-mdb-autocomplete='true'>
            <option value='' disabled selected>Task Status </option>
            ";

        $sql3 = 'SELECT task_status_data_id,task_status FROM task_status_data';
        $result3 = mysqli_query($conn, $sql3) or die('query not run');
        if (mysqli_num_rows($result3) > 0) {
            while ($row3 = mysqli_fetch_array($result3)) {
                $select = ($row3['task_status_data_id'] == $row['task_status_id']) ? 'selected' : '';
                $output .= "<option {$select} value='{$row3['task_status_data_id']}'>{$row3['task_status']}</option>";
            }
        }

        $output .= "
        </select>
    </div>
    <div class='col-md-6'>
        <select class='form-select' name='task_priority_id_update' data-mdb-autocomplete='true'>
            <option value='' disabled selected>Priority</option>
            ";

        $sql4 = 'SELECT task_priority_data_id,task_priority_name FROM task_priority_data';
        $result4 = mysqli_query($conn, $sql4) or die('query not run');
        if (mysqli_num_rows($result4) > 0) {
            while ($row4 = mysqli_fetch_array($result4)) {
                $select = ($row4['task_priority_data_id'] == $row['task_priority_id']) ? 'selected' : '';
                $output .= "<option {$select} value='{$row4['task_priority_data_id']}'>{$row4['task_priority_name']}</option>";
            }
        }

        $output .= "
        </select>
    </div>

    <div class='col-md-12'>
        <div class='form-outline'>
        <label for='' class='form-label'>Description</label>
            <textarea class='form-control' name='task_description_update' id='' placeholder='Description' rows='3' required>{$row['task_description']}</textarea>
            
            <div class='invalid-feedback'>Please enter a note in the textarea.</div>
        </div>
    </div>

    <div class='col-12'>
        <button class='btn btn-primary w-100' name='' id='task_assignee_update_btn' type='submit'>Update</button>
    </div>



        ";


        echo $output;
    }
}


//  ------------------------------- task table view ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'task_list_table') {

    $task_assignee_project_id = $_POST['task_assignee_project_id'];

    $sql = "SELECT task_name,task_assignee_table_id,task_assignee_status FROM task_assignee_data WHERE task_assignee_project_id = '$task_assignee_project_id'";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Check if task_assignee_table_id is 1
            $checked = ($row['task_assignee_status'] == 1) ? 'checked' : '';

            $output .= "
<div class='task-area-box'>
    <div class='to-do-list'>
        <div class='form-check'>

            <input class='form-check-input' id='task_assignee_status_id' type='checkbox' value='{$row['task_assignee_table_id']}' {$checked}>

            <label class='form-check-label'>
            <a class='task_assignee_table_id dropdown-item' data-task_assignee_table_id='{$row['task_assignee_table_id']}' data-bs-toggle='modal' data-bs-target='#exampleModal1'>
            {$row['task_name']}
            </a>
            </label>

        </div>
    </div>
    <div class='dropdown'>
        <button class='profile-edit-btn' id='dropdownMenuButton' data-mdb-dropdown-init='' data-mdb-ripple-init='' aria-expanded='false' data-mdb-dropdown-initialized='true'>
            <i class='uil uil-ellipsis-v'></i>
        </button>
        <ul class='dropdown-menu' aria-labelledby='dropdownMenuButton'>
        <!-- <li>
            <a class='task_assignee_table_id dropdown-item' data-task_assignee_table_id='{$row['task_assignee_table_id']}' data-bs-toggle='modal' data-bs-target='#exampleModal1'>
                View
            </a>
        </li> -->
        <li>
            <a class='task_assignee_table_id_update dropdown-item' data-task_assignee_table_id_update='{$row['task_assignee_table_id']}' data-bs-toggle='modal' data-bs-target='#exampleModal2'>
                Edit
            </a>
        </li>
        <li>
            <a class='task_assignee_table_id_comment dropdown-item' data-task_assignee_table_id_comment='{$row['task_assignee_table_id']}' data-bs-toggle='modal' data-bs-target='#exampleModal3'>
                Comment
            </a>
        </li>
    </ul>
    
    </div>
</div>


            ";
        }
    }

    echo $output;
}


// -------------------------- task mark done/undone update -------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'task_assignee_status_update' && isset($_POST['task_assignee_table_id'])) {

    $task_assignee_table_id = $_POST['task_assignee_table_id'];

    $sql = "SELECT task_assignee_status,task_assignee_project_id FROM task_assignee_data WHERE task_assignee_table_id = '$task_assignee_table_id'";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $row = mysqli_fetch_assoc($result);
    if ($row['task_assignee_status'] == 0) {
        $sql1 = "UPDATE task_assignee_data SET task_assignee_status = 1 WHERE task_assignee_table_id = '$task_assignee_table_id'";
        if (mysqli_query($conn, $sql1)) {

            // ---------------------------------- adding project task done/undone activity log start -------------------------------------
            $project_activity_log_date = date("Y-m-d");
            $project_activity_log_time = date("h:i a");

            $sql3 = "INSERT INTO project_activity_log_data (project_activity_project_id,project_activity_staff_login_id,add_new_task_table_id,task_mark_complete_yn,project_activity_log_date,project_activity_log_time) VALUES ('$row[task_assignee_project_id]','$_SESSION[staff_login_id]','$task_assignee_table_id','1','$project_activity_log_date','$project_activity_log_time')";
            if (mysqli_query($conn, $sql3)) {
                // ---------------------------------- adding project task done/undone activity log end -------------------------------------
                echo 1;
            }
        } else {
            echo 0;
        }
    } else if ($row['task_assignee_status'] == 1) {
        $sql2 = "UPDATE task_assignee_data SET task_assignee_status = 0 WHERE task_assignee_table_id = '$task_assignee_table_id'";
        if (mysqli_query($conn, $sql2)) {

            // ---------------------------------- adding project task done/undone activity log start -------------------------------------
            $project_activity_log_date = date("Y-m-d");
            $project_activity_log_time = date("h:i a");

            $sql4 = "INSERT INTO project_activity_log_data (project_activity_project_id,project_activity_staff_login_id,add_new_task_table_id,task_mark_uncomplete_yn,project_activity_log_date,project_activity_log_time) VALUES ('$row[task_assignee_project_id]','$_SESSION[staff_login_id]','$task_assignee_table_id','1','$project_activity_log_date','$project_activity_log_time')";
            if (mysqli_query($conn, $sql4)) {
                // ---------------------------------- adding project task done/undone activity log end -------------------------------------
                echo 1;
            }
        } else {
            echo 0;
        }
    } else {
        echo 0;
    }
}


// ------------------------------- Update task assignee -----------------------------------------
else if (isset($_POST['task_assignee_table_id_update']) && isset($_POST['task_name_update']) && isset($_POST['task_due_date_update']) && isset($_POST['tesk_due_time_update']) && isset($_POST['task_assignee_id_update']) && isset($_POST['task_status_id_update']) && isset($_POST['task_priority_id_update']) && isset($_POST['task_description_update']) && isset($_POST['task_collaborator_id_update']) && isset($_FILES['task_attachments_update'])) {

    $task_assignee_table_id = $_POST['task_assignee_table_id_update'];
    $task_name = $_POST['task_name_update'];
    $task_due_date = $_POST['task_due_date_update'];
    $tesk_due_time = $_POST['tesk_due_time_update'];
    $task_assignee_id = $_POST['task_assignee_id_update'];
    $task_status_id = $_POST['task_status_id_update'];
    $task_priority_id = $_POST['task_priority_id_update'];
    $task_description = $_POST['task_description_update'];

    // ---------------------------------- adding project task update assignee activity log start -------------------------------------
    $sql4 = "SELECT task_assignee_project_id,task_assignee_id FROM task_assignee_data WHERE task_assignee_table_id = '$task_assignee_table_id'";
    $result4 = mysqli_query($conn, $sql4);
    $row4 = mysqli_fetch_assoc($result4);
    if ($row4['task_assignee_id'] != $task_assignee_id) {

        $project_activity_log_date = date("Y-m-d");
        $project_activity_log_time = date("h:i a");

        $sql5 = "INSERT INTO project_activity_log_data (project_activity_project_id,project_activity_staff_login_id,add_new_task_table_id,task_assignee_update_yn,project_activity_log_date,project_activity_log_time) VALUES ('$row4[task_assignee_project_id]','$_SESSION[staff_login_id]','$task_assignee_table_id','1','$project_activity_log_date','$project_activity_log_time') ";
        mysqli_query($conn, $sql5);
    }
    // ---------------------------------- adding project task update assignee activity log end -------------------------------------

    $sql = "UPDATE task_assignee_data SET task_name='$task_name', task_due_date='$task_due_date', tesk_due_time='$tesk_due_time', task_assignee_id='$task_assignee_id', task_status_id='$task_status_id', task_priority_id='$task_priority_id', task_description='$task_description' WHERE task_assignee_table_id ='$task_assignee_table_id' ";
    if (mysqli_query($conn, $sql)) {

        $sql1 = "DELETE FROM task_assignee_collaborator_data WHERE collaborator_task_assignee_table_id = '$task_assignee_table_id'";
        if (mysqli_query($conn, $sql1)) {
            $task_collaborator_ids = $_POST['task_collaborator_id_update'];
            foreach ($task_collaborator_ids as $task_collaborator_id) {
                $sql2 = "INSERT INTO task_assignee_collaborator_data (collaborator_task_assignee_table_id,task_collaborator_id) VALUES ('$task_assignee_table_id','$task_collaborator_id')";
                if (mysqli_query($conn, $sql2)) {
                }
            }

            $file_names = $_FILES['task_attachments_update']['name'];
            $file_tmp_names = $_FILES['task_attachments_update']['tmp_name'];

            for ($i = 0; $i < count($file_names); $i++) {
                $file_name = $file_names[$i];
                $file_tmp_name = $file_tmp_names[$i];

                $folder = "files/task_assignee_attachments/" . $task_assignee_table_id . "/";
                if (!file_exists($folder)) {
                    $folder_make = "files/task_assignee_attachments/" . $task_assignee_table_id;
                    mkdir($folder_make);
                }

                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                $new_file_name = rand() . "." . $extension;
                $path = $folder . $new_file_name;

                $sql3 = "INSERT INTO task_attachments_data (attachments_task_assignee_table_id, task_attachments) VALUES ('$task_assignee_table_id', '$path')";
                if (mysqli_query($conn, $sql3)) {
                    move_uploaded_file($file_tmp_name, $path);
                }
            }

            echo 1;
        }
    } else {
        echo 0;
    }
}


// ------------------------------ adding project Collaborator ------------------------------------
else if (isset($_POST['project_collaborator_lp_table_id']) && isset($_POST['project_collaborator_login_id'])) {

    $project_collaborator_lp_table_id = $_POST['project_collaborator_lp_table_id'];
    $project_collaborator_login_id = $_POST['project_collaborator_login_id'];

    $sql1 = "SELECT * FROM project_collaborator_data WHERE project_collaborator_lp_table_id = '$project_collaborator_lp_table_id' AND project_collaborator_login_id = '$project_collaborator_login_id'";
    $result1 = mysqli_query($conn, $sql1);
    if (mysqli_fetch_assoc($result1) > 0) {
        echo 2;
    } else {
        $sql = "INSERT INTO project_collaborator_data (project_collaborator_lp_table_id,project_collaborator_login_id) VALUES ('$project_collaborator_lp_table_id','$project_collaborator_login_id')";
        if (mysqli_query($conn, $sql)) {
            echo 1;
        } else {
            echo 0;
        }
    }
}


//  ------------------------------- collaborators table view ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'collaborators_table') {
    $project_collaborator_lp_table_id = $_POST['project_id'];

    $sql = "SELECT project_collaborator_table_id,staff_details_first_name,staff_details_last_name FROM project_collaborator_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = project_collaborator_data.project_collaborator_login_id WHERE project_collaborator_lp_table_id = '$project_collaborator_lp_table_id'";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $output .= "
          <tr>
            <td>
              <div class='d-flex align-items-center'>
                <div class='ms-3'>
                  <p class='fw-bold mb-1'>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</p>
                </div>
              </div>
            </td>
          
            <td>
              <div class='dropdown'>
                <button class='remove_collaborator_btn_class profile-edit-btn' id='remove_collaborator_btn_class' data-remove_collaborator_btn_id='{$row['project_collaborator_table_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                <i class='uil uil-user-times'></i>
                </button>
              </div>
            </td>
          </tr>
        ";
        }
    } else {
        $output .= "<tr><td colspan='2'>No collaborators found</td></tr>";
    }

    echo $output;
}


//   ------------------------------ remove collabolator -----------------------------------------------------
else if (isset($_POST['remove_collaborator_btn_id'])) {
    $project_collaborator_table_id = $_POST['remove_collaborator_btn_id'];

    $sql = "DELETE FROM project_collaborator_data WHERE project_collaborator_table_id = '$project_collaborator_table_id' ";
    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
}



// ------------------------------- adding Project Attachments  -----------------------------------------
else if (isset($_POST['project_attachments_lead_project_table_id']) && isset($_FILES['project_attachments_path'])) {

    $project_attachments_lead_project_table_id = $_POST['project_attachments_lead_project_table_id'];
    $file_names = $_FILES['project_attachments_path']['name'];
    $file_tmp_names = $_FILES['project_attachments_path']['tmp_name'];

    for ($i = 0; $i < count($file_names); $i++) {
        $file_name = $file_names[$i];
        $file_tmp_name = $file_tmp_names[$i];

        $folder = "files/project/" . $project_attachments_lead_project_table_id . "/";
        if (!file_exists($folder)) {
            $folder_make = "files/project/" . $project_attachments_lead_project_table_id;
            mkdir($folder_make);
        }

        $extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_file_name = $file_name . rand() . "." . $extension;
        $path = $folder . $new_file_name;

        $sql1 = "INSERT INTO project_attachments_data (project_attachments_lead_project_table_id,project_attachments_path) VALUES ('$project_attachments_lead_project_table_id', '$path')";
        if (mysqli_query($conn, $sql1)) {
            move_uploaded_file($file_tmp_name, $path);

            // ---------------------------------- adding project Attachments activity log start -------------------------------------
            $project_activity_log_date = date("Y-m-d");
            $project_activity_log_time = date("h:i a");
            $sql2 = "INSERT INTO project_activity_log_data (project_activity_project_id,project_activity_staff_login_id,add_project_attachments_yn,project_activity_log_date,project_activity_log_time) VALUES ('$project_attachments_lead_project_table_id','$_SESSION[staff_login_id]','1','$project_activity_log_date','$project_activity_log_time')";
            mysqli_query($conn, $sql2);
            // ---------------------------------- adding project Attachments activity log end -------------------------------------

        }
    }


    echo 1;
}


//  ------------------------------- Project Attachments table view ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_project_attachments_table') {

    $project_attachments_lead_project_table_id = $_POST['project_attachments_lead_project_table_id'];

    $sql = "SELECT project_attachments_path FROM project_attachments_data WHERE project_attachments_lead_project_table_id = '$project_attachments_lead_project_table_id' ORDER BY project_attachments_table_id DESC";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Get the filename from the path
            $filename = basename($row['project_attachments_path']);
            // Split the filename by dot (.)
            $filenameParts = explode('.', $filename);
            // Get the part before the first dot
            $filenameWithoutExtension = $filenameParts[0];
            $output .= "
<div class='attachment-box'>
    <div class='attachment-content'>
        <div class='icon'>
            <i class='uil uil-file-upload-alt'></i>
        </div>
        <div class='attachment-title'>
            <h3>$filenameWithoutExtension</h3>
            
        </div>
    </div>
    <div class='attachment-download'>
    <a href='{$row['project_attachments_path']}' download><i class='uil uil-import'></i></a>
        
    </div>
</div>";
        }
    } else {
        $output .= "No Attachments found";
    }

    echo $output;
}


//  ------------------------------- Project Team Members table view ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_project_team_staff_table') {

    $task_assignee_project_id = $_POST['team_member_project_id'];

    $sql = "SELECT staff_details_first_name,staff_details_last_name,task_name FROM task_assignee_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_assignee_data.task_assignee_id WHERE task_assignee_project_id = '$task_assignee_project_id' GROUP BY task_assignee_data.task_assignee_id";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $output .= "
            <div class='team-box mb-3'>
            <div class='team-img'>
                <img src='images/react.png' alt=''>
                <div class='team-box-content'>
                    <h4>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</h4>
                </div>
            </div>
        
            <!-- <div class='team-request'>
                <span class='team-badge'>{$row['task_name']}</span>
            </div> -->
        </div>
        ";
        }
    } else {
        $output .= "No Team Members found";
    }

    echo $output;
}


// -------------------------------- disable/Active project -------------------------------------------------------
else if (isset($_POST['project_disable_table_id'])) {

    $lead_project_table_id = $_POST['project_disable_table_id'];

    $sql = "SELECT lead_project_status FROM lead_project_data_table WHERE lead_project_table_id = '$lead_project_table_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    $lead_project_status = $row['lead_project_status'];
    if ($lead_project_status == 1) {

        $sql1 = "UPDATE lead_project_data_table SET lead_project_status = 0 WHERE lead_project_table_id = '$lead_project_table_id'";
        if (mysqli_query($conn, $sql1)) {
            echo 1;
        } else {
            echo 0;
        }
    }
    if ($lead_project_status == 0) {
        $sql1 = "UPDATE lead_project_data_table SET lead_project_status = 1 WHERE lead_project_table_id = '$lead_project_table_id'";
        if (mysqli_query($conn, $sql1)) {
            echo 1;
        } else {
            echo 0;
        }
    }
}


//  ------------------------------- View staff details Update modal ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'staff_details_data_table_id_update') {

    $staff_details_login_id = $_POST['staff_details_data_table_id_update'];

    $sql = "SELECT staff_details_first_name,staff_details_last_name,staff_details_phone_no,staff_details_dob,staff_details_gender,staff_details_address,staff_login_email,staff_details_country,staff_details_state FROM staff_details_data_table JOIN staff_login_data_table ON staff_login_data_table.staff_login_id = staff_details_data_table.staff_details_login_id WHERE staff_details_login_id = '$staff_details_login_id' ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "

<div class='col-md-6'>
    <div class='form-outline'>
        <input type='text' name='staff_details_first_name_update' value='{$row['staff_details_first_name']}' class='form-control' required />
        <label class='form-label'>First Name</label>
    </div>
</div>

<div class='col-md-6'>
    <div class='form-outline'>
        <input type='text' name='staff_details_last_name_update' value='{$row['staff_details_last_name']}' class='form-control' required />
        <label class='form-label'>Last Name</label>
    </div>
</div>

<div class='col-md-6'>
    <div class='form-outline'>
        <input type='hidden' name='staff_details_login_id_update' value='{$staff_details_login_id}' class='form-control' id='' required />
        <input type='email' name='staff_login_email_update' value='{$row['staff_login_email']}' class='form-control' id='' required />
        <label for='' class='form-label'>Email</label>
    </div>
</div>

<div class='col-md-6'>
    <div class='form-outline'>
        <input type='text' name='staff_login_password_update' class='form-control' id='' required />
        <label for='' class='form-label'>Password</label>
    </div>
</div>

<div class='col-md-6'>
    <div class='form-outline'>
        <input type='text' name='staff_details_phone_no_update' value='{$row['staff_details_phone_no']}' class='form-control' id='' required />
        <label for='' class='form-label'>Phone No*</label>
    </div>
</div>

<div class='col-md-6'>
    <div class='form-outline'>
        <input type='date' name='staff_details_dob_update' value='{$row['staff_details_dob']}' class='form-control' id='' required />
        <label for='' class='form-label'>DOB</label>
    </div>
</div>";

        $output .= "
<div class='col-md-6'>
    <div class='form-outline'>
        <div class='form-check form-check-inline'>
            <input class='form-check-input' type='radio' name='staff_details_gender_update' value='male' id='maleRadio'";
        $output .= ($row['staff_details_gender'] == 'male') ? ' checked' : '';
        $output .= "/>
            <label class='form-check-label' for='maleRadio'>Male</label>
        </div>
        <div class='form-check form-check-inline'>
            <input class='form-check-input' type='radio' name='staff_details_gender_update' value='female' id='femaleRadio'";
        $output .= ($row['staff_details_gender'] == 'female') ? ' checked' : '';
        $output .= "/>
            <label class='form-check-label' for='femaleRadio'>Female</label>
        </div>
    </div>
</div>



<div class='col-md-6'>
    <select class='form-select' id='staff_details_country' name='staff_details_country_update' data-mdb-autocomplete='true'>
        <option value='' disabled selected>Country</option>
        ";
        $sql1 = "SELECT c_id,countryName FROM countries";
        $result1 = mysqli_query($conn, $sql1) or die('query not run');
        if (mysqli_num_rows($result1) > 0) {
            while ($row1 = mysqli_fetch_array($result1)) {

                $select = ($row1['c_id'] == $row['staff_details_country']) ? 'selected' : '';

                $output .= "<option {$select} value='{$row1['c_id']}'>{$row1['countryName']}</option>";
            }
        }

        $output .= "

    </select>
</div>

<div class='col-md-6'>
    <select class='form-select' id='staff_details_state' name='staff_details_state_update' data-mdb-autocomplete='true'>
        <option value='' disabled selected>State</option>
        ";
        $sql2 = "SELECT s_id,s_name FROM countries_state";
        $result2 = mysqli_query($conn, $sql2) or die('query not run');
        if (mysqli_num_rows($result2) > 0) {
            while ($row2 = mysqli_fetch_array($result2)) {

                $select = ($row2['s_id'] == $row['staff_details_state']) ? 'selected' : '';

                $output .= "<option {$select} value='{$row2['s_id']}'>{$row2['s_name']}</option>";
            }
        }

        $output .= "

        </select>
</div>

<div class='col-md-6'>
    <div class='form-outline'>
        <input type='text' name='staff_details_address_update' value='{$row['staff_details_address']}' class='form-control' id='' required />
        <label for='' class='form-label'>Address</label>
    </div>
</div>

<div class='col-12'>
    <button class='btn btn-primary w-100' id='update_staff_btn' type='submit'>Update Member</button>
</div>


        ";
    }
    echo $output;
}


// --------------------------  update staff details -------------------------------------
else if (isset($_POST['staff_details_first_name_update']) && isset($_POST['staff_details_last_name_update']) && isset($_POST['staff_details_login_id_update']) && isset($_POST['staff_login_email_update']) && isset($_POST['staff_login_password_update']) && isset($_POST['staff_details_phone_no_update']) && isset($_POST['staff_details_dob_update']) && isset($_POST['staff_details_country_update']) && isset($_POST['staff_details_state_update']) && isset($_POST['staff_details_address_update']) && isset($_POST['staff_details_gender_update'])) {

    $staff_details_first_name = $_POST['staff_details_first_name_update'];
    $staff_details_last_name = $_POST['staff_details_last_name_update'];
    $staff_details_phone_no = $_POST['staff_details_phone_no_update'];
    $staff_details_dob = $_POST['staff_details_dob_update'];
    $staff_details_country = $_POST['staff_details_country_update'];
    $staff_details_state = $_POST['staff_details_state_update'];
    $staff_details_address = $_POST['staff_details_address_update'];
    $staff_details_gender = $_POST['staff_details_gender_update'];
    $staff_login_email = $_POST['staff_login_email_update'];
    $staff_login_password = $_POST['staff_login_password_update'];
    $staff_details_login_id = $_POST['staff_details_login_id_update'];

    $sql2 = "SELECT staff_login_id FROM staff_login_data_table WHERE staff_login_id = '$staff_details_login_id' AND staff_login_email = '$staff_login_email'";
    $result2 = mysqli_query($conn, $sql2);
    if (mysqli_num_rows($result2) > 0) {

        $sql = "UPDATE staff_details_data_table SET staff_details_first_name = '$staff_details_first_name', staff_details_last_name='$staff_details_last_name', staff_details_phone_no='$staff_details_phone_no', staff_details_dob='$staff_details_dob', staff_details_country = '$staff_details_country', staff_details_state = '$staff_details_state', staff_details_address = '$staff_details_address', staff_details_gender= '$staff_details_gender' WHERE staff_details_login_id = '$staff_details_login_id'";
        if (mysqli_query($conn, $sql)) {
            if ($staff_login_password != "") {

                $staff_login_password = password_hash($_POST['staff_login_password_update'], PASSWORD_BCRYPT);
                $sql1 = "UPDATE staff_login_data_table SET staff_login_password = '$staff_login_password' WHERE staff_login_id ='$staff_details_login_id'";
                mysqli_query($conn, $sql1);
            }
            echo 1;
        } else {
            echo 0;
        }
    } else {

        $sql = "UPDATE staff_details_data_table SET staff_details_first_name = '$staff_details_first_name', staff_details_last_name='$staff_details_last_name', staff_details_phone_no='$staff_details_phone_no', staff_details_dob='$staff_details_dob', staff_details_country = '$staff_details_country', staff_details_state = '$staff_details_state', staff_details_address = '$staff_details_address', staff_details_gender= '$staff_details_gender' WHERE staff_details_login_id = '$staff_details_login_id'";
        if (mysqli_query($conn, $sql)) {
            if ($staff_login_password != "") {

                $staff_login_password = password_hash($_POST['staff_login_password_update'], PASSWORD_BCRYPT);
                $sql1 = "UPDATE staff_login_data_table SET staff_login_password = '$staff_login_password' WHERE staff_login_id ='$staff_details_login_id'";
                mysqli_query($conn, $sql1);
            }
            $sql3 = "UPDATE staff_login_data_table SET staff_login_email = '$staff_login_email' WHERE staff_login_id = '$staff_details_login_id'";
            if (mysqli_query($conn, $sql3)) {
                echo 1;
            } else {
                echo 0;
            }
        } else {
            echo 0;
        }
    }
}


// ----------------------------- enable and disable staff -------------------------------
else if (isset($_POST['staff_details_data_table_id_disable'])) {
    $staff_details_login_id = $_POST['staff_details_data_table_id_disable'];

    $sql1 = "SELECT staff_details_status FROM staff_details_data_table WHERE staff_details_login_id = '$staff_details_login_id'";
    $result1 = mysqli_query($conn, $sql1);
    if (mysqli_num_rows($result1) > 0) {
        $row1 = mysqli_fetch_assoc($result1);
        if ($row1['staff_details_status'] == 1) {
            $sql = "UPDATE staff_details_data_table SET staff_details_status = 0 WHERE staff_details_login_id = '$staff_details_login_id'";
            if (mysqli_query($conn, $sql)) {
                echo 1;
            } else {
                echo 0;
            }
        }
        if ($row1['staff_details_status'] == 0) {
            $sql = "UPDATE staff_details_data_table SET staff_details_status = 1 WHERE staff_details_login_id = '$staff_details_login_id'";
            if (mysqli_query($conn, $sql)) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }
}


// --------------------------------- load project total task --------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_project_total_task') {

    $task_assignee_project_id = $_POST['project_id_total_task'];

    $sql = "SELECT COUNT(task_assignee_project_id) AS project_total_task FROM task_assignee_data WHERE task_assignee_project_id = '$task_assignee_project_id' ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "{$row['project_total_task']}";
    }
    echo $output;
}


// --------------------------------- load project completed total task --------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_project_total_completed_task') {

    $task_assignee_project_id = $_POST['project_id_total_completed_task'];

    $sql = "SELECT COUNT(task_assignee_project_id) AS project_total_completed_task FROM task_assignee_data WHERE task_assignee_project_id = '$task_assignee_project_id' AND task_assignee_status = 1";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $output .= "{$row['project_total_completed_task']}";
    }
    echo $output;
}


// --------------------------------- load project Progress Bar And Percentage --------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_project_progress_percentage_bar') {

    $task_assignee_project_id = $_POST['project_id_progress_percentage_bar'];

    $sql = "SELECT COUNT(task_assignee_project_id) AS project_total_completed_task FROM task_assignee_data WHERE task_assignee_project_id = '$task_assignee_project_id' AND task_assignee_status = 1";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $row = mysqli_fetch_assoc($result);

    $project_total_completed_task = $row['project_total_completed_task'];

    $sql1 = "SELECT COUNT(task_assignee_project_id) AS project_total_task FROM task_assignee_data WHERE task_assignee_project_id = '$task_assignee_project_id' ";
    $result1 = mysqli_query($conn, $sql1) or die(mysqli_error($conn));
    $row1 = mysqli_fetch_assoc($result1);

    $project_total_task = $row1['project_total_task'];

    $panding_task = $project_total_task - $project_total_completed_task;

    if ($project_total_task > 0) {
        $percentage = ($project_total_completed_task / $project_total_task) * 100;
    } else {
        $percentage = 0;
    }



    $output = "";

    $output .= "
    <input type='hidden' id='project_total_completed_task_id' name='project_total_completed_task' value='$project_total_completed_task' >
    <input type='hidden' id='panding_task_id' name='panding_task' value='$panding_task' >
    
<div class='progress-bar-header'>
    <span>Project Progress:</span>
    <span class='progress-point'>" . number_format($percentage, 2) . "%</span>
</div>

<div class='progress' role='progressbar' aria-label='Basic example' aria-valuenow='38' aria-valuemin='0' aria-valuemax='100'>
    <div class='progress-bar' style='width: " . $percentage . "%'></div>
</div>
    ";

    echo $output;
}


// ------------------------------------ for Edit(add) Staff To Team  -----------------------------------------------
else if (isset($_POST['update_team_staff_member_login_id']) && isset($_POST['staff_type_id_secure_decode']) && isset($_POST['branch_id_secure_decode'])) {

    $team_staff_member_login_id = $_POST['update_team_staff_member_login_id'];
    $team_staff_type_id = $_POST['staff_type_id_secure_decode'];
    $team_staff_branch_id = $_POST['branch_id_secure_decode'];

    $sql1 = "SELECT team_staff_member_login_id,team_staff_branch_id,team_staff_type_id FROM team_data_table WHERE team_staff_member_login_id= '$team_staff_member_login_id' AND team_staff_branch_id = '$team_staff_branch_id' AND team_staff_type_id = '$team_staff_type_id'";
    $result1 = mysqli_query($conn, $sql1);
    if (mysqli_num_rows($result1) > 0) {
        echo 2;
    } else {
        $sql = "INSERT INTO team_data_table (team_staff_member_login_id,team_staff_branch_id,team_staff_type_id) VALUES ('$team_staff_member_login_id','$team_staff_branch_id','$team_staff_type_id')";
        if (mysqli_query($conn, $sql)) {
            echo 1;
        } else {
            echo 0;
        }
    }

    mysqli_close($conn);
}


//  ------------------------------- load Team Members table List ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_team_member_table') {

    $team_staff_branch_id = $_POST['team_staff_branch_id'];
    $team_staff_type_id = $_POST['team_staff_type_id'];

    $sql = "SELECT team_data_table_id,staff_details_first_name,staff_details_last_name FROM staff_details_data_table JOIN team_data_table ON team_data_table.team_staff_member_login_id = staff_details_data_table.staff_details_login_id WHERE team_staff_branch_id = '$team_staff_branch_id' AND team_staff_type_id = '$team_staff_type_id' ";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $output .= "
    <tr>
        <td>
            <div class='d-flex align-items-center'>
                <div class='ms-3'>
                    <p class='fw-bold mb-1'>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</p>
                </div>
            </div>
        </td>

        <td>
            <div class='dropdown'>
                <button class='team_data_table_delete_id profile-edit-btn' id='' data-team_data_table_delete_id='{$row['team_data_table_id']}' data-mdb-dropdown-init data-mdb-ripple-init aria-expanded='false'>
                    <i class='uil uil-user-times'></i>
                </button>
            </div>
        </td>
    </tr>
        ";
        }
    } else {
        $output .= "
    <tr>
        <td colspan='2'>No Member found</td>
    </tr>
    ";
    }

    echo $output;
}


// ----------------------------- Delete Team Member -------------------------------
else if (isset($_POST['delete_team_data_table_id'])) {
    $team_data_table_id = $_POST['delete_team_data_table_id'];

    $sql1 = "DELETE FROM team_data_table WHERE team_data_table_id = '$team_data_table_id '";
    if (mysqli_query($conn, $sql1)) {
        echo 1;
    } else {
        echo 0;
    }
}


// ------------------------------ add project comment --------------------------------------
else if (isset($_POST['project_comment']) && isset($_POST['project_comment_lp_table_id']) && isset($_FILES['project_comment_attachments'])) {

    $project_comment_lp_table_id = $_POST['project_comment_lp_table_id'];
    $project_comment_staff_login_id = $_SESSION['staff_login_id'];

    // --------------- secure comments start --------------------------------
    $project_comment = $_POST['project_comment'];
    $project_comment = convert_uuencode($project_comment);
    $project_comment = mysqli_real_escape_string($conn, $project_comment);
    // ---------------- secure comments end ---------------------------------

    date_default_timezone_set("Asia/Kolkata");
    $project_comment_date = date("Y-m-d");
    $project_comment_time = date("h:i a");

    $sql = "INSERT INTO project_comment_data (project_comment_lp_table_id,project_comment_staff_login_id,project_comment,project_comment_date,project_comment_time) VALUES ('$project_comment_lp_table_id','$project_comment_staff_login_id','$project_comment','$project_comment_date','$project_comment_time')";

    if (mysqli_query($conn, $sql)) {

        if (!empty($_FILES['project_comment_attachments']['name'][0])) { // Check if any files are uploaded



            $sql1 = "SELECT project_comment_table_id FROM project_comment_data ORDER BY project_comment_table_id DESC LIMIT 1";
            $result1 = mysqli_query($conn, $sql1);
            $row1 = mysqli_fetch_assoc($result1);

            $project_comment_table_id_last_inserted = $row1['project_comment_table_id'];

            // -------------------------------- project comment file(attachments) handel ------------------------------------------------- 

            $file_names = $_FILES['project_comment_attachments']['name'];
            $file_tmp_names = $_FILES['project_comment_attachments']['tmp_name'];

            for ($i = 0; $i < count($file_names); $i++) {
                $file_name = $file_names[$i];
                $file_tmp_name = $file_tmp_names[$i];

                $folder = "files/project_comment_attachments/" . $project_comment_table_id_last_inserted . "/";
                if (!file_exists($folder)) {
                    $folder_make = "files/project_comment_attachments/" . $project_comment_table_id_last_inserted;
                    mkdir($folder_make);
                }

                $extension = pathinfo($file_name, PATHINFO_EXTENSION);

                $file_name_without_extension = pathinfo($file_name, PATHINFO_FILENAME);
                $new_file_name = $file_name_without_extension . '.' . rand() . "." . $extension;

                $path = $folder . $new_file_name;

                $sql2 = "INSERT INTO project_comment_attachments_data (attachments_project_comment_table_id, project_comment_attachments) VALUES ('$project_comment_table_id_last_inserted', '$path')";
                if (mysqli_query($conn, $sql2)) {
                    move_uploaded_file($file_tmp_name, $path);
                }
            }
        }
        echo 1;
    } else {
        echo 0;
    }
}


// ------------------------------ add project Main comment Reply --------------------------------------
else if (isset($_POST['project_comment_reply']) && isset($_POST['reply_project_comment_table_id']) && isset($_POST['reply_project_comment_staff_login_id']) && isset($_FILES['project_comment_attachments_reply'])) {

    $reply_project_comment_table_id = $_POST['reply_project_comment_table_id'];
    $reply_project_comment_staff_login_id = $_POST['reply_project_comment_staff_login_id'];
    $project_comment_reply_staff_login_id = $_SESSION['staff_login_id'];

    // --------------- secure comments start --------------------------------
    $project_comment_reply = $_POST['project_comment_reply'];
    $project_comment_reply = convert_uuencode($project_comment_reply);
    $project_comment_reply = mysqli_real_escape_string($conn, $project_comment_reply);
    // ---------------- secure comments end ---------------------------------

    date_default_timezone_set("Asia/Kolkata");
    $project_comment_reply_date = date("Y-m-d");
    $project_comment_reply_time = date("h:i a");

    $sql = "INSERT INTO project_comment_reply_data (reply_project_comment_table_id,reply_project_comment_staff_login_id,project_comment_reply_staff_login_id,project_comment_reply,project_comment_reply_date,project_comment_reply_time) VALUES ('$reply_project_comment_table_id','$reply_project_comment_staff_login_id','$project_comment_reply_staff_login_id','$project_comment_reply','$project_comment_reply_date','$project_comment_reply_time') ";

    if (mysqli_query($conn, $sql)) {

        if (!empty($_FILES['project_comment_attachments_reply']['name'][0])) { // Check if any files are uploaded



            $sql1 = "SELECT project_comment_reply_table_id FROM project_comment_reply_data ORDER BY project_comment_reply_table_id DESC LIMIT 1";
            $result1 = mysqli_query($conn, $sql1);
            $row1 = mysqli_fetch_assoc($result1);

            $project_comment_reply_table_id_last_inserted = $row1['project_comment_reply_table_id'];

            // -------------------------------- project comment file(attachments) handel ------------------------------------------------- 

            $file_names = $_FILES['project_comment_attachments_reply']['name'];
            $file_tmp_names = $_FILES['project_comment_attachments_reply']['tmp_name'];

            for ($i = 0; $i < count($file_names); $i++) {
                $file_name = $file_names[$i];
                $file_tmp_name = $file_tmp_names[$i];

                $folder = "files/project_comment_attachments_reply/" . $project_comment_reply_table_id_last_inserted . "/";
                if (!file_exists($folder)) {
                    $folder_make = "files/project_comment_attachments_reply/" . $project_comment_reply_table_id_last_inserted;
                    mkdir($folder_make);
                }

                $extension = pathinfo($file_name, PATHINFO_EXTENSION);

                $file_name_without_extension = pathinfo($file_name, PATHINFO_FILENAME);
                $new_file_name = $file_name_without_extension . '.' . rand() . "." . $extension;

                $path = $folder . $new_file_name;

                $sql2 = "INSERT INTO project_comment_attachments_reply_data (attachments_project_comment_reply_table_id,project_comment_attachments_reply) VALUES ('$project_comment_reply_table_id_last_inserted', '$path')";
                if (mysqli_query($conn, $sql2)) {
                    move_uploaded_file($file_tmp_name, $path);
                }
            }
        }
        echo 1;
    } else {
        echo 0;
    }
}


//  ------------------------------- load Project Comments ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_project_comment') {

    $project_comment_lp_table_id = $_POST['comment_project_id'];

    $sql = "SELECT project_comment_table_id,project_comment_lp_table_id,project_comment,project_comment_date,project_comment_time,staff_details_first_name,staff_details_last_name,project_comment_staff_login_id FROM project_comment_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = project_comment_data.project_comment_staff_login_id WHERE project_comment_lp_table_id = '$project_comment_lp_table_id'";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $project_comment = convert_uudecode($row['project_comment']);
            $output .= "
            
        <div class='comment-box'>
            <div class='comment-img'>
                <img src='images/profile-img.jpg' alt=''>
            </div>
            <div class='comment-content'>
        
                <div class='comment-title'>
                    <div>
                        <span class='comment-name'>{$row['staff_details_first_name']} {$row['staff_details_last_name']}
                            <span class='comment-date-time '>{$row['project_comment_date']}, {$row['project_comment_time']}</span>
                        </span>
                    </div>
                    <div class='dropdown'>
                        <button class='profile-edit-btn' id='dropdownMenuButton' data-mdb-dropdown-init='' data-mdb-ripple-init='' aria-expanded='false' data-mdb-dropdown-initialized='true'>
                            <i class='uil uil-ellipsis-v'></i>
                        </button>
                        <ul class='dropdown-menu' aria-labelledby='dropdownMenuButton'>
                            <li><a class='dropdown-item' id='project_main_comment_reply_id' data-project_main_comment_reply_to_login_id='{$row['project_comment_staff_login_id']}' data-project_main_comment_reply_to_name='{$row['staff_details_first_name']} {$row['staff_details_last_name']}' data-project_comment_table_id='{$row['project_comment_table_id']}' href='#'><i class='uil uil-corner-up-left-alt'></i>Reply</a></li>
                            <li><a class='delete_project_comment_btn dropdown-item' data-delete_project_comment_table_id ='{$row['project_comment_table_id']}' href='#'><i class='uil uil-trash-alt'></i>Delete</a></li>
                        </ul>
                    </div>
                </div>
        
                <p>
                {$project_comment}
                </p>
        
                <div class='comment-btn-list'>";
            $sql1 = "SELECT project_comment_attachments FROM project_comment_attachments_data WHERE attachments_project_comment_table_id = '$row[project_comment_table_id]'";
            $result1 = mysqli_query($conn, $sql1);
            if (mysqli_num_rows($result1) > 0) {
                while ($row1 = mysqli_fetch_assoc($result1)) {
                    // Get the filename from the path
                    $filename = basename($row1['project_comment_attachments']);
                    // Split the filename by dot (.)
                    $filenameParts = explode('.', $filename);
                    // Get the part before the first dot
                    $filenameWithoutExtension = $filenameParts[0];

                    $output .= "
                    <a href='{$row1['project_comment_attachments']}' download><i class='uil uil-paperclip'></i> {$filenameWithoutExtension}</a>
                    ";
                }
            }

            $output .= "
                </div>
        
            </div>
        
        </div>
        ";

            $sql2 = "SELECT project_comment_reply_table_id,reply_project_comment_staff_login_id,project_comment_reply,project_comment_reply_date,project_comment_reply_time,staff_details_first_name,staff_details_last_name,project_comment_reply_staff_login_id FROM project_comment_reply_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = project_comment_reply_data.project_comment_reply_staff_login_id WHERE reply_project_comment_table_id = '$row[project_comment_table_id]'";

            $result2 = mysqli_query($conn, $sql2) or die("query not run");

            if (mysqli_num_rows($result2) > 0) {
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    $project_comment_reply = convert_uudecode($row2['project_comment_reply']);

                    $output .= "
    <div class='comment-box second-chat reply'>
    <div class='comment-img'>
        <img src='images/profile-img.jpg' alt=''>
    </div>
    <div class='comment-content'>
        <div class='comment-title'>
            <div>
                <span class='comment-name'>{$row2['staff_details_first_name']} {$row2['staff_details_last_name']}
                    <span class='comment-date-time '>{$row2['project_comment_reply_date']}, {$row2['project_comment_reply_time']}</span>
                </span>
            </div>
            <div class='dropdown'>
                <button class='profile-edit-btn' id='dropdownMenuButton' data-mdb-dropdown-init='' data-mdb-ripple-init='' aria-expanded='false' data-mdb-dropdown-initialized='true'>
                    <i class='uil uil-ellipsis-v'></i>
                </button>
                <ul class='dropdown-menu' aria-labelledby='dropdownMenuButton'>
                <li><a class='dropdown-item' id='project_comment_reply_to_reply_id' data-project_comment_reply_to_reply_name='{$row2['staff_details_first_name']} {$row2['staff_details_last_name']}' data-reply_project_comment_table_id='{$row['project_comment_table_id']}' data-project_comment_reply_staff_login_id='{$row2['project_comment_reply_staff_login_id']}' href='#'><i class='uil uil-corner-up-left-alt'></i>Reply</a></li>
                <li><a class='delete_project_comment_reply_btn dropdown-item' data-delete_project_comment_reply_table_id='{$row2['project_comment_reply_table_id']}' href='#'><i class='uil uil-trash-alt'></i>Delete</a></li>
                </ul>
            </div>
        </div>
        ";
                    $sql3 = "SELECT staff_details_first_name,staff_details_last_name FROM staff_details_data_table WHERE staff_details_login_id = '$row2[reply_project_comment_staff_login_id]'";
                    $result3 = mysqli_query($conn, $sql3);
                    $row3 = mysqli_fetch_assoc($result3);
                    $output .= "
        <p><b>@{$row3['staff_details_first_name']} {$row3['staff_details_last_name']}</b></p>
        ";

                    $output .= "
        <p>{$project_comment_reply}</p>

        <div class='comment-btn-list'>
        ";

                    $sql4 = "SELECT project_comment_attachments_reply FROM project_comment_attachments_reply_data WHERE attachments_project_comment_reply_table_id = '$row2[project_comment_reply_table_id]'";
                    $result4 = mysqli_query($conn, $sql4);
                    if (mysqli_num_rows($result4) > 0) {
                        while ($row4 = mysqli_fetch_assoc($result4)) {
                            // Get the filename from the path
                            $filename = basename($row4['project_comment_attachments_reply']);
                            // Split the filename by dot (.)
                            $filenameParts = explode('.', $filename);
                            // Get the part before the first dot
                            $filenameWithoutExtension = $filenameParts[0];

                            $output .= "
                <a href='{$row4['project_comment_attachments_reply']}' download><i class='uil uil-paperclip'></i> {$filenameWithoutExtension}</a>
                ";
                        }
                    }

                    $output .= "
            </div>

    </div>
    </div>
        ";
                }
            }
        }
    } else {
        $output .= "
    <tr>
        <td colspan='2'>No Comment found</td>
    </tr>
    ";
    }

    echo $output;
}


// -------------------------------- Delete project comment ---------------------------------------------------
else if (isset($_POST['delete_project_comment_table_id'])) {
    $project_comment_table_id = $_POST['delete_project_comment_table_id'];

    $sql = "DELETE FROM project_comment_data WHERE project_comment_table_id = '$project_comment_table_id'";
    if (mysqli_query($conn, $sql)) {

        $sql1 = "SELECT project_comment_attachments_table_id, project_comment_attachments FROM project_comment_attachments_data WHERE attachments_project_comment_table_id = '$project_comment_table_id'";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {
            while ($row1 = mysqli_fetch_assoc($result1)) {
                unlink($row1['project_comment_attachments']);
                $sql2 = "DELETE FROM project_comment_attachments_data WHERE project_comment_attachments_table_id = '$row1[project_comment_attachments_table_id]'";
                mysqli_query($conn, $sql2);
            }
        }

        $sql3 = "SELECT project_comment_reply_table_id FROM project_comment_reply_data WHERE reply_project_comment_table_id = '$project_comment_table_id'";
        $result3 = mysqli_query($conn, $sql3);
        if (mysqli_num_rows($result3) > 0) {
            while ($row3 = mysqli_fetch_assoc($result3)) {
                // Debugging: Print the ID being used
                error_log("Deleting reply with ID: " . $row3['project_comment_reply_table_id']);

                $sql4 = "DELETE FROM project_comment_reply_data WHERE project_comment_reply_table_id = '$row3[project_comment_reply_table_id]'";
                if (mysqli_query($conn, $sql4)) {
                    $sql5 = "SELECT project_comment_attachments_reply_table_id, project_comment_attachments_reply FROM project_comment_attachments_reply_data WHERE attachments_project_comment_reply_table_id = '$row3[project_comment_reply_table_id]'";
                    $result5 = mysqli_query($conn, $sql5);

                    if (mysqli_num_rows($result5) > 0) {
                        while ($row5 = mysqli_fetch_assoc($result5)) {
                            unlink($row5['project_comment_attachments_reply']);
                            $sql6 = "DELETE FROM project_comment_attachments_reply_data WHERE project_comment_attachments_reply_table_id = '$row5[project_comment_attachments_reply_table_id]'";
                            mysqli_query($conn, $sql6);
                        }
                    }
                } else {
                    // Debugging: Log error if $sql4 fails
                    error_log("Failed to execute DELETE query for project_comment_reply_data: " . mysqli_error($conn));
                }
            }
        }

        echo 1;
    } else {
        echo 0;
    }
}


// -------------------------------- Delete project comment Reply ---------------------------------------------------
else if (isset($_POST['delete_project_comment_reply_table_id'])) {
    $project_comment_reply_table_id = $_POST['delete_project_comment_reply_table_id'];

    $sql = "DELETE FROM project_comment_reply_data WHERE project_comment_reply_table_id = '$project_comment_reply_table_id'";
    if (mysqli_query($conn, $sql)) {

        $sql1 = "SELECT project_comment_attachments_reply_table_id,project_comment_attachments_reply FROM project_comment_attachments_reply_data WHERE attachments_project_comment_reply_table_id = '$project_comment_reply_table_id'";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {

            while ($row1 = mysqli_fetch_assoc($result1)) {
                unlink($row1['project_comment_attachments_reply']);
                $sql2 = "DELETE FROM project_comment_attachments_reply_data WHERE project_comment_attachments_reply_table_id = '$row1[project_comment_attachments_reply_table_id]'";
                mysqli_query($conn, $sql2);
            }
        }

        echo 1;
    } else {
        echo 0;
    }
}


//  ------------------------------- load project activity log ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_project_activity_log') {

    $project_activity_project_id = $_POST['project_activity_project_id'];

    $sql = "SELECT project_activity_project_id,project_activity_log_date,project_activity_log_time,add_new_task_table_id,staff_details_first_name,staff_details_last_name,add_new_task_yn,task_mark_complete_yn,task_mark_uncomplete_yn,task_assignee_update_yn,add_project_attachments_yn FROM project_activity_log_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = project_activity_log_data.project_activity_staff_login_id WHERE project_activity_project_id = '$project_activity_project_id' ORDER BY project_activity_log_table_id DESC LIMIT 5";
    $result = mysqli_query($conn, $sql) or die("query not run");
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $project_activity = "";

            if ($row['add_new_task_yn'] == 1) {
                $sql1 = "SELECT task_name FROM task_assignee_data WHERE task_assignee_table_id = '$row[add_new_task_table_id]' LIMIT 1";
                $result1 = mysqli_query($conn, $sql1);
                $row1 = mysqli_fetch_assoc($result1);

                $project_activity = "Added New Task ($row1[task_name])";
            } else if ($row['task_mark_complete_yn'] == 1) {
                $sql1 = "SELECT task_name FROM task_assignee_data WHERE task_assignee_table_id = '$row[add_new_task_table_id]' LIMIT 1";
                $result1 = mysqli_query($conn, $sql1);
                $row1 = mysqli_fetch_assoc($result1);

                $project_activity = "Mark Completed Task ($row1[task_name])";
            } else if ($row['task_mark_uncomplete_yn'] == 1) {
                $sql1 = "SELECT task_name FROM task_assignee_data WHERE task_assignee_table_id = '$row[add_new_task_table_id]' LIMIT 1";
                $result1 = mysqli_query($conn, $sql1);
                $row1 = mysqli_fetch_assoc($result1);

                $project_activity = "Mark Uncompleted Task ($row1[task_name])";
            } else if ($row['task_assignee_update_yn'] == 1) {
                $sql1 = "SELECT task_name,staff_details_first_name,staff_details_last_name FROM task_assignee_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = task_assignee_data.task_assignee_id WHERE task_assignee_table_id = '$row[add_new_task_table_id]' LIMIT 1";
                $result1 = mysqli_query($conn, $sql1);
                $row1 = mysqli_fetch_assoc($result1);

                $project_activity = "Assignee Task ($row1[task_name]) to <b>@$row1[staff_details_first_name] $row1[staff_details_last_name]</b>";
            } else if ($row['add_project_attachments_yn'] == 1) {
                $sql1 = "SELECT project_attachments_path,project_attachments_lead_project_table_id FROM project_attachments_data WHERE project_attachments_lead_project_table_id = '$row[project_activity_project_id]' ORDER BY project_attachments_table_id DESC LIMIT 1";
                $result1 = mysqli_query($conn, $sql1);
                $row1 = mysqli_fetch_assoc($result1);
                // Get the filename from the path
                $filename = basename($row1['project_attachments_path']);
                // Split the filename by dot (.)
                $filenameParts = explode('.', $filename);
                // Get the part before the first dot
                $filenameWithoutExtension = $filenameParts[0];

                $project_activity = "Added a Attachment ($filenameWithoutExtension <a href='{$row1['project_attachments_path']}' download><i class='uil uil-import'></i></a>)";
            }

            $output .= "
        <li>
            <div class='title-area'>
                <p>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</p>
                
            </div>
            <div class='content-area-activity-timeline'>
            <span class='activity-timeline-date-time'>{$row['project_activity_log_date']}, {$row['project_activity_log_time']}</span>
                <p>{$project_activity}</p>
                
            </div>
        </li>
        ";
        }
    } else {
        $output .= "<tr><td colspan='2'>No Activity found</td></tr>";
    }

    echo $output;
}


//  ------------------------------- for view Project Meeting details ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'project_meeting_data_view') {

    $meeting_data_table_id = $_POST['meeting_data_table_id'];

    $sql = "SELECT meeting_title,meeting_date,meeting_time,meeting_description,meeting_url FROM meeting_data_table WHERE meeting_data_table_id = '$meeting_data_table_id' ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "
            <table class='table table-dark table-striped'>
                <tbody>
                    
                    <tr>
                        <td>Meeting Title</td>
                        <td>{$row['meeting_title']}</td>
                    </tr>
                    <tr>
                        <td>Meeting Date</td>
                        <td>{$row['meeting_date']}</td>
                    </tr>

                    <tr>
                        <td>Meeting Time</td>
                        <td>{$row['meeting_time']}</td>
                    </tr>

                    <tr>
                        <td>Meeting Description</td>
                        <td>{$row['meeting_description']}</td>
                    </tr>
                    <tr>
                        <td>Meeting url</td>
                        <td><a class='btn download_btn' href='{$row['meeting_url']}'>Join</a></td>
                    </tr>

                    ";


        $sql1 = "SELECT staff_details_first_name,staff_details_last_name FROM meeting_with_staff_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = meeting_with_staff_data.meeting_with_staff_login_id WHERE meeting_with_staff_meeting_data_table_id = '$meeting_data_table_id'";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {

            $output .= "
            <tr>
            <td>Meeting Collaborator</td>
            <td>
            ";

            while ($row1 = mysqli_fetch_assoc($result1)) {

                $output .= "@{$row1['staff_details_first_name']} {$row1['staff_details_last_name']} ";
            }
        }

        $output .= "</td></tr>";








        $output .= "
                </tbody>
            </table> ";
        echo $output;
    }
}


//  ------------------------------- for Meeting view (from all table view) ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'meeting_data_view' && isset($_POST['meeting_data_view_id'])) {

    $meeting_data_table_id = $_POST['meeting_data_view_id'];

    $sql = "SELECT meeting_title,meeting_date,meeting_time,meeting_description,meeting_url,meeting_type_name FROM meeting_data_table JOIN meeting_type_data_table ON meeting_type_data_table.meeting_type_table_id = meeting_data_table.meeting_type_id WHERE meeting_data_table_id = '$meeting_data_table_id' ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "
            <table class='table table-dark table-striped'>
                <tbody>
                    
                    <tr>
                        <td>Meeting Title</td>
                        <td>{$row['meeting_title']}</td>
                    </tr>
                    <tr>
                        <td>Meeting Type</td>
                        <td>{$row['meeting_type_name']}</td>
                    </tr>
                    <tr>
                        <td>Meeting Date</td>
                        <td>{$row['meeting_date']}</td>
                    </tr>

                    <tr>
                        <td>Meeting Time</td>
                        <td>{$row['meeting_time']}</td>
                    </tr>

                    <tr>
                        <td>Meeting Description</td>
                        <td>{$row['meeting_description']}</td>
                    </tr>
                    <tr>
                        <td>Meeting url</td>
                        <td><a class='btn download_btn' href='{$row['meeting_url']}'>Join</a></td>
                    </tr>

                    ";


        $sql1 = "SELECT staff_details_first_name,staff_details_last_name FROM meeting_with_staff_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = meeting_with_staff_data.meeting_with_staff_login_id WHERE meeting_with_staff_meeting_data_table_id = '$meeting_data_table_id'";
        $result1 = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result1) > 0) {

            $output .= "
                        <tr>
                        <td>Meeting Collaborator</td>
                        <td>
                        ";

            while ($row1 = mysqli_fetch_assoc($result1)) {

                $output .= "@{$row1['staff_details_first_name']} {$row1['staff_details_last_name']} ";
            }
        }

        $output .= "</td></tr>";



        $output .= "
                </tbody>
            </table> ";
        echo $output;
    }
}


// ----------------------------------------- for Meeting Delete --------------------------------------------------
else if (isset($_POST['meeting_data_delete_id'])) {
    $meeting_data_table_id = $_POST['meeting_data_delete_id'];

    $sql = "DELETE FROM `meeting_data_table` WHERE meeting_data_table_id = '$meeting_data_table_id'";
    if (mysqli_query($conn, $sql)) {
        $sql1 = "DELETE FROM `meeting_with_staff_data` WHERE meeting_with_staff_meeting_data_table_id = '$meeting_data_table_id'";
        if (mysqli_query($conn, $sql1)) {
            echo 1;
        } else {
            echo 0;
        }
    } else {
        echo 0;
    }
}


//  ----------------- for Meetings selector data fatch by ajax (view all meeting edit meeting) -----------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'edit_meeting_type_load' && isset($_POST['meeting_type_id']) && isset($_POST['meeting_with_id'])) {

    $meeting_type_id = $_POST['meeting_type_id'];
    $meeting_with_id = $_POST['meeting_with_id'];

    if ($meeting_type_id == 1) {
        $data1 = "<option value='1'>All Admin Members</option>";
        echo $data1;
    }

    if ($meeting_type_id == 2) {
        $sql1 = "SELECT client_id,client_name FROM client_data_table";
        $result1 = mysqli_query($conn, $sql1);
        $data1 = "<option disabled selected>Select Client Name</option>";
        while ($row1 = mysqli_fetch_assoc($result1)) {

            $select = ($row1['client_id'] == $meeting_with_id) ? 'selected' : '';

            $data1 .= "<option $select value= '{$row1['client_id']}'>{$row1['client_name']}</option>";
        }
        echo $data1;
    }

    if ($meeting_type_id == 3) {
        $sql1 = "SELECT lead_project_table_id,lead_project_name FROM lead_project_data_table WHERE lead_project_lead_status_id=3";
        $result1 = mysqli_query($conn, $sql1);
        $data1 = "<option disabled selected>Select Project Name</option>";
        while ($row1 = mysqli_fetch_assoc($result1)) {

            $select = ($row1['lead_project_table_id'] == $meeting_with_id) ? 'selected' : '';
            $data1 .= "<option $select value= '{$row1['lead_project_table_id']}'>{$row1['lead_project_name']}</option>";
        }
        echo $data1;
    }

    if ($meeting_type_id == 4) {
        $sql1 = "SELECT staff_type_id,staff_type_name FROM staff_type_data_table";
        $result1 = mysqli_query($conn, $sql1);
        $data1 = "<option disabled selected>Select Team</option>";
        while ($row1 = mysqli_fetch_assoc($result1)) {

            $select = ($row1['staff_type_id'] == $meeting_with_id) ? 'selected' : '';
            $data1 .= "<option $select value= '{$row1['staff_type_id']}'>{$row1['staff_type_name']}</option>";
        }
        echo $data1;
    }

    if ($meeting_type_id == 5) {
        $data1 = "<option value='0'>All Employees</option>";
        echo $data1;
    }
}

//  ------------------------------- for Meeting Edit(view) ------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'meeting_data_edit_form' && isset($_POST['meeting_data_edit_id'])) {

    $meeting_data_table_id = $_POST['meeting_data_edit_id'];

    $sql = "SELECT meeting_data_table_id,meeting_title,meeting_type_id,meeting_date,meeting_time,meeting_url,meeting_description FROM meeting_data_table WHERE meeting_data_table_id = '$meeting_data_table_id' ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        $output .= "
    <div class='row'>
        <div class='col-md-12'>
            <div class='form-outline' data-mdb-input-init>
                <input type='hidden' name='meeting_data_table_id_update' value='{$meeting_data_table_id}'/>
                <input type='text' name='meeting_title_update' value='{$row['meeting_title']}' class='form-control' required />
                <label class='form-label'>Title</label>
                <div class='valid-feedback'>Looks good!</div>
            </div>
        </div>

        <div class='col-md-12 form-outline'>
            <select class='form-select' name='meeting_type_id_update' id='meeting_type_select_id_update' aria-label='Default select example'>
                <option disabled selected>Select Meeting Type</option>
                ";
        $sql1 = "SELECT meeting_type_table_id,meeting_type_name FROM meeting_type_data_table";
        $result1 = mysqli_query($conn, $sql1) or die('query not run');
        if (mysqli_num_rows($result1) > 0) {
            while ($row1 = mysqli_fetch_array($result1)) {

                $select = ($row1['meeting_type_table_id'] == $row['meeting_type_id']) ? 'selected' : '';

                $output .= "<option {$select} value='{$row1['meeting_type_table_id']}'>{$row1['meeting_type_name']}</option>";
            }
        }

        $output .= "
            </select>
        </div>

        <div class='col-md-12 form-outline'>
            <select class='form-select' name='meeting_with_id_update' id='meeting_type_dependent_select_id_update' aria-label='Default select example'>
                <option disabled selected>First Select Meeting Type</option>
                <!-- using edit_meeting_type_load fun to load data -->
                ";

        $output .= "
            </select>
        </div>

        <div class='col-md-12 form-outline'>
            <select class='form-select' name='meeting_staff_add_id_update[]' id='meeting_staff_add_id' aria-label='Default select example' multiple>
                <option disabled>Select Meeting Staff</option>
                ";
        $sql2 = 'SELECT staff_details_login_id,staff_details_first_name,staff_details_last_name FROM staff_details_data_table';
        $result2 = mysqli_query($conn, $sql2) or die('query not run');
        if (mysqli_num_rows($result2) > 0) {
            $selectedOptions = array(); // Array to hold selected values

            // Fetching selected options from database
            $sql3 = "SELECT meeting_with_staff_login_id FROM meeting_with_staff_data WHERE meeting_with_staff_meeting_data_table_id ='$row[meeting_data_table_id]' ";
            $result3 = mysqli_query($conn, $sql3);
            if (mysqli_num_rows($result3) > 0) {
                while ($row3 = mysqli_fetch_assoc($result3)) {
                    $selectedOptions[] = $row3['meeting_with_staff_login_id'];
                }
            }


            while ($row2 = mysqli_fetch_array($result2)) {
                // Check if current option's value exists in the selectedOptions array
                $select = (in_array($row2['staff_details_login_id'], $selectedOptions)) ? 'selected' : '';

                $output .= "<option {$select} value='{$row2['staff_details_login_id']}'>{$row2['staff_details_first_name']} {$row2['staff_details_last_name']}</option>";
            }
        }


        $output .= "
            </select>
        </div>

        <div class='col-md-6'>
            <div class='form-outline' data-mdb-input-init>
                <input type='date' name='meeting_date_update' value='{$row['meeting_date']}' class='form-control' required />
                <label class='form-label'>Date</label>
                <div class='valid-feedback'>Looks good!</div>
            </div>
        </div>

        <div class='col-md-6'>
            <div class='form-outline' data-mdb-input-init>
                <input type='time' name='meeting_time_update' value='{$row['meeting_time']}' class='form-control' required />
                <label class='form-label'>Time</label>
                <div class='valid-feedback'>Looks good!</div>
            </div>
        </div>

        <div class='col-md-12'>
            <div class='form-outline' data-mdb-input-init>
                <input type='text' name='meeting_url_update' value='{$row['meeting_url']}' class='form-control' required />
                <label class='form-label'>Meeting Url</label>
                <div class='valid-feedback'>Looks good!</div>
            </div>
        </div>

        <div class='col-md-12'>
            <div class='form-outline' data-mdb-input-init>
                <textarea class='form-control' name='meeting_description_update' id='exampleFormControlTextarea1' placeholder='Message' rows='3'>{$row['meeting_description']}</textarea>
                <div class='valid-feedback'>Looks good!</div>
            </div>
        </div>
    </div>

    <!-- Other form fields -->
    <div class='mb-3 d-flex justify-content-sm-between justify-content-start my-4 gap-2'>
        <div class='d-flex'>
            <button type='submit' id='update_meeting_btn' class='btn btn-primary btn-cancel btn-add-event me-sm-2 me-1 waves-effect waves-light'>Update</button>
            <!-- <button type='reset' class='btn btn-outline-secondary btn-cancel me-sm-0 me-1 waves-effect' data-bs-dismiss='offcanvas'>Cancel</button>-->
        </div>
        <button class='btn btn-outline-danger btn-delete-event d-none waves-effect'>Delete</button>
    </div>
        ";




        $output .= "";
    }
    echo $output;
}


// -------------------------------- for meeting data update -----------------------------------------------------
else if (isset($_POST['meeting_data_table_id_update']) && isset($_POST['meeting_title_update']) && isset($_POST['meeting_type_id_update']) && isset($_POST['meeting_with_id_update']) && isset($_POST['meeting_date_update']) && isset($_POST['meeting_time_update']) && isset($_POST['meeting_url_update']) && isset($_POST['meeting_description_update'])) {

    $meeting_data_table_id = $_POST['meeting_data_table_id_update'];
    $meeting_title = $_POST['meeting_title_update'];
    $meeting_type_id = $_POST['meeting_type_id_update'];
    $meeting_with_id = $_POST['meeting_with_id_update'];
    $meeting_date = $_POST['meeting_date_update'];
    $meeting_time = $_POST['meeting_time_update'];
    $meeting_url = $_POST['meeting_url_update'];
    $meeting_description = $_POST['meeting_description_update'];

    $meeting_type_color = "";
    if ($meeting_type_id == 1) {
        $meeting_type_color = "#7FB3D5";
    } else if ($meeting_type_id == 2) {
        $meeting_type_color = "#5CB85C";
    } else if ($meeting_type_id == 3) {
        $meeting_type_color = "#FFA500";
    } else if ($meeting_type_id == 4) {
        $meeting_type_color = "#A74AC7";
    } else if ($meeting_type_id == 5) {
        $meeting_type_color = "#FF6347";
    }

    $sql = "UPDATE meeting_data_table SET meeting_title='$meeting_title', meeting_type_id='$meeting_type_id', meeting_with_id='$meeting_with_id', meeting_date='$meeting_date', meeting_time='$meeting_time', meeting_url='$meeting_url', meeting_description='$meeting_description', meeting_type_color='$meeting_type_color' WHERE meeting_data_table_id = '$meeting_data_table_id'";
    if (mysqli_query($conn, $sql)) {

        if (isset($_POST['meeting_staff_add_id_update'])) {
            $meeting_staff_add_id = $_POST['meeting_staff_add_id_update'];

            $sql3 = "SELECT meeting_with_staff_table_id,meeting_with_staff_login_id FROM meeting_with_staff_data WHERE meeting_with_staff_meeting_data_table_id = '$meeting_data_table_id' ORDER BY meeting_with_staff_table_id DESC ";
            $result3 = mysqli_query($conn, $sql3);
            if (mysqli_num_rows($result3) > 0) {
                while ($row3 = mysqli_fetch_assoc($result3)) {
                    if (!in_array($row3['meeting_with_staff_login_id'], $meeting_staff_add_id)) {

                        $sql4 = "DELETE FROM meeting_with_staff_data WHERE meeting_with_staff_table_id = '$row3[meeting_with_staff_table_id]'";
                        mysqli_query($conn, $sql4);
                    }
                }
            }

            foreach ($meeting_staff_add_id as $meeting_with_staff_login_id) {

                $sql1 = "SELECT meeting_with_staff_table_id FROM meeting_with_staff_data WHERE meeting_with_staff_login_id = '$meeting_with_staff_login_id' AND meeting_with_staff_meeting_data_table_id = '$meeting_data_table_id' ";
                $result1 = mysqli_query($conn, $sql1);
                if (mysqli_num_rows($result1) > 0) {

                    continue;
                } else {
                    $sql2 = "INSERT INTO meeting_with_staff_data (meeting_with_staff_meeting_data_table_id,meeting_with_staff_login_id) VALUES ('$meeting_data_table_id','$meeting_with_staff_login_id')";
                    mysqli_query($conn, $sql2);
                }
            }
        }


        echo 1;
    } else {
        echo 0;
    }
}


// --------------------------------------- announcement add ----------------------------------------------------------
else if (isset($_POST['announcement'])) {

    // --------------- secure announcement start --------------------------------
    $announcement = $_POST['announcement'];
    $announcement = convert_uuencode($announcement);
    $announcement = mysqli_real_escape_string($conn, $announcement);
    // ---------------- secure announcement end ---------------------------------

    $announcement_staff_login_id = $_SESSION["staff_login_id"];
    $announcement_date = date("Y-m-d");
    $announcement_time = date("h:i a");

    $sql = "INSERT INTO announcement_data (announcement,announcement_staff_login_id,announcement_date,announcement_time) VALUES ('$announcement','$announcement_staff_login_id','$announcement_date','$announcement_time')";
    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
}


// --------------------------------------- load all announcement view ----------------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_all_announcement') {

    $sql = "SELECT announcement_date,announcement_time,announcement,staff_details_first_name,staff_details_last_name FROM announcement_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = announcement_data.announcement_staff_login_id ORDER BY announcement_table_id DESC";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

            $announcement = convert_uudecode($row['announcement']);

            $output .= "

            <div class='card mb-4'>
                <div class='card-header'>
                    <h5>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</h5>
                    <small>{$row['announcement_date']} {$row['announcement_time']}</small>
                </div>
            
                <div class='card-body'>
                    <p class='card-text'>
                    {$announcement}
                    </p>
                </div>
            </div>

            ";
        }
    }
    echo $output;
}


// --------------------------------------- load dashboard announcement view ----------------------------------------------------------
else if (!empty($_GET['type']) && $_GET['type'] == 'load_dashboard_announcement') {

    $sql = "SELECT announcement_date,announcement_time,announcement,staff_details_first_name,staff_details_last_name FROM announcement_data JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id = announcement_data.announcement_staff_login_id ORDER BY announcement_table_id DESC LIMIT 3 ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $output = "";

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

            $announcement = convert_uudecode($row['announcement']);

            $output .= "

            <div class='announcement-box mb-4'>
                <div class='card '>
                    <div class='card-header'>
                        <h5>{$row['staff_details_first_name']} {$row['staff_details_last_name']}</h5>
                        <small>{$row['announcement_date']} {$row['announcement_time']}</small>
                    </div>
            
                    <div class='card-body'>
                        <p class='card-text'>
                        {$announcement}
                        </p>
                    </div>
                </div>
            </div>

            ";
        }
    }
    echo $output;
}
