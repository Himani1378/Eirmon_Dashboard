<?php
include("connection.php");

if(isset($_POST['branch_id']) && isset($_POST['branch_name']) && isset($_POST['branch_description'])) {
    $branch_id = $_POST['branch_id'];
    $branch_name = $_POST['branch_name'];
    $branch_description = $_POST['branch_description'];

    $sql = "UPDATE branch_data_table SET branch_name = '$branch_name' , branch_description = '$branch_description' WHERE branch_id = $branch_id";
    if(mysqli_query($conn, $sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo json_encode(array("error" => "Branch ID or name or description not provided"));
}
?>
