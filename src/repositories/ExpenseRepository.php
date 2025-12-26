<?php

namespace Ycode\SmartWallet\Repositories;

use Ycode\SmartWallet\Core\Connection;
use Ycode\SmartWallet\Model\Expense;
use PDO;
use PDOException;
use RuntimeException;
use Ycode\SmartWallet\Model\Income;

class ExpenseRepository 
{
    private ?PDO $db =null;

    public function __construct()
    {
        try
        {
            $this->db= Connection::getConnection();
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to connect to the database.", 0, $e);
        }
    }

    public function addExpense(Expense $expense):void
    {
        try{
            
            $insertingExpense = $this->db->prepare("INSERT INTO expenses (category_id,amount,description,created_at,user_id) VALUES (?,?,?,?,?)");
            $insertingExpense->execute([
                $expense->getCategoryId(),
                $expense->getAmount(),
                $expense->getDescription(),
                $expense->getCreatedAt(),
                $expense->getUserId()
            ]);
        }catch( PDOException $e)
        {
            throw new RuntimeException("failed to add expense",0,$e);
        }
    }

    public function allExpenses(int $user_id): ?array
    {
        try{
            $selectingALlExpenses= $this->db->prepare("SELECT * FROM expenses WHERE user_id = ?");
            $selectingALlExpenses->execute([$user_id]);
            

            $allExpense = $selectingALlExpenses->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Expense::class , 
                [$user_id, 0.0, 0, null, "", null, null, null, null]
            );

        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to get expense data", 0, $e);
        }
        return $allExpense ?: null;
    }

    public function modifyExpense(Expense $expense): void
    {
        try{
            
            $modifyExpense = $this->db->prepare("UPDATE expenses
                                                 SET
                                                 amount=?,
                                                 description=?,
                                                 category_id=?, 
                                                 created_at=?
                                                 WHERE user_id =? AND expense_id=?");
            $modifyExpense->execute([
                $expense->getAmount(),
                $expense->getDescription(),
                $expense->getCategoryId(),
                $expense->getCreatedAt(),
                $expense->getUserId(),
                $expense->getExpenseId()
            ]);
        }catch( PDOException $e)
        {
            throw new RuntimeException("failed to modify expense", 0, $e);
        }
    }

    public function deleteExpense(int $expense_id, int $user_id): void
    {
        try{
            $deletingExpense = $this->db->prepare("DELETE FROM expenses WHERE user_id=? AND expense_id =?");
            $deletingExpense->execute([$user_id, $expense_id]);
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to delete expense", 0, $e);
        }
    }

    public function getById(int $expense_id, int $user_id): ?Expense 
    {
        try{
            
            $selectingExpense= $this->db->prepare("SELECT * FROM expenses WHERE user_id = ? AND expense_id=?");
            $selectingExpense->execute([$user_id, $expense_id]);
            $selectingExpense->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Expense::class, 
                [$user_id, 0.0, 0, null, "", null, null, null, null]
            );
            $expense = $selectingExpense->fetch();
        } catch( PDOException $e)
        {
            throw new RuntimeException("failed to get expense", 0, $e);
        }

        return $expense ?: null;
    }

    public function getByCategoryName(int $user_id, string $category_name) : ?array
    {
        
        $selectingExpenses = $this->db->prepare("SELECT * FROM expenses WHERE user_id = ? AND category_id = (SELECT category_id FROM categories WHERE category_name= ?)");
        $selectingExpenses->execute([$user_id,$category_name]);
        
        
        $category_expenses = $selectingExpenses->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Expense::class, 
            [$user_id, 0.0, 0, null, "", null, null, null, null]
        );
        return $category_expenses ?: null;
    }

    public function getByCategoryId(int $user_id, int $category_id): ?array
    {
        $selectingExpenses = $this->db->prepare("SELECT * FROM expenses WHERE user_id = ? AND category_id = ?");
        $selectingExpenses->execute([$user_id,$category_id]);
        
        
        $category_expenses = $selectingExpenses->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Expense::class, 
            [$user_id, 0.0, 0, null, "", null, null, null, null]
        );
        return $category_expenses ?: null;
    }
}
?>