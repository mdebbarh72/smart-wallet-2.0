<?php

namespace Ycode\SmartWallet\Controllers;

use Ycode\SmartWallet\Model\Income;
use Ycode\SmartWallet\Repositories\IncomeRepository;
use Ycode\SmartWallet\Validators\IncomeValidator;
use Exception;

class IncomeController
{
    private IncomeRepository $incomes;
    private IncomeValidator $incomeValidator;
    private ?int $userId = null; 
    private ?Income $incomeDTO = null;

    public function __construct()
    {
        $this->incomes = new IncomeRepository;
        $this->incomeValidator= new IncomeValidator;
        
        $this->userId = $_SESSION['user_id'] ?? null;

        if($_SERVER['REQUEST_METHOD']==='POST')
        {
            $this->incomeDTO= new Income(
                $this->userId,
                isset($_POST['amount'])? (float) $_POST['amount']: 0,
                $id = isset($_POST['id']) ? (int)$_POST['id'] : null,
                isset($_POST['description']) ? $_POST['description'] : null,
                isset($_POST['income_date']) ? $_POST['income_date'] : null,
                null,
                null
            ); 
        }


    }
    

    public function getIndex()
    {
        require_once '../App/Views/income.php';
    }

    public function postAdd()
    {
        
        try{
            $validatedIncome= $this->incomeValidator->validate($this->incomeDTO);

            $this->incomes->addIncome($validatedIncome);
            
        } catch(Exception $e)
        {
            throw new Exception("failed to add income:".$e->getMessage());
        }

        header("Location: " . URLROOT . "/income");
    }

    public function postModify()
    {
        try{
            $validatedIncome= $this->incomeValidator->validate($this->incomeDTO);

            $this->incomes->modifyIncome($validatedIncome);
            
        } catch(Exception $e)
        {
            throw new Exception("failed to modify income: ".$e->getMessage());
        }

        header("Location: " . URLROOT . "/income");
    }

    public function postDelete()
    {
        $this->incomes->deleteIncome($this->incomeDTO->getId(), $this->userId);

        header("Location: " . URLROOT . "/income");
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