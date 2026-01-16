<?php

namespace Ycode\SmartWallet\Validators;

use DateTimeImmutable;
use Exception;
use Ycode\SmartWallet\Model\Income;


class IncomeValidator
{
    public function validate(Income $income): Income
    {
        try{
            if(empty($income->getAmount())) { throw new Exception("The amount field is required."); }
            if(empty($income->getDescription())) { throw new Exception("The description field is required."); }
            if(empty($income->getCreatedAt())) { throw new Exception("The date field is required."); }

            if($income->getAmount()<=0) { throw new Exception("invalid income amount.");}
            $today = new DateTimeImmutable('today');
            $date= DateTimeImmutable::createFromFormat('Y-m-d', $income->getCreatedAt());
            if($date > $today){ throw new Exception("the date is not valid"); }
        }catch(Exception $e)
        {
            throw new Exception("failed to validate income:".$e->getMessage());
        }
        return $income;
    }
}

?>