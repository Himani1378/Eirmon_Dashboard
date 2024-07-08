<?php
include("connection.php");

if(isset($_POST['exp_mode_id']) && isset($_POST['exp_mode_names'])) {
    $exp_mode_id = $_POST['exp_mode_id'];
    $exp_mode_names = $_POST['exp_mode_names'];

    $sql = "UPDATE expense_mode_data_table SET exp_mode_names = '$exp_mode_names' WHERE exp_mode_id = $exp_mode_id";
    if(mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo json_encode(array("error" => "Expense mode ID or name not provided"));
}
?>
