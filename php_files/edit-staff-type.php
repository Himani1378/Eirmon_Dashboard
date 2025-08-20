<?php
include("connection.php");

if(isset($_POST['staff_type_id']) && isset($_POST['staff_type_name'])) {
    $staff_type_id = $_POST['staff_type_id'];
    $staff_type_name = $_POST['staff_type_name'];

    $sql = "UPDATE staff_type_data_table SET staff_type_name = '$staff_type_name' WHERE staff_type_id = $staff_type_id";
    if(mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo json_encode(array("error" => "Staff type ID or name not provided"));
}
?>
