<?php
include('connection.php');

//  ------------------------------- Collaborator code dependency selector ------------------------------------------------


if ($_POST['collaborator_type_name'] == '') {
    $sql = "SELECT staff_type_id,staff_type_name FROM staff_type_data_table";
    $result = mysqli_query($conn, $sql);
    $data = "";
    while ($row = mysqli_fetch_assoc($result)) {
        $data .= "<option value= '{$row['staff_type_id']}'>{$row['staff_type_name']}</option>";
    }
    echo $data;
}
if ($_POST['collaborator_type_name'] == 'collaborator_type_name_data' && isset($_POST['collaborator_id'])) {
    $team_staff_type_id = $_POST['collaborator_id'];

    $sql1 = "SELECT team_staff_member_login_id,staff_details_first_name,staff_details_last_name FROM team_data_table JOIN staff_details_data_table ON staff_details_data_table.staff_details_login_id =team_data_table.team_staff_member_login_id WHERE team_staff_type_id ='$team_staff_type_id'";
    $result1 = mysqli_query($conn, $sql1);
    $data1 = "";
    while ($row1 = mysqli_fetch_assoc($result1)) {
        $data1 .= "<option value= '{$row1['team_staff_member_login_id']}'>{$row1['staff_details_first_name']} {$row1['staff_details_last_name']}</option>";
    }
    echo $data1;
}
