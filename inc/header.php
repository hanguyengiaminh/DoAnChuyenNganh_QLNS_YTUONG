<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "auth.php";
check_login();
$role = $_SESSION['role'];

function is_admin_or_hr() {
    global $role;
    return in_array($role, ['admin', 'hr']);
}

function is_employee() {
    global $role;
    return $role === 'employee';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
.sidebar {
    height: 100vh;
    background-color: #343a40;
    color: white;
    padding-top: 30px;
}
.sidebar a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 10px 20px;
    font-weight: 500;
}
.sidebar a:hover {
    background-color: #495057;
    border-radius: 5px;
}
.content { padding: 20px; }
.topbar {
    background-color: #f8f9fa;
    padding: 10px 20px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar flex-shrink-0">
        <h4 class="text-center mb-4">QLNS Cơ Khí</h4>

        <?php if(is_admin_or_hr()): ?>
            <a href="employees.php">Nhân viên</a>
            <a href="departments.php">Phòng ban</a>
            <a href="contracts.php">Hợp đồng</a>
            <a href="attendance.php">Chấm công</a>
            <a href="payrolls.php">Tiền lương</a>
            <a href="reports.php">Báo cáo</a>
            <a href="stats.php">Thống kê</a>
        <?php elseif(is_employee()): ?>
            <a href="employee_profile.php">Thông tin của tôi</a>
            <a href="attendance_employee.php">Chấm công</a>
            <a href="payroll_employee.php">Bảng lương</a>
        <?php endif; ?>

        <a href="logout.php">Đăng xuất</a>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">
        <div class="topbar">
            <span>Xin chào, <?= htmlspecialchars($_SESSION['username']) ?> (<?= $role ?>)</span>
        </div>
        <div class="content">
