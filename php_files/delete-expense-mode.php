<?php
include("connection.php");

if(isset($_POST['exp_mode_id'])) {
    $exp_mode_id = $_POST['exp_mode_id'];

    $sql = "DELETE FROM expense_mode_data_table WHERE exp_mode_id = $exp_mode_id";
    if(mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo json_encode(array("error" => "Expense mode ID not provided"));
}
?>
