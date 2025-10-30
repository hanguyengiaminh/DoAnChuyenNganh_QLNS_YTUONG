<?php include "inc/header.php"; ?>
<h2>Dashboard</h2>
<?php if($_SESSION['role'] == 'admin') { ?>
    <div class="alert alert-success">Bạn là Admin. Toàn quyền quản lý.</div>
<?php } elseif($_SESSION['role'] == 'hr') { ?>
    <div class="alert alert-info">Bạn là HR. Quản lý nhân viên và lương.</div>
<?php } else { ?>
    <div class="alert alert-warning">Bạn là nhân viên. Chỉ xem thông tin cá nhân.</div>
<?php } ?>
<?php include "inc/footer.php"; ?>
