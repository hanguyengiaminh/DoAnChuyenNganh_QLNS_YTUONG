<?php
require_once '../config/db.php';

class Employee {
    private $conn;
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function getAll() {
        $sql = "SELECT e.*, d.name AS department, p.title AS position
                FROM employees e
                LEFT JOIN departments d ON e.department_id = d.id
                LEFT JOIN positions p ON e.position_id = p.id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM employees WHERE id = $id";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    public function create($data) {
        $sql = "INSERT INTO employees (employee_code, full_name, dob, gender, address, phone, email, join_date, department_id, position_id)
                VALUES ('{$data['employee_code']}', '{$data['full_name']}', '{$data['dob']}', '{$data['gender']}', '{$data['address']}', 
                        '{$data['phone']}', '{$data['email']}', '{$data['join_date']}', '{$data['department_id']}', '{$data['position_id']}')";
        return $this->conn->query($sql);
    }

    public function update($id, $data) {
        $sql = "UPDATE employees SET
                    full_name='{$data['full_name']}',
                    address='{$data['address']}',
                    phone='{$data['phone']}',
                    email='{$data['email']}',
                    department_id='{$data['department_id']}',
                    position_id='{$data['position_id']}'
                WHERE id=$id";
        return $this->conn->query($sql);
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM employees WHERE id=$id");
    }
}
?>
