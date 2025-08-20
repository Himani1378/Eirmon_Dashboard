<aside id="sidebar" class="sidebar">
    <div class="sidebar-close">
        <a href="index.php" class="logo d-flex align-items-center">
            <img src="images/logo-small.png" alt="" />
            <span class=" d-lg-block">Eirmon Solution</span>
        </a>
        <div class="close-btn-sidebar">
            <div class="toggle">
                <button class="navbar-toggler" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="icon-bar top-bar"></span>
                    <span class="icon-bar middle-bar"></span>
                    <span class="icon-bar bottom-bar"></span>
                </button>
            </div>
        </div>
    </div>

    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link active0" href="index.php">
                <span class="icon"><img src="images/icons/dashboard.png" alt="" /></span>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#lead-manager" data-bs-toggle="collapse">
                <span class="icon"><img src="images/icons/Lead-manager.png" alt="" /></span>
                <span>Lead Manager</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="lead-manager" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="view-leads.php">
                        <i class="bi bi-circle"></i><span>View Leads</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#projects" data-bs-toggle="collapse">
                <span class="icon"><img src="images/icons/Projects.png" alt="" /></span>
                <span>Projects</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="projects" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="view-project.php">
                        <i class="bi bi-circle"></i><span>View Projects</span>
                    </a>
                </li>
                <!-- <li>
                    <a href="assignee_task.php">
                        <i class="bi bi-circle"></i><span>Assignee Task</span>
                    </a>
                </li>
                <li>
                    <a href="view_assignee_task.php">
                        <i class="bi bi-circle"></i><span>View Assignee Task</span>
                    </a>
                </li> -->
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#team" data-bs-toggle="collapse" href="#">
                <span class="icon">  <img src="images/icons/Teams.png" alt="" /></span>
                <span>Team</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="team" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li>
                    <a href="view-staff-member.php">
                        <i class="bi bi-circle"></i><span>View Staff Member</span>
                    </a>
                </li>

               
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#branch-manager" data-bs-toggle="collapse" href="#">
                <span class="icon"> <img src="images/icons/Branch-Manager.png" alt="" /></span>
                <span>Branch Manager</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="branch-manager" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="add_new_branch.php">
                        <i class="bi bi-circle"></i><span>View Branch</span>
                    </a>
                </li>

                <li>
                    <a href="team.php"> <i class="bi bi-circle"></i><span>Team's View</span> </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#Expense" data-bs-toggle="collapse" href="#">
                <span class="icon"> <img src="images/icons/Expense.png" alt="" /></span>
                <span>Expense</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="Expense" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li>
                    <a href="view-expense.php">
                        <i class="bi bi-circle"></i><span>View Expense</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#invoice" data-bs-toggle="collapse" href="#">
                <span class="icon"> <img src="images/icons/invoices.png" alt="" /></span>
                <span>Invoices</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="invoice" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="view-invoice.php">
                        <i class="bi bi-circle"></i><span>View Invoices</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#domain" data-bs-toggle="collapse" href="#">
                <span class="icon"> <img src="images/icons/Domain.png" alt="" /></span>
                <span>Domain</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="domain" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li>
                    <a href="view-domain.php">
                        <i class="bi bi-circle"></i><span>View Domain</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#account" data-bs-toggle="collapse" href="#">
                <span class="icon">   <img src="images/icons/Accounts.png" alt="" /></span></span>
                <span>Account</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="account" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li>
                    <a href="view-account.php">
                        <i class="bi bi-circle"></i><span>View Account</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#office-inventory" data-bs-toggle="collapse" href="#">
                <span class="icon"> <img src="images/icons/office-inventory.png" alt="" /> </span>
                <span>Office Inventory</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="office-inventory" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li>
                    <a href="view-inventory.php">
                        <i class="bi bi-circle"></i><span>View Office Inventory</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#business-contacts" data-bs-toggle="collapse" href="#">
                <span class="icon">
                    <img src="images/icons/Business-Contacts.png" alt="" /></span>
                <span>Business Contacts</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="business-contacts" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li>
                    <a href="view-contacts.php">
                        <i class="bi bi-circle"></i><span>View Contacts</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#calendar-area" data-bs-toggle="collapse">
                <span class="icon">
                    <img src="images/icons/meeting.png" alt="" /></span>
                <span>Meeting</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="calendar-area" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li>
                    <a href="view-meeting.php">
                        <i class="bi bi-circle"></i><span>View Meeting</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="messages.php">
                <span class="icon">
                    <img src="images/icons/message.png" alt="" />
                </span>
                <span>Message</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="notification.php">
                <span class="icon">
                    <img src="images/icons/notification.png" alt="" />
                </span>
                <span>Notification</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="need-help.php">
                <span class="icon">
                    <img src="images/icons/Need-help.png" alt="" /></span>
                <span>Need Help?</span>
            </a>
        </li>
    </ul>
</aside>