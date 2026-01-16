<?php

namespace Ycode\SmartWallet\Validators;

use DateTimeImmutable;
use Exception;
use PDOException;
use Ycode\SmartWallet\Model\Expense;

class ExpenseValidator
{
    public function validate(Expense $expense): Expense
    {
        try{
            if(empty($expense->getAmount())) { throw new Exception("The amount field is required."); }
            if(empty($expense->getDescription())) { throw new Exception("The description field is required."); }
            if(empty($expense->getCreatedAt())) { throw new Exception("The date field is required."); }
            if(empty($expense->getCategoryId())) { throw new Exception("The category field is required."); }

            if($expense->getAmount()<=0) { throw new Exception("invalid expense amount.");}
            $today = new DateTimeImmutable('today');
            $date= DateTimeImmutable::createFromFormat('Y-m-d', $expense->getCreatedAt());
            if($date > $today){ throw new Exception("the date is not valid"); }
        }
        catch( Exception $e)
        {
            throw new Exception("failed to validate expense".$e);
        }

        return $expense;
    }
}

?>