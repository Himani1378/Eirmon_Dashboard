<?php
session_start();
include('connection.php');

if (isset($_GET['client_id'])) {
    $exp_details_id = mysqli_real_escape_string($conn, $_GET['client_id']);
    $exp_id_decode_url = urldecode($exp_details_id);
    $exp_id_secure_decode = base64_decode($exp_id_decode_url);

    $sql_check = "SELECT client_status FROM client_data_table WHERE client_id = $exp_id_secure_decode";
    $result_check = mysqli_query($conn, $sql_check);

    if ($result_check) {
        $row_check = mysqli_fetch_assoc($result_check);
        $new_status = $row_check['client_status'] == 0 ? 1 : 0;

        $sql_update = "UPDATE client_data_table SET client_status = $new_status WHERE client_id = $exp_id_secure_decode";
        $result_update = mysqli_query($conn, $sql_update);

        if ($result_update) {
          
            echo "Status updated successfully to $new_status";
            header("Location: view-contacts.php?client_id=$exp_id_decode_url");
            exit;
        } else {
            echo "Failed to update contact status: " . mysqli_error($conn);
        }
    } else {
        echo "Failed to fetch contact status: " . mysqli_error($conn);
    }
} else {
    echo " ID not provided.";
}

mysqli_close($conn);
?>