<?php
// includes/header.php
require_once __DIR__ . '/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CSM Borrowing System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;300;400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* ===== BASE ===== */
        body {
            font-family: 'Inter', sans-serif;
            font-weight: 300;
            color: #111827;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
            background: linear-gradient(90deg, #FF6F00, #FFA040);
            box-shadow: 0 2px 6px rgba(255,111,0,0.15);
            padding: 0.6rem 1rem;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: 300;
            font-size: 1.25rem;
        }
        .navbar-brand img {
            height: 36px;
            width: auto;
            margin-right: 8px;
        }
        .navbar .nav-link {
            font-weight: 300;
            color: #fff !important;
            font-size: 0.95rem;
        }
        .navbar .nav-link:hover {
            color: #FFD180 !important;
        }
        .dropdown-menu {
            font-weight: 300;
        }

        /* ===== MAIN CONTENT ===== */
        main.main-content {
            padding: 100px 25px 40px;
            min-height: 100vh;
            background: #ffffff;
        }

        /* ===== FOOTER ===== */
        .footer {
            width: 100%;
            background: linear-gradient(90deg, #FF6F00, #FFA040);
            color: #fff;
            text-align: center;
            padding: 14px 0;
            font-family: 'Inter', sans-serif;
            font-weight: 300;
        }

        /* ===== BUTTONS ===== */
        .btn-primary, .btn-add, .btn-submit {
            background: linear-gradient(135deg, #FF6B00, #FF3D00);
            color: white;
            font-weight: 300;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(255,111,0,0.2);
            transition: all 0.3s;
        }
        .btn-primary:hover, .btn-add:hover, .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(255,111,0,0.3);
        }
        .btn-secondary {
            background: #111827;
            color: white;
            border-radius: 12px;
            font-weight: 300;
        }
        .btn-secondary:hover {
            background: #333;
        }

        /* ===== SCROLLBAR ===== */
        main.main-content::-webkit-scrollbar {
            width: 10px;
        }
        main.main-content::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }
        main.main-content::-webkit-scrollbar-thumb:hover {
            background-color: rgba(0, 0, 0, 0.35);
        }
    </style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <img src="assets/image.png" alt="Logo">
      <span style="font-weight: 450;">CSM Borrowing</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
<?php if (isset($_SESSION['user_id'])): ?>

    <!-- ===== Role-specific nav items ===== -->
    <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'assistant'): ?>
        <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_inventory.php"><i class="bi bi-box-seam"></i> Inventory</a></li>
        <li class="nav-item"><a class="nav-link" href="transactions.php"><i class="bi bi-journal-text"></i> Transactions</a></li>
        <li class="nav-item"><a class="nav-link" href="penalties.php"><i class="bi bi-exclamation-circle"></i> Penalties</a></li>
        <li class="nav-item"><a class="nav-link" href="view_requests.php"><i class="bi bi-list-check"></i> Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="calendar.php"><i class="bi bi-calendar3"></i> Calendar</a></li>
    <?php endif; ?>

    <?php if ($_SESSION['role'] === 'student'): ?>
        <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="borrow_request.php"><i class="bi bi-pencil-square"></i> Borrow</a></li>
        <li class="nav-item"><a class="nav-link" href="request_tracker.php"><i class="bi bi-list-task"></i> Track</a></li>
        <li class="nav-item"><a class="nav-link" href="student_penalties.php"><i class="bi bi-exclamation-circle"></i> Penalties</a></li>
        <li class="nav-item"><a class="nav-link" href="calendar.php"><i class="bi bi-calendar3"></i> Calendar</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_inventory.php"><i class="bi bi-box-seam"></i> Inventory</a></li>
    <?php endif; ?>

    <?php if ($_SESSION['role'] === 'faculty'): ?>
        <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="view_requests.php"><i class="bi bi-check-circle"></i> Approvals</a></li>
        <li class="nav-item"><a class="nav-link" href="calendar.php"><i class="bi bi-calendar3"></i> Calendar</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_inventory.php"><i class="bi bi-box-seam"></i> Inventory</a></li>
    <?php endif; ?>

    <!-- ===== Right-side dropdown menu ===== -->
    <?php if ($_SESSION['role'] === 'admin'): ?>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i>
                System Administrator
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                <li><a class="dropdown-item" href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a></li>
                <li><a class="dropdown-item" href="reports.php"><i class="bi bi-bar-chart"></i> Reports</a></li>
                <li><a class="dropdown-item" href="notifications.php"><i class="bi bi-bell"></i> Notifications</a></li>
                <li><a class="dropdown-item" href="bulk_operations.php"><i class="bi bi-layers"></i> Bulk Operations</a></li>
                <li><a class="dropdown-item" href="activity_logs.php"><i class="bi bi-activity"></i> Activity Logs</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </li>
    <?php elseif ($_SESSION['role'] === 'assistant'): ?>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Assistant'); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </li>
    <?php else: ?>
        <!-- Student or Faculty -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User'); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </li>
    <?php endif; ?>

<?php else: ?>
    <li class="nav-item">
        <a class="nav-link text-white" href="index.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
    </li>
<?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<!-- ===== MAIN CONTENT START ===== -->
<main class="main-content">