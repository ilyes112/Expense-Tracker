<?php
declare(strict_types=1);

class Expense{

private $pdo;

 public function __construct($pdo_connection) {
        $this->pdo = $pdo_connection;
    }

  public function addExpense($user_id, $amount, $title, $date, $description, $category_id) {
      $stmt = $this->pdo->prepare(
          "INSERT INTO expenses
          (user_id, amount, title, expense_date, description, category_id)
          VALUES (?, ?, ?, ?, ?, ?)"
       );
      return $stmt->execute([
         $user_id,
         $amount,
         $title,
         $date,
         $description,
         $category_id
       ]);
    }

}
