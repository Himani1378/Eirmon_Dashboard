<?php
include("connection.php");

if ($_POST['type'] == "") {
    $sql = "SELECT * FROM lead_project_data_table 
    JOIN client_data_table 
    ON lead_project_data_table.lead_project_client_name_id = client_data_table.client_id 
    WHERE lead_project_lead_status_id = '3'";
    $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");
    $str = "";
    while ($row = mysqli_fetch_assoc($query)) {
        $str .= "<option value='{$row['client_id']}'>{$row['client_name']}</option>";
    }



} elseif ($_POST['type'] == "project_name_data" && isset($_POST['id'])) {
    $type_id = $_POST['id'];
    $sql = "SELECT * FROM lead_project_data_table WHERE lead_project_client_name_id = '$type_id'";
    $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");
    $str = "";
    while ($row = mysqli_fetch_assoc($query)) {
        $str .= "<option value='{$row['lead_project_table_id']}'>{$row['lead_project_name']}</option>";
    }
} elseif ($_POST['type'] == "client_details" && isset($_POST['id'])) {
    $client_id = $_POST['id'];
    $sql = "SELECT * FROM client_data_table WHERE client_id = '$client_id'";
    $query = mysqli_query($conn, $sql) or die("Query Unsuccessful.");
    $clientDetails = mysqli_fetch_assoc($query);
    // Output HTML for client details
    $str = "

    <div class='my-3'>
        <h6>Invoice To:</h6>
        <p class='mb-1'>{$clientDetails['client_name']}</p>
        <p class='mb-1'>{$clientDetails['client_locaction']}</p>
        <p class='mb-1'>{$clientDetails['client_phone_no']}</p>
    </div>";
}


echo $str;
mysqli_close($conn);
?>
 



