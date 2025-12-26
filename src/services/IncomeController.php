<?php

namespace Ycode\SmartWallet\services;

use Ycode\SmartWallet\Model\Income;
use Ycode\SmartWallet\Repositories\IncomeRepository;
use Ycode\SmartWallet\validators\IncomeValidator;
use Exception;
use PDOException;

class IncomeController
{
    private IncomeRepository $incomes;
    private IncomeValidator $incomeValidator;

    public function __construct()
    {
        $this->incomes = new IncomeRepository;
        $this->incomeValidator= new IncomeValidator;
    }

    public function addIncome(Income $income)
    {
        try{
            $validatedIncome= $this->incomeValidator->validate($income);

            $this->incomes->addIncome($validatedIncome);
            header("Location: /smartwallet2.0/public/incomes.php"); 
            exit();
        } catch(Exception $e)
        {
            throw new Exception("failed to add income:".$e->getMessage());
        }
    }

    public function modifyIncome(Income $income)
    {
        try{
            $validatedIncome= $this->incomeValidator->validate($income);

            $this->incomes->modifyIncome($validatedIncome);
            header("Location: /smartwallet2.0/public/incomes.php"); 
            exit();
        } catch(Exception $e)
        {
            throw new Exception("failed to modify income: ".$e->getMessage());
        }
    }

    public function deleteIncome(int $income_id, int $user_id)
    {
        $this->incomes->deleteIncome($income_id, $user_id);
         header("Location: /smartwallet2.0/public/incomes.php"); 
         exit();
    }

    public function allIncomes(int $user_id) : ?array
    {
        $allIncomes= $this->incomes->allIncomes($user_id);

        return $allIncomes;
    }

    public function getById(int $user_id, int $income_id): ?Income
    {
        $income= $this->incomes->getById($income_id, $user_id);
        return $income;
    }
}


?>