<?php
include("connection.php");

if (isset($_POST['exp_ref_source_id'])) {
    $exp_ref_source_id = $_POST['exp_ref_source_id'];

    // Fetch branch details from the database
    $sql = "SELECT * FROM expense_ref_source_data_table 
            JOIN exp_source_type_data_table ON expense_ref_source_data_table.source_type_id = exp_source_type_data_table.exp_source_type_id 
            WHERE exp_ref_source_id = $exp_ref_source_id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $refsourceDetails = mysqli_fetch_assoc($result);
        echo json_encode($refsourceDetails); // Return branch details as JSON
    } else {
        echo json_encode(array("error" => "ref source not found"));
    }
} else {
    echo json_encode(array("error" => "ref source ID not provided"));
}
?>
