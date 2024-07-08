<?php
session_start();
if (isset($_SESSION["staff_login_id"])) {
    header("Location: index.php");
}

require_once('connection.php');

if (isset($_POST['login_btn'])) {

    $staff_login_email = $_POST['staff_login_email'];
    $staff_login_password = $_POST['staff_login_password'];
    date_default_timezone_set('Asia/Kolkata');
    $staff_login_time = date('Y-m-d H:i:s');

    $sql = "SELECT staff_login_id, staff_login_email, staff_login_password FROM staff_login_data_table WHERE staff_login_email = '$staff_login_email' LIMIT 1";
    $result = mysqli_query($conn, $sql) or die('query not run');
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($staff_login_password, $row['staff_login_password'])) {
            $_SESSION['staff_login_id'] = $row['staff_login_id'];

            // Insert login activity into profile_activity_log
            $insert_log_sql = "INSERT INTO profile_activity_log 
                                (profile_staff_login_id, profile_activity_log_date, profile_activity_log_time, login_yn, logout_yn, add_new_lead_yn, add_new_lead_table_id) 
                                VALUES ('$_SESSION[staff_login_id]', '$staff_login_time', '$staff_login_time', 1, 0, 0, NULL)";
            
            if (mysqli_query($conn, $insert_log_sql)) {
                header('Location: index.php');
            } else {
                echo "<script>
                    alert('Login time not set, please try again.');
                </script>";
            }
            
        } else {
            echo "<script>
                alert('Wrong password');
            </script>";
        }
    } else {
        echo "<script>
            alert('Wrong email');
        </script>";
    }
}
?>




<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <script src="https://kit.fontawesome.com/348356cdb0.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Diphylleia&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>

<body>

    <section class="login-page-area">
        <div class="container">
            <div class="row align-items-center justify-content-center" style="height: 100vh;">
                <div class="col-md-6">
                    <div class="login-form">
                        <form class="tf__contact_form" method="POST" action="">
                            <div class="login-logo">
                                <img src="images/logo.png" alt="">
                            </div>
                            <h2>Login to your Account</h2>
                            <div class="row">

                                <div class="col-md-12">
                                    <input type="email" name="staff_login_email" placeholder="Your Email">
                                </div>

                                <div class="col-md-12">
                                    <div class="input-group">
                                        <input type="password" name="staff_login_password" id="password" placeholder="Password">
                                        <span class="toggle-password" onclick="togglePasswordVisibility()">
                                            <i class="uil uil-eye-slash"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-btn">
                                        <button type="submit" name="login_btn" class="banner-btn">LogIn </button>

                                    </div>
                                </div>


                                <div class="col-md-12 contact__msg" style="display: none">
                                    <p>Your message was sent successfully.</p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>









    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            var icon = document.querySelector(".toggle-password i");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("uil-eye-slash");
                icon.classList.add("uil-eye");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("uil-eye");
                icon.classList.add("uil-eye-slash");
            }
        }
    </script>




</body>

</html>