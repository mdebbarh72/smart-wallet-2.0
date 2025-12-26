<?php

namespace Ycode\SmartWallet\services;

use Ycode\SmartWallet\validators\LoginValidator;
use Ycode\SmartWallet\validators\SignupValidator;
use Ycode\SmartWallet\Repositories\UserRepository;
use Ycode\SmartWallet\Model\User;
use Exception;

class AuthController
{
    private UserRepository $users;
    private SignupValidator $signupValidator;
    private LoginValidator $loginValidator;

    public function __construct()
    {
        $this->users = new UserRepository();
        $this->signupValidator = new SignupValidator();
        $this->loginValidator = new LoginValidator();
    }

    public function signup(User $data): void
    {
        try {
            
            $validated = $this->signupValidator->validate($data);

            if ($this->users->findByEmail($validated->getEmail())) {
                throw new Exception("Email already exists.");
            }

            $this->users->create($validated);
            
            header("Location: /smartwallet2.0/public/login.php");
            exit;

        } catch (Exception $e) {
            
            echo $e->getMessage();
        }
    }

    public function login(User $data): void
    {
        try {
            
            $credentials = $this->loginValidator->validate($data);

            
            $user = $this->users->findByEmail($credentials->getEmail());

             
            if (!$user || !password_verify($credentials->getPassword(), $user->getPassword())) {
                throw new Exception("Invalid email or password.");
            }

            
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['login_time']= time();

            
            header("Location: /smartwallet2.0/public/incomes.php");
            exit;

        } catch (Exception $e) {
            echo $e->getMessage();
        
    }
    }
    public function logout(): void
    {
        session_unset();
        session_destroy();
        header("Location: /smartwallet2.0/index.php");
        exit;
    }
}

