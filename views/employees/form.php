<h2><?= isset($employee) ? 'Sửa nhân viên' : 'Thêm nhân viên' ?></h2>
<form method="POST">
    <label>Mã NV:</label><br>
    <input type="text" name="employee_code" value="<?= $employee['employee_code'] ?? '' ?>"><br>
    <label>Họ tên:</label><br>
    <input type="text" name="full_name" value="<?= $employee['full_name'] ?? '' ?>"><br>
    <label>Địa chỉ:</label><br>
    <input type="text" name="address" value="<?= $employee['address'] ?? '' ?>"><br>
    <label>Điện thoại:</label><br>
    <input type="text" name="phone" value="<?= $employee['phone'] ?? '' ?>"><br>
    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $employee['email'] ?? '' ?>"><br>
    <label>Phòng ban:</label><br>
    <input type="number" name="department_id" value="<?= $employee['department_id'] ?? '' ?>"><br>
    <label>Vị trí:</label><br>
    <input type="number" name="position_id" value="<?= $employee['position_id'] ?? '' ?>"><br>
    <button type="submit">Lưu</button>
</form>
