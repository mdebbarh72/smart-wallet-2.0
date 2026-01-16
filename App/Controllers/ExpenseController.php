<?php

namespace Ycode\SmartWallet\Controllers;

use Ycode\SmartWallet\Model\Expense;
use Ycode\SmartWallet\Repositories\ExpenseRepository;
use Ycode\SmartWallet\Validators\ExpenseValidator;
use Exception;

class ExpenseController
{
    private ExpenseRepository $expenses;
    private ExpenseValidator $expenseValidator;
    private ?int $userId = null; 
    private ?Expense $expenseDTO = null;

    public function __construct()
    {
        $this->expenses = new ExpenseRepository;
        $this->expenseValidator = new ExpenseValidator;

        $this->userId = $_SESSION['user_id'] ?? null;

        if($_SERVER['REQUEST_METHOD']==='POST')
        {
            $this->expenseDTO= new Expense(
                $this->userId,
                isset($_POST['amount'])? (float) $_POST['amount']: 0,
                isset($_POST['category_id'])? (int) $_POST['category_id'] : null,
                null,
                isset($_POST['description']) ? $_POST['description'] : null,
                $id = isset($_POST['id']) ? (int)$_POST['id'] : null,
                null,
                isset($_POST['income_date']) ? $_POST['income_date'] : null,
                null
            ); 
        }
    }

    public function getIndex()
    {
        require_once '../App/Views/expense.php';
    }

    public function addExpense(Expense $expense)
    {
        try{
            $validatedExpense= $this->expenseValidator->validate($expense);

            $this->expenses->addExpense($validatedExpense);
            header("Location: /smartwallet2.0/public/expenses.php");
            exit();
        }catch( Exception $e)
        {
            throw new Exception("controller failed to add expense".$e->getMessage());
        }
    }

    public function modifyExpense(Expense $expense)
    {
        try{
            $validatedExpense= $this->expenseValidator->validate($expense);

            $this->expenses->modifyExpense($validatedExpense);
            header("Location: /smartwallet2.0/public/expenses.php"); 
            exit();
        } catch(Exception $e)
        {
            throw new Exception("controller failed to modify expense: ".$e->getMessage());
        }
    }

    public function deleteExpense(int $expense_id, int $user_id)
    {
        $this->expenses->deleteExpense($expense_id, $user_id);
        header("Location: /smartwallet2.0/public/expenses.php");
        exit();
    }

    public function allExpenses(int $user_id): ?array
    {
        $allExpenses= $this->expenses->allExpenses($user_id);
        return $allExpenses;
    }

    public function getById(int $user_id, int $expense_id):? Expense
    {
        $expense= $this->expenses->getById($expense_id, $user_id);
        return $expense;
    }

    public function getByCategoryId(int $user_id, int $category_id) : ?array
    {
        $category_expenses= $this->expenses->getByCategoryId($user_id, $category_id);
        return $category_expenses;
    }

    public function getByCategoryName(int $user_id, string $category_name) : ?array
    {
        $category_expenses= $this->expenses->getByCategoryName($user_id, $category_name);
        return $category_expenses;
    }
}

?>