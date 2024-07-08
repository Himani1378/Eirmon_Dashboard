<?php
session_start();
include("connection.php");

$sphoto_old = $_POST['sphoto_old'];
$staff_login_id = $_SESSION['staff_login_id'];
$folder = "images/" . $staff_login_id . "/";

// Delete the old photo if it exists
if (!empty($sphoto_old) && is_file($folder . $sphoto_old)) {
    unlink($folder . $sphoto_old);
}

if (isset($_POST['img_savebtn'])) {
    // Create the folder if it doesn't exist
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);  // Make sure the folder is created with the correct permissions
    }

    // Get image name
    $image = $_FILES['sphoto']['name'];
    
    // Check if a file was uploaded
    if (!empty($image)) {
        $target = $folder . basename($image);

        if (move_uploaded_file($_FILES['sphoto']['tmp_name'], $target)) {
            $msg = "Image uploaded successfully";
            // Update the database with the new image name
            $sql = "UPDATE staff_details_data_table SET sphoto = '{$image}' WHERE staff_details_login_id = '$_SESSION[staff_login_id]'";
            $result = mysqli_query($conn, $sql);
            
            if ($result) {
                header('Location: profile.php');
                exit();
            } else {
                echo "Database query failed: " . mysqli_error($conn);
            }
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "No image selected.";
    }

    mysqli_close($conn);
}
?>
