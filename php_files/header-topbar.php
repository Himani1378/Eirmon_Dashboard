<header id="header" class="header d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
        <i class="uil uil-arrow-circle-left toggle-sidebar-btn" id="toggleIcon"></i>

    </div>

    <!-- End Logo -->

    <div class="search-bar">
        <form class="search-form d-flex align-items-center" method="POST" action="#">
            <input type="text" name="query" placeholder="Search" title="Enter search keyword" />
            <button type="submit" title="Search">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>
    <!-- End Search Bar -->

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">
            <!-- <li class="nav-item d-block d-lg-none">
                <a class="nav-link nav-icon search-bar-toggle" href="#">
                    <i class="bi bi-search"></i>
                </a>
            </li> -->
            <!-- End Search Icon-->

            <?php
include("connection.php");

$staff_login_id = $_SESSION["staff_login_id"];

// Fetch unread notifications count
$query_unread_count = "SELECT COUNT(*) as unread_count FROM notification_data_table WHERE FIND_IN_SET('$staff_login_id', staff_member_ids) AND is_read = FALSE";
$result_unread_count = mysqli_query($conn, $query_unread_count);
$unread_count = mysqli_fetch_assoc($result_unread_count)['unread_count'];

// Fetch unread notifications details
$query_unread_notifications = "SELECT * FROM notification_data_table WHERE FIND_IN_SET('$staff_login_id', staff_member_ids) AND is_read = FALSE ORDER BY created_at DESC LIMIT 4";
$result_unread_notifications = mysqli_query($conn, $query_unread_notifications);
$unread_notifications = [];
while ($row = mysqli_fetch_assoc($result_unread_notifications)) {
    $unread_notifications[] = $row;
}
?>


<li class="nav-item dropdown">
    <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell"></i>
        <span class="badge bg-primary badge-number"><?php echo $unread_count; ?></span>
    </a>

    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
        <li class="dropdown-header">
            You have <?php echo $unread_count; ?> new notifications
            <a href="notification.php"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
        </li>
        <li>
            <hr class="dropdown-divider" />
        </li>

        <?php foreach ($unread_notifications as $notification): ?>
            <li class="notification-item">
                <i class="bi bi-check-circle text-success"></i>
                <div>
                    <h4><?php echo htmlspecialchars($notification['notification_title']); ?></h4>
                    <p><?php echo nl2br(htmlspecialchars($notification['notification_message'])); ?></p>
                    <p><?php echo date("F j, Y, g:i a", strtotime($notification['created_at'])); ?></p>
                </div>
            </li>
            <li>
                <hr class="dropdown-divider" />
            </li>
        <?php endforeach; ?>

        <li class="dropdown-footer">
            <a href="notification.php">Show all notifications</a>
        </li>
    </ul>
    <!-- End Notification Dropdown Items -->
</li>
            <!-- End Notification Nav -->

            <li class="nav-item dropdown">
                <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                    <i class="bi bi-chat-left-text"></i>
                    <span class="badge bg-success badge-number">3</span> </a><!-- End Messages Icon -->

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
                    <li class="dropdown-header">
                        You have 3 new messages
                        <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>

                    <li class="message-item">
                        <a href="#">
                            <img src="images/profile-img.jpg" alt="" class="rounded-circle" />
                            <div>
                                <h4>Maria Hudson</h4>
                                <p>
                                    Velit asperiores et ducimus soluta repudiandae labore
                                    officia est ut...
                                </p>
                                <p>4 hrs. ago</p>
                            </div>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>

                    <li class="message-item">
                        <a href="#">
                            <img src="images/profile-img.jpg" alt="" class="rounded-circle" />
                            <div>
                                <h4>Anna Nelson</h4>
                                <p>
                                    Velit asperiores et ducimus soluta repudiandae labore
                                    officia est ut...
                                </p>
                                <p>6 hrs. ago</p>
                            </div>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>

                    <li class="message-item">
                        <a href="#">
                            <img src="images/profile-img.jpg" alt="" class="rounded-circle" />
                            <div>
                                <h4>David Muldon</h4>
                                <p>
                                    Velit asperiores et ducimus soluta repudiandae labore
                                    officia est ut...
                                </p>
                                <p>8 hrs. ago</p>
                            </div>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>

                    <li class="dropdown-footer">
                        <a href="messages.php">Show all messages</a>
                    </li>
                </ul>
                <!-- End Messages Dropdown Items -->
            </li>
            <!-- End Messages Nav -->

            <li class="nav-item dropdown pe-3">
                <?php
                include ("connection.php");
                $sql = "SELECT * FROM staff_details_data_table JOIN staff_login_data_table ON staff_login_data_table.staff_login_id = staff_details_data_table.staff_details_login_id WHERE staff_login_id = '$_SESSION[staff_login_id]'";

                $result = mysqli_query($conn, $sql) or die('query not run');
                if (mysqli_num_rows($result) > 0)
                    {
                    $row = mysqli_fetch_assoc($result);
                    ?>
                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">

                        <img src="images/<?php echo $_SESSION['staff_login_id'];
                        echo "/" . $row['sphoto']; ?>" class="rounded-circle" alt="" />
                        <span class="d-none d-md-block dropdown-toggle ps-2">
                            <?php echo $row['staff_details_first_name'] . ' ' . $row['staff_details_last_name']; ?>
                        </span>
                    </a><!-- End Profile Iamge Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                        <li class="dropdown-header">
                            <h6> <?php echo $row['staff_details_first_name'] . ' ' . $row['staff_details_last_name']; ?>
                            </h6>
                            <span></span>
                        </li>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="profile.php">
                                <i class="bi bi-person"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="account-setting.php">
                                <i class="uil uil-setting"></i>
                                <span>Setting</span>
                            </a>
                        </li>

                        
                        <li>
                            <hr class="dropdown-divider" />
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="logout.php">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                    <?php
                    }

                ?>
            </li>
        </ul>
    </nav>
</header>