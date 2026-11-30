<?php

require 'models/ExpenseModel.php';

class ExpenseController {

  private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

 public function store(){

  $amount = $_POST[amount] ?? null
  $title = $_POST['expense-title'] ?? null;
  $date = $_POST['expense-date'] ?? null;
  $description = $_POST['expense-description'] ?? null;
  $category = $_POST['category'] ?? null;

         // Temporary IDs for testing
        $user_id = 1;
        $category_id = 1;


     $model = new ExpenseModel($this->db)
    // Ask the Model to insert the expense
        $model->addExpense(
            $user_id,
            $amount,
            $title,
            $date,
            $description,
            $category_id
        );
        header('Location: /Expense_Tracker/expenses');
        exit;

 }


}

