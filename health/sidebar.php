<?php
// sidebar.php - include in pages where needed
?>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-title">HEALTHFORT</div>

    <div class="sidebar-user">
        Logged in as: <br>
        <strong><?= $_SESSION['staff']['name'] ?? 'Guest' ?></strong>
    </div>

    <ul class="sidebar-nav">
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="patients.php"><i class="fas fa-user-injured"></i> Patients</a></li>
        <li><a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
        <li><a href="consultation_list.php"><i class="fas fa-stethoscope"></i> Consultation</a></li>
        <li><a href="staffs.php"><i class="fas fa-user-nurse"></i> Staffs</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</aside>

<!-- SIDEBAR STYLE -->
<style>
    .sidebar {
        width: 230px;
        background: #1e1e2d;
        color: #fff;
        padding: 20px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
    }

    .sidebar-title {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 20px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .sidebar-user {
        font-size: 14px;
        margin-bottom: 15px;
        opacity: 0.9;
    }

    .sidebar-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-nav li {
        margin: 12px 0;
    }

    .sidebar-nav a {
        color: #fff;
        text-decoration: none;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 6px;
        transition: 0.2s;
    }

    .sidebar-nav a:hover {
        background: #34344a;
        padding-left: 16px;
    }
</style>
