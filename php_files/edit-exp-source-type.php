<?php
include("connection.php");

if(isset($_POST['exp_source_type_id']) && isset($_POST['source_names'])) {
    $exp_source_type_id = $_POST['exp_source_type_id'];
    $source_names = $_POST['source_names'];

    $sql = "UPDATE exp_source_type_data_table SET source_names = '$source_names' WHERE exp_source_type_id = $exp_source_type_id";
    if(mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo json_encode(array("error" => "Expense Source Type ID or name not provided"));
}
?>
