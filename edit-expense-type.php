<?php
include("connection.php");

if(isset($_POST['exp_type_id']) && isset($_POST['exp_type_names'])) {
    $exp_type_id = $_POST['exp_type_id'];
    $exp_type_names = $_POST['exp_type_names'];

    $sql = "UPDATE expense_type_data_table SET exp_type_names = '$exp_type_names' WHERE exp_type_id = $exp_type_id";
    if(mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo json_encode(array("error" => "Expense type ID or name not provided"));
}
?>
