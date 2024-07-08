<?php
include("connection.php");

if(isset($_POST['exp_source_type_id'])) {
    $exp_source_type_id = $_POST['exp_source_type_id'];

    $sql = "DELETE FROM exp_source_type_data_table WHERE exp_source_type_id = $exp_source_type_id";
    if(mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo json_encode(array("error" => "Expense source type ID not provided"));
}
?>
