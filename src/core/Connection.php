<?php

namespace Ycode\SmartWallet\Core;

use PDO;
use PDOException;
use RuntimeException;

// class Database{

//     private string $host = "localhost";
//     private string $dbname = "sm_oop";
//     private string $username = "root";
//     private string $password = "";
//     private string $charset = 'utf8mb4';
//     private ?PDO $pdo = null;

//     public function __construct()
//     {
//         $dsn= "mysql:host=$this->host;dbname=$this->dbname;charset=$this->charset";
//         $options = [
//             PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
//             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//             PDO::ATTR_EMULATE_PREPARES   => false,
//         ];

//         try 
//         {
//             $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
//         }catch(PDOException $e)
//         {
//             die("Connection failed:".$e->getMessage());
//         }
//     }

//     public function connect() { return $this->pdo; }
// }


class Connection
{
  private static ?PDO $instance = null;

  private function __construct() {}
  private function __clone() {}
  public function __wakeup() 
  {
    throw new \Exception("Cannot unserialize a singleton.");
  }

  public static function getConnection(): PDO
    {
        if (self::$instance === null) {

            $config = require __DIR__ . '/../../config/database.php';

            $dsn ="mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
             
            try{
                self::$instance = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                $options
            );
            } catch(PDOException $e)
              {
                  throw new RuntimeException
                  (
                     "Database connection failed",
                     0,
                     $e
                  );
              }
            
        }

        return self::$instance;
    }
}


?>