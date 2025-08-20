<?php
include("connection.php");

if(isset($_POST['branch_id'])) {
    $branch_id = $_POST['branch_id'];

    // Fetch branch details from the database
    $sql = "SELECT * FROM branch_data_table WHERE branch_id = $branch_id";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {
        $branchDetails = mysqli_fetch_assoc($result);
        echo json_encode($branchDetails); // Return branch details as JSON
    } else {
        echo json_encode(array("error" => "Branch not found"));
    }
} else {
    echo json_encode(array("error" => "Branch ID not provided"));
}
?>
