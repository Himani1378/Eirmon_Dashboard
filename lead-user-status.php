<?php
session_start();
include('connection.php');

if (isset($_GET['lead_project_table_id'])) {
    $lead_project_table_id = mysqli_real_escape_string($conn, $_GET['lead_project_table_id']);
    $lead_project_table_id_decode_url = urldecode($lead_project_table_id);
    $lead_project_table_id_secure_decode = base64_decode($lead_project_table_id_decode_url);

    $sql_check = "SELECT lead_project_user_status FROM lead_project_data_table WHERE lead_project_table_id = $lead_project_table_id_secure_decode";
    $result_check = mysqli_query($conn, $sql_check);

    if ($result_check) {
        $row_check = mysqli_fetch_assoc($result_check);
        $new_status = $row_check['lead_project_user_status'] == 0 ? 1 : 0;

        $sql_update = "UPDATE lead_project_data_table SET lead_project_user_status = $new_status WHERE lead_project_table_id = $lead_project_table_id_secure_decode";
        $result_update = mysqli_query($conn, $sql_update);

        if ($result_update) {
          
            echo "Status updated successfully to $new_status";
            header("Location: view-leads.php?lead_project_table_id=$lead_project_table_id_decode_url");
            exit;
        } else {
            echo "Failed to update lead status: " . mysqli_error($conn);
        }
    } else {
        echo "Failed to fetch lead status: " . mysqli_error($conn);
    }
} else {
    echo " ID not provided.";
}

mysqli_close($conn);
?>