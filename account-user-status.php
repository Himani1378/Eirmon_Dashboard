<?php
session_start();
include ('connection.php');

if (isset($_GET['account_id']))
    {
    $exp_details_id = mysqli_real_escape_string($conn, $_GET['account_id']);
    $exp_id_decode_url = urldecode($exp_details_id);
    $exp_id_secure_decode = base64_decode($exp_id_decode_url);

    $sql_check = "SELECT account_user_status FROM account_register WHERE account_id = $exp_id_secure_decode";
    $result_check = mysqli_query($conn, $sql_check);

    if ($result_check)
        {
        $row_check = mysqli_fetch_assoc($result_check);
        $new_status = $row_check['account_user_status'] == 0 ? 1 : 0;

        $sql_update = "UPDATE account_register SET account_user_status = $new_status WHERE account_id = $exp_id_secure_decode";
        $result_update = mysqli_query($conn, $sql_update);

        if ($result_update)
            {

            echo "Status updated successfully to $new_status";
            header("Location: view-account.php?account_id=$exp_id_decode_url");
            exit;
            } else
            {
            echo "Failed to update account status: " . mysqli_error($conn);
            }
        } else
        {
        echo "Failed to fetch account status: " . mysqli_error($conn);
        }
    } else
    {
    echo " ID not provided.";
    }

mysqli_close($conn);
?>