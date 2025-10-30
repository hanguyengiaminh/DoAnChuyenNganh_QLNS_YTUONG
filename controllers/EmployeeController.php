<?php
require_once '../models/Employee.php';

class EmployeeController {
    public function index() {
        $employeeModel = new Employee();
        $employees = $employeeModel->getAll();
        include '../views/employees/list.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $employeeModel = new Employee();
            $employeeModel->create($_POST);
            header("Location: index.php?controller=employee&action=index");
        } else {
            include '../views/employees/form.php';
        }
    }

    public function edit() {
        $employeeModel = new Employee();
        $id = $_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $employeeModel->update($id, $_POST);
            header("Location: index.php?controller=employee&action=index");
        } else {
            $employee = $employeeModel->getById($id);
            include '../views/employees/form.php';
        }
    }

    public function delete() {
        $employeeModel = new Employee();
        $employeeModel->delete($_GET['id']);
        header("Location: index.php?controller=employee&action=index");
    }
}
?>
