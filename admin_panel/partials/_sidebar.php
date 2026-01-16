<div class="sidebar">
    <a href="dashboard.php" class="logo">
        <img src="../images/logo.png" alt="Logo">
        <div class="logo-name">
            <span class="text-warning">K</span>
            <span class="darkTextColor">I</span>
            <span class="text-warning">B</span>
            <span class="darkTextColor">O</span>
            <span class="text-warning">U</span>
        </div>
    </a>
    
    <ul class="side-menu-opener">
        <!-- Button for opening the sidebar on smaller screens -->
        <li>
            <div class='open-arrow SidebarOpener'>
                <i class='bx bxs-chevron-right'></i>
            </div>
        </li>
    </ul>
    
    <ul class="side-menu main-side-board">
        <li><a href="dashboard.php"><i class='bx bxs-dashboard'></i>Dashboard</a></li>
        <li><a href="teacher.php"><i class='bx bxs-user-rectangle'></i>Teacher</a></li>
        <li><a href="student.php"><i class='bx bxs-user-detail'></i>Student</a></li>
        <!--<li><a href="subjects.php"><i class='bx bx-book-bookmark'></i>Subjects</a></li>-->
        <!--<li><a href="attendence.php"><i class='bx bx-list-check'></i>Attendance</a></li>-->
        <li><a href="noticeboard.php"><i class='bx bx-bookmark'></i>Notice Board</a></li>
        <!--<li><a href="timetable.php"><i class='bx bx-table'></i>Time Table</a></li>-->
        <!--<li><a href="syllabus.php"><i class='bx bx-file-blank'></i>Syllabus</a></li>-->
        <li><a href="notes.php"><i class='bx bx-note'></i>Notes</a></li>
        <!--<li><a href="marks.php"><i class='bx bx-paste'></i>Marks</a></li>-->
        <li><a href="manage_classes.php"><i class='bx bxs-school'></i> Class</a></li>
        <li><a href="financials.php"><i class='bx bx-paste'></i> In & Exp Type</a></li>
        <li><a href="expenses.php" class="active"><i class='bx bx-money'></i> Expenses</a></li>
        <li><a href="income.php"><i class='bx bx-wallet'></i> Income</a></li>
        <li><a href="settings.php"><i class='bx bx-cog'></i>Settings</a></li>
    </ul>
    
    <!-- Logout -->
    <ul class="side-menu">
        <li>
            <a class="logout" data-bs-toggle="modal" data-bs-target="#logout-modal">
                <i class='bx bx-log-out-circle'></i> Logout
            </a>
        </li>
    </ul>
</div>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logout-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <strong>Do you really want to logout?</strong>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" onclick="logout()">Logout</button>
            </div>
        </div>
    </div>
</div>
