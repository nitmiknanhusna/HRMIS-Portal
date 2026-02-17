<nav class="pcoded-navbar">
    <div class="pcoded-inner-navbar main-menu">
        <?php if ($session_role == 'Manager'  || $session_role == 'Admin') : ?>
            <div class="pcoded-navigatio-lavel">Navigation</div>
            <ul class="pcoded-item pcoded-left-item">
                <li class="<?php echo ($page_name == 'dashboard') ? 'active' : ''; ?>">
                    <a href="index.php">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Dashboard</span>
                    </a>
                </li>
            </ul>
            <div class="pcoded-navigatio-lavel">Appplications</div>
            <ul class="pcoded-item pcoded-left-item">
                <li class="<?php echo ($page_name == 'department') ? 'active' : ''; ?>">
                    <a href="department.php">
                        <span class="pcoded-micon"><i class="feather icon-monitor"></i></span>
                        <span class="pcoded-mtext">Department</span>
                    </a>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'staff' || $page_name == 'new_staff' || $page_name == 'staff_list') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Staff</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo ($page_name == 'new_staff') ? 'active' : ''; ?>">
                            <a href="new_staff.php">
                                <span class="pcoded-mtext">New Staff</span>
                            </a>
                        </li>
                        <li class="<?php echo ($page_name == 'staff_list') ? 'active' : ''; ?>">
                            <a href="staff_list.php">
                                <span class="pcoded-mtext">Manage Staff</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="<?php echo ($page_name == 'leave_type') ? 'active' : ''; ?>">
                    <a href="leave_type.php">
                        <span class="pcoded-micon"><i class="feather icon-shuffle"></i></span>
                        <span class="pcoded-mtext">Leave Type</span>
                    </a>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'leave' || $page_name == 'apply_leave' || $page_name == 'leave_request' || $page_name == 'my_leave' || $page_name == 'leave_calendar') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-shuffle"></i></span>
                        <span class="pcoded-mtext">Leave</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo ($page_name == 'apply_leave') ? 'active' : ''; ?>">
                            <a href="apply_leave.php">
                                <span class="pcoded-mtext">Apply Leave</span>
                            </a>
                        </li>
                         <li class="<?php echo ($page_name == 'my_leave') ? 'active' : ''; ?>">
                            <a href="my_leave.php">
                                <span class="pcoded-mtext">My Leave</span>
                            </a>
                        </li>
                        <?php if ($session_role == 'Manager' || $session_role == 'Admin') : ?>
                            <li class="<?php echo ($page_name == 'leave_request') ? 'active' : ''; ?>">
                                <a href="leave_request.php?leave_status=0">
                                    <span class="pcoded-mtext">All Leaves</span>
                                </a>
                            </li>
                            <li class="<?php echo ($page_name == 'leave_calendar') ? 'active' : ''; ?>">
                                <a href="leave_calendar.php">
                                    <span class="pcoded-mtext">Leave Calendar</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'task' || $page_name == 'new_task' || $page_name == 'task_list') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Task Manager</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo ($page_name == 'new_task') ? 'active' : ''; ?>">
                            <a href="new_task.php">
                                <span class="pcoded-mtext">New Task</span>
                            </a>
                        </li>
                        <li class="<?php echo ($page_name == 'task_list') ? 'active' : ''; ?>">
                            <a href="task_list.php">
                                <span class="pcoded-mtext">Task List</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'attendance' || $page_name == 'my_attendance') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-clock"></i></span>
                        <span class="pcoded-mtext">Attendance</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo ($page_name == 'attendance') ? 'active' : ''; ?>">
                            <a href="attendance.php">
                                <span class="pcoded-mtext">Attendance</span>
                            </a>
                        </li>
                        <li class="<?php echo ($page_name == 'my_attendance') ? 'active' : ''; ?>">
                            <a href="my_attendance.php">
                                <span class="pcoded-mtext">My Attendance</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'payroll' || $page_name == 'salary_structure' || $page_name == 'payroll_processing' || $page_name == 'employee_deductions') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-file-text"></i></span>
                        <span class="pcoded-mtext">Payroll Management</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo ($page_name == 'salary_structure') ? 'active' : ''; ?>">
                            <a href="salary_structure.php">
                                <span class="pcoded-mtext">Salary Structure</span>
                            </a>
                        </li>
                        <li class="<?php echo ($page_name == 'payroll_processing') ? 'active' : ''; ?>">
                            <a href="payroll_processing.php">
                                <span class="pcoded-mtext">Process Payroll</span>
                            </a>
                        </li>
                        <li class="<?php echo ($page_name == 'employee_deductions') ? 'active' : ''; ?>">
                            <a href="employee_deductions.php">
                                <span class="pcoded-mtext">Employee Deductions</span>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        <?php endif; ?>   
        <?php if ($session_role == 'Staff') : ?>
            <div class="pcoded-navigatio-lavel">Navigation</div>
            <ul class="pcoded-item pcoded-left-item">
                <li class="<?php echo ($page_name == 'dashboard') ? 'active' : ''; ?>">
                    <a href="index.php">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Dashboard</span>
                    </a>
                </li>
            </ul>
            <div class="pcoded-navigatio-lavel">Appplications</div>
            <ul class="pcoded-item pcoded-left-item">
                <li class="<?php echo ($page_name == 'department') ? 'active' : ''; ?>">
                    <a href="department.php">
                        <span class="pcoded-micon"><i class="feather icon-monitor"></i></span>
                        <span class="pcoded-mtext">Department</span>
                    </a>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'staff' || $page_name == 'staff_list') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Staff</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo ($page_name == 'staff_list') ? 'active' : ''; ?>">
                            <a href="staff_list.php">
                                <span class="pcoded-mtext">Staff List</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'leave' || $page_name == 'apply_leave'|| $page_name == 'my_leave'|| $page_name == 'leave_calendar' || $page_name == 'supervisee_leave_request') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-shuffle"></i></span>
                        <span class="pcoded-mtext">Leave</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo ($page_name == 'apply_leave') ? 'active' : ''; ?>">
                            <a href="apply_leave.php">
                                <span class="pcoded-mtext">Apply Leave</span>
                            </a>
                        </li>
                         <li class="<?php echo ($page_name == 'my_leave') ? 'active' : ''; ?>">
                            <a href="my_leave.php">
                                <span class="pcoded-mtext">My Leave</span>
                            </a>
                        </li>
                        <li class="<?php echo ($page_name == 'leave_calendar') ? 'active' : ''; ?>">
                            <a href="leave_calendar.php">
                                <span class="pcoded-mtext">Leave Calendar</span>
                            </a>
                        </li>
                        <?php if ($session_role == 'Staff' && $session_supervisor == '1') : ?>
                            <li class="<?php echo ($page_name == 'supervisee_leave_request') ? 'active' : ''; ?>">
                                <a href="supervisee_leave_request.php?leave_status=0">
                                    <span class="pcoded-mtext">Supervisee Request</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'task' || $page_name == 'new_task' || $page_name == 'my_task_list') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Task Manager</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <?php if ($session_role == 'Staff' && $session_supervisor == '1') : ?>
                         <li class="<?php echo ($page_name == 'new_task') ? 'active' : ''; ?>">
                            <a href="new_task.php">
                                <span class="pcoded-mtext">New Task</span>
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="<?php echo ($page_name == 'my_task_list') ? 'active' : ''; ?>">
                            <a href="my_task_list.php">
                                <span class="pcoded-mtext">My Task</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="<?php echo ($page_name == 'my_attendance') ? 'active' : ''; ?>">
                    <a href="my_attendance.php">
                        <span class="pcoded-micon"><i class="feather icon-clock"></i></span>
                        <span class="pcoded-mtext">My Attendance</span>
                    </a>
                </li>
                <li class="pcoded-hasmenu <?php echo ($page_name == 'payroll_view' || $page_name == 'payslips') ? 'active pcoded-trigger' : ''; ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="feather icon-file-text"></i></span>
                        <span class="pcoded-mtext">Payroll Management</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo ($page_name == 'payroll_view') ? 'active' : ''; ?>">
                            <a href="payroll_view.php">
                                <span class="pcoded-micon"><i class="feather icon-list"></i></span>
                                <span class="pcoded-mtext">Payroll History</span>
                            </a>
                        </li>
                        <li class="<?php echo ($page_name == 'payslips') ? 'active' : ''; ?>">
                            <a href="payslips.php">
                                <span class="pcoded-micon"><i class="feather icon-download"></i></span>
                                <span class="pcoded-mtext">Download Payslips</span>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        <?php endif; ?>

    </div>
</nav>
