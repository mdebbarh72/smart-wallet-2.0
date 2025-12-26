<?php

namespace Ycode\SmartWallet\Repositories;

use Ycode\SmartWallet\Core\Connection;
use Ycode\SmartWallet\Model\Income;
use PDO;
use PDOException;
use RuntimeException;

class IncomeRepository
{
    private ?PDO $db = null;

    public function __construct()
    {
        $this->db = Connection::getConnection();    
    }

    public function addIncome(Income $income):void
    {
        try{
            $insertingIncome= $this->db->prepare("INSERT INTO incomes(amount, description, created_at, user_id) VALUES (?,?,?,?)");
            $insertingIncome->execute([
                $income->getAmount(),
                $income->getDescription(),
                $income->getCreatedAt(),
                $income->getUserId(),
            ]);
        }catch( PDOException $e)
        {
            throw new RuntimeException("failed to add income", 0, $e);
        }
    }

    public function allIncomes(int $user_id): ?array
    {
        try{
            $selectingALLIncomes= $this->db->prepare("SELECT * FROM incomes WHERE user_id = ?");
            $selectingALLIncomes->execute([$user_id]);
            $allIncome= $selectingALLIncomes->fetchALL(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Income::class, [$user_id, 0, null, null, null, null, null]);
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to get incomes data", 0, $e);
        }

        return $allIncome ?: null;
    }

    public function modifyIncome(Income $income)
    {
        try{
            $modifyIncome= $this->db->prepare("UPDATE incomes
                                                SET
                                                amount=?,
                                                description=?
                                                WHERE user_id=? AND income_id=?");
            $modifyIncome->execute([$income->getAmount(),
                                    $income->getDescription(),
                                    $income->getUserId(),
                                    $income->getId()]);
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to modify income data", 0, $e);
        }
    }

    public function deleteIncome(int $income_id, int $user_id)
    {
        try{
            $deletingquery= $this->db->prepare("DELETE FROM incomes WHERE user_id =? AND income_id=?");
            $deletingquery->execute([$user_id, $income_id]);
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to delete income", 0, $e);
        }
    }

    public function getById (int $income_id, int $user_id): ?Income
    {
        try{
            $selectingIncome= $this->db->prepare("SELECT * FROM Incomes WHERE user_id = ? AND income_id=?");
            $selectingIncome->execute([$user_id, $income_id]);
            $selectingIncome-> setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Income::class, []);
            $income= $selectingIncome->fetch();
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to get income²", 0, $e);
        }
        return $income ?: null;
    }

    
}

?>