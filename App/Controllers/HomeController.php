<?php


namespace Ycode\SmartWallet\Controllers;

class HomeController
{
    public function getIndex(): void
    {

        require_once '../App/Views/index.php';
    }
}

?>