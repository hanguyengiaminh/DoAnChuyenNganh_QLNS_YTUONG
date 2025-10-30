<?php
include "inc/header.php";
check_login();

if ($_SESSION['role'] == 'employee') {
    $stmt = $pdo->prepare("SELECT * FROM contracts WHERE employee_id=?");
    $stmt->execute([$_SESSION['user_id']]);
    $contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $contracts = $pdo->query("SELECT c.*, e.full_name FROM contracts c LEFT JOIN employees e ON c.employee_id=e.id")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<h2>Danh sách hợp đồng</h2>
<table class="table table-bordered table-hover">
<thead>
<tr><th>ID</th><th>Nhân viên</th><th>Loại hợp đồng</th><th>Ngày bắt đầu</th><th>Ngày kết thúc</th></tr>
</thead>
<tbody>
<?php foreach($contracts as $c): ?>
<tr>
<td><?= $c['id'] ?></td>
<td><?= $c['full_name'] ?? '' ?></td>
<td><?= $c['type'] ?></td>
<td><?= $c['start_date'] ?></td>
<td><?= $c['end_date'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
