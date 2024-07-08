<?php
session_start();
if (!isset($_SESSION["staff_login_id"]))
  {
  header("Location: login.php");
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Account Setting</title>

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
    <!--============= Icon Link========= -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
    <script src="https://kit.fontawesome.com/348356cdb0.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <!--============= Icon Link========= -->

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet" />
</head>

<body>

    <!--==================Sidebar Import Start=======================-->


    <?php 
    
    include('sidebar.php')
    
    
    ?>




    <!--==================Sidebar Import End=======================-->
      <!--==================Header-topbar Import Start=======================-->

      <?php 
    
    include('header-topbar.php')
    
    
    ?>
        <!--==================Header-topbar Import End=======================-->



    <main id="main" class="main">


      

        <div class="pagetitle">
            <h1>Account Setting</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->





        <section class="tabs-area">
            <!-- Tabs navs -->
            <ul class="nav nav-tabs mb-3" id="ex-with-icons" role="tablist">
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link active" id="ex-with-icons-tab-1" href="#ex-with-icons-tabs-1"
                        role="tab" aria-controls="ex-with-icons-tabs-1" aria-selected="true"><i
                            class="uil uil-user"></i>Account</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="ex-with-icons-tab-2" href="#ex-with-icons-tabs-2"
                        role="tab" aria-controls="ex-with-icons-tabs-2" aria-selected="false"><i
                            class="uil uil-unlock-alt"></i>Security</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="ex-with-icons-tab-3" href="#ex-with-icons-tabs-3"
                        role="tab" aria-controls="ex-with-icons-tabs-3" aria-selected="false"><i
                            class="bi bi-bell"></i>Notifications</a>
                </li>


            </ul>
            <!-- Tabs navs -->

            <!-- Tabs content -->
            <div class="tab-content" id="ex-with-icons-content">
                <div class="tab-pane fade show active" id="ex-with-icons-tabs-1" role="tabpanel"
                    aria-labelledby="ex-with-icons-tab-1">

                    <section class="account-area">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="account-profile-details">
                                    <h2>Profile Details</h2>
                                    <div class="profile-change">
                                        <div class="profile-img">
                                            <img src="images/user-img.jpg" alt="">
                                        </div>
                                        <div class="button-wrapper">
                                            <label for="upload" class="main-btn-primary" tabindex="0">
                                                <span class=" d-sm-block ">Upload new photo</span>
                                                <i class="mdi mdi-tray-arrow-up d-block"></i>
                                                <input type="file" id="upload" class="account-file-input" hidden=""
                                                    accept="image/png, image/jpeg">
                                            </label>

                                            <button type="button"
                                                class="main-btn-secondary account-image-reset mb-3 waves-effect">
                                                <i class="mdi mdi-reload d-block "></i>
                                                <span class=" d-sm-block">Reset</span>
                                            </button>

                                            <div class="text-muted small">Allowed JPG, GIF or PNG. Max size of 800K
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-area">
                                        <form class="row g-3 needs-validation" novalidate>
                                            <div class="col-md-6">
                                                <div class="form-outline" data-mdb-input-init>
                                                    <input type="text" class="form-control" />
                                                    <label class="form-label">First Name</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-outline" data-mdb-input-init>
                                                    <input type="text" class="form-control" />
                                                    <label class="form-label">Last Name</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-outline" data-mdb-input-init>
                                                    <input type="email" class="form-control" />
                                                    <label class="form-label">Email</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-outline" data-mdb-input-init>
                                                    <input type="text" class="form-control" />
                                                    <label class="form-label">Organzation</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-outline" data-mdb-input-init>
                                                    <input type="text" class="form-control" />
                                                    <label class="form-label">State</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-outline" data-mdb-input-init>
                                                    <input type="text" class="form-control" />
                                                    <label class="form-label">Zip Code</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-outline" data-mdb-input-init>
                                                    <input type="text" class="form-control" />
                                                    <label class="form-label">Country</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-outline" data-mdb-input-init>
                                                    <input type="text" class="form-control" />
                                                    <label class="form-label">Language</label>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="mt-4">
                                                    <button type="submit" class="main-btn-primary ">Save
                                                        changes</button>
                                                    <button type="reset" class="main-btn-secondary">Reset</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <section class="deactivate-area">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="deactivate-inner">
                                    <h2>Delete Account</h2>
                                    <div class="alert alert-warning">
                                        <h6 class="alert-heading">Are you sure you want to delete your account?
                                        </h6>
                                        <p class="sub-alert">Once you delete your account, there is no going back.
                                            Please be
                                            certain.</p>
                                    </div>
                                    <form class="accountActivation" action="">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value=""
                                                id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">I confirm my account
                                                deactivation</label>
                                            <div class=" sub-label" data-field="accountActivation"
                                                data-validator="notEmpty">
                                                Please confirm
                                                you want to deactivate your account</div>
                                        </div>
                                        <button type="submit" class="btn-deactivate-account" id="deactivateBtn"
                                            disabled>Deactivate Account</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </section>


                </div>





                <div class=" tab-pane fade" id="ex-with-icons-tabs-2" role="tabpanel"
                    aria-labelledby="ex-with-icons-tab-2">
                    <section class="tf_security_area">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="security-area">
                                    <h5 class="security-header">Change Password</h5>
                                    <div class="security-content">
                                        <form action="">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="input-group">
                                                        <input type="password" id="current_password"
                                                            placeholder="Current Password">
                                                        <span class="toggle-password"
                                                            onclick="togglePasswordVisibility('current_password_toggle')">
                                                            <i class="uil uil-eye-slash"
                                                                id="current_password_toggle"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="input-group">
                                                        <input type="password" id="new_password"
                                                            placeholder="New Password">
                                                        <span class="toggle-password"
                                                            onclick="togglePasswordVisibility('new_password_toggle')">
                                                            <i class="uil uil-eye-slash" id="new_password_toggle"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group">
                                                        <input type="password" id="confirm_new_password"
                                                            placeholder="Confirm New Password">
                                                        <span class="toggle-password"
                                                            onclick="togglePasswordVisibility('confirm_new_password_toggle')">
                                                            <i class="uil uil-eye-slash"
                                                                id="confirm_new_password_toggle"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <h6 class="text-body">Password Requirements:</h6>
                                    <ul class="ps-3 mb-0">
                                        <li class="mb-1">Minimum 8 characters long - the more, the better</li>
                                        <li class="mb-1">At least one lowercase character</li>
                                        <li>At least one number, symbol, or whitespace character</li>
                                    </ul>
                                    <div class="mt-4">
                                        <button type="submit" class="main-btn-primary ">Save
                                            changes</button>
                                        <button type="reset" class="main-btn-secondary">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>



                <div class="tab-pane fade" id="ex-with-icons-tabs-3" role="tabpanel"
                    aria-labelledby="ex-with-icons-tab-3">
                    <section class="tf_notification_area">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="notification-area">
                                    <h5 class="notification-header">Recent Devices</h5>
                                    <div class="notification-body">
                                        <span>We need permission from your browser to show notifications. <a href=""
                                                class="notificationRequest">Request
                                                Permission</a></span>

                                    </div>

                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="text-nowrap fw-medium">Time</th>
                                                    <th class="text-nowrap fw-medium text-center">✉️ Email</th>
                                                    <th class="text-nowrap fw-medium text-center">🖥 Browser</th>
                                                    <th class="text-nowrap fw-medium text-center">👩🏻‍💻 App</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-nowrap text-heading">New for you</td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck1">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck2">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck3">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-nowrap text-heading">Account activity</td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck4">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck5" checked="">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck6" checked="">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-nowrap text-heading">A new browser used to sign in
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck7" checked="">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck8">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck9">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-nowrap text-heading">A new device is linked</td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck10" checked="">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck11">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-check mb-0 d-flex justify-content-center mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="defaultCheck12">
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="card-body">
                                        <h6 class="mb-4">When should we send you notifications?</h6>
                                        <form action="">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <select id="sendNotification" class="form-select"
                                                        name="sendNotification">
                                                        <option selected="">Only when I'm online</option>
                                                        <option>Anytime</option>
                                                    </select>
                                                </div>
                                                <div class="mt-4">
                                                    <button type="submit" class="main-btn-primary ">Save
                                                        changes</button>
                                                    <button type="reset" class="main-btn-secondary">Reset</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>








            </div>


            <!-- Tabs content -->
        </section>

















    </main>



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="css/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js">
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const checkbox = document.getElementById('flexCheckDefault');
        const deactivateBtn = document.getElementById('deactivateBtn');

        checkbox.addEventListener('change', function() {
            if (this.checked) {
                deactivateBtn.disabled = false;
            } else {
                deactivateBtn.disabled = true;
            }
        });
    });
    </script>

    <script>
    function togglePasswordVisibility(iconId) {
        var passwordInput = document.getElementById(iconId.replace('_toggle', ''));
        var icon = document.getElementById(iconId);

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