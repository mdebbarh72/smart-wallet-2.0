<?php

namespace Ycode\SmartWallet\services;

use Ycode\SmartWallet\Model\Expense;
use Ycode\SmartWallet\Repositories\ExpenseRepository;
use Ycode\SmartWallet\validators\ExpenseValidator;
use Exception;
use PDOException;

class ExpenseController
{
    private ExpenseRepository $expenses;
    private ExpenseValidator $expenseValidator;

    public function __construct()
    {
        $this->expenses = new ExpenseRepository;
        $this->expenseValidator = new ExpenseValidator;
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