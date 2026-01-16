<?php

namespace Ycode\SmartWallet\Controllers;

use Ycode\SmartWallet\Validators\LoginValidator;
use Ycode\SmartWallet\Validators\SignupValidator;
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

    public function getLogin()
    {
         require_once '../App/Views/auth/login.php';
    }

    public function getSignup()
    {
         require_once '../App/Views/auth/signup.php';
    }

    public function postSignup(): void
    {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                $userDTO= new user (
                    null,
                    null,
                    null,
                    $_POST['email'],
                    $_POST['password'],
                    null
                );
            }

        try {
            
            $validated = $this->signupValidator->validate($userDTO);

            if ($this->users->findByEmail($validated->getEmail())) {
                throw new Exception("Email already exists.");
            }

            $this->users->create($validated);
            
            header("Location: " . URLROOT . "/auth/login");
            exit;

        } catch (Exception $e) {
            
            echo $e->getMessage();
        }
    }

    public function postLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $userDTO= new user (
                null,
                null,
                null,
                $_POST['email'],
                $_POST['password'],
                null
            );

        }

        try {
            
            $credentials = $this->loginValidator->validate($userDTO);

            
            $user = $this->users->findByEmail($credentials->getEmail());

             
            if (!$user || !password_verify($credentials->getPassword(), $user->getPassword())) {
                throw new Exception("Invalid email or password.");
            }

            session_start();
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user->getId();
            $_SESSION['login_time']= time();

            header("Location: " . URLROOT . "/income");
            exit;

        } catch (Exception $e) {
            echo $e->getMessage();
        
    }
    }
    public function getlogout(): void
    {
        session_unset();
        session_destroy();
        header("Location: /smartwallet2.0/index.php");
        exit;
    }
}

