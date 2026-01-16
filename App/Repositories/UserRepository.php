<?php

namespace Ycode\SmartWallet\Repositories;

use Ycode\SmartWallet\Core\Connection;
use Ycode\SmartWallet\Model\User;
use PDO;

class UserRepository
{
    private ?PDO $db=null;

    public function __construct()
    {
        $this->db = Connection::getConnection();    
    }

    public function findByEmail(string $email): ?User {
        $selectUser = $this->db->prepare("SELECT user_id, first_name, last_name, password FROM users WHERE email = ?");
        $selectUser->execute([$email]);
        $selectUser->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE , User::class, [null, null, null, null, null]);
        $user= $selectUser->fetch( );

        return $user ?: null;
    }

    public function create(User $user):void
    {
        $insertingUser = $this->db->prepare("INSERT INTO users (first_name, last_name, email, password)
                                            VALUES (?,?,?,?)");
        $insertingUser->execute([$user->getFname(),$user->getLname(), $user->getEmail(), $user->getPassword()]);
    }

}

?>