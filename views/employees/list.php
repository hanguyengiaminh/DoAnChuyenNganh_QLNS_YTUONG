<?php include '../views/layout/header.php'; ?>

<h2>Danh sách nhân viên</h2>
<a href="index.php?controller=employee&action=create">+ Thêm mới</a>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Mã NV</th>
        <th>Họ tên</th>
        <th>Phòng ban</th>
        <th>Chức vụ</th>
        <th>Email</th>
        <th>Hành động</th>
    </tr>
    <?php foreach($employees as $row): ?>
    <tr>
        <td><?= $row['employee_code'] ?></td>
        <td><?= $row['full_name'] ?></td>
        <td><?= $row['department'] ?></td>
        <td><?= $row['position'] ?></td>
        <td><?= $row['email'] ?></td>
        <td>
            <a href="index.php?controller=employee&action=edit&id=<?= $row['id'] ?>">Sửa</a> |
            <a href="index.php?controller=employee&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Xóa nhân viên này?')">Xóa</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include '../views/layout/footer.php'; ?>
