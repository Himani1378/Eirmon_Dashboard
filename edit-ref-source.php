<?php
include("connection.php");

if (isset($_POST['exp_ref_source_id']) && isset($_POST['source_type_id']) && isset($_POST['ref_source_names'])) {
    $exp_ref_source_id = $_POST['exp_ref_source_id'];
    $source_type_id = $_POST['source_type_id'];
    $ref_source_names = $_POST['ref_source_names'];

    $sql = "UPDATE expense_ref_source_data_table 
            SET source_type_id = '$source_type_id', ref_source_names = '$ref_source_names' 
            WHERE exp_ref_source_id = $exp_ref_source_id";
    if (mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {                       
    echo json_encode(array("error" => "ref source ID or name or description not provided"));
}
?>
