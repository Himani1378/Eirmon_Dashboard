<?php
include('connection.php');

//  ------------------------------- Meeting type code dependency selector ------------------------------------------------


if ($_POST['meeting_type_name'] == '') {
    $sql = "SELECT meeting_type_table_id,meeting_type_name FROM meeting_type_data_table";
    $result = mysqli_query($conn, $sql);
    $data = "";
    while ($row = mysqli_fetch_assoc($result)) {
        $data .= "<option value= '{$row['meeting_type_table_id']}'>{$row['meeting_type_name']}</option>";
    }
    echo $data;
} else if ($_POST['meeting_type_name'] == 'meeting_type_data') {


    if ($_POST['meeting_type_table_id'] == 1) {
        $data1 = "<option value='1'>All Admin Members</option>";
        echo $data1;
    }

    if ($_POST['meeting_type_table_id'] == 2) {
        $sql1 = "SELECT client_id,client_name FROM client_data_table";
        $result1 = mysqli_query($conn, $sql1);
        $data1 = "<option disabled selected>Select Client Name</option>";
        while ($row1 = mysqli_fetch_assoc($result1)) {
            $data1 .= "<option value= '{$row1['client_id']}'>{$row1['client_name']}</option>";
        }
        echo $data1;
    }

    if ($_POST['meeting_type_table_id'] == 3) {
        $sql1 = "SELECT lead_project_table_id,lead_project_name FROM lead_project_data_table WHERE lead_project_lead_status_id=3";
        $result1 = mysqli_query($conn, $sql1);
        $data1 = "<option disabled selected>Select Project Name</option>";
        while ($row1 = mysqli_fetch_assoc($result1)) {
            $data1 .= "<option value= '{$row1['lead_project_table_id']}'>{$row1['lead_project_name']}</option>";
        }
        echo $data1;
    }

    if ($_POST['meeting_type_table_id'] == 4) {
        $sql1 = "SELECT staff_type_id,staff_type_name FROM staff_type_data_table";
        $result1 = mysqli_query($conn, $sql1);
        $data1 = "<option disabled selected>Select Team</option>";
        while ($row1 = mysqli_fetch_assoc($result1)) {
            $data1 .= "<option value= '{$row1['staff_type_id']}'>{$row1['staff_type_name']}</option>";
        }
        echo $data1;
    }

    if ($_POST['meeting_type_table_id'] == 5) {
        $data1 = "<option value='0'>All Employees</option>";
        echo $data1;
    }
}
