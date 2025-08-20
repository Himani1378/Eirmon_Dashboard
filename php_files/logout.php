<?php
session_start();
include("connection.php");
date_default_timezone_set('Asia/Kolkata');
$staff_logout_time = date('Y-m-d H:i:s');

// Update the user's logout time in the database
$sql1 = "UPDATE staff_login_data_table SET staff_logout_time = '$staff_logout_time' WHERE staff_login_id = '{$_SESSION['staff_login_id']}'";
$result = mysqli_query($conn, $sql1);

if ($result) {
    // Log the user logout activity
    $insert_log_sql = "INSERT INTO profile_activity_log 
                        (profile_staff_login_id, profile_activity_log_date, profile_activity_log_time, login_yn, logout_yn, add_new_lead_yn, add_new_lead_table_id) 
                        VALUES ('{$_SESSION['staff_login_id']}', '$staff_logout_time', '$staff_logout_time', 0, 1, 0, NULL)";

    // Print the query to debug
    // echo $insert_log_sql;

    if (mysqli_query($conn, $insert_log_sql)) {
        session_unset();
        session_destroy();
        header('Location: login.php');
        exit(); // Ensure the script stops after redirection
    } else {
        echo "<script>
            alert('Error logging out: " . mysqli_error($conn) . "');
        </script>";
    }
} else {
    echo "<script>
    alert('Error updating logout time: " . mysqli_error($conn) . "');
    </script>";
}

mysqli_close($conn);
?>
