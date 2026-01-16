<?php 

namespace Ycode\SmartWallet\Model;

class User {

    private ?int $user_id = null;
    private ?string $fname = null;
    private ?string $lname = null; 
    private ?string $email = null;
    private ?string $password = null;
    private ?string $confirm_password = null;

    public function __construct(?int $id=null, ?string $fname=null, ?string $lname=null, ?string $email=null, ?string $password=null, ?string $confirm_password=null)
    {
        $this->user_id= $id;
        $this->fname= $fname;
        $this->lname= $lname;
        $this->email= $email;
        $this->password= $password;
        $this->confirm_password= $confirm_password;
    }

    public function getId(): ?int { return $this->user_id; }
    public function getFname(): ?string { return $this->fname; }
    public function getLname(): ?string { return $this->lname; }
    public function getEmail(): ?string { return $this->email; }
    public function getPassword(): ?string { return $this->password; }
    public function getConfirmPassword(): ?string { return $this->confirm_password; }

    public function setId(?int $id) { $this->user_id= $id; }
    public function setFname(?string $fname) { $this->fname= $fname; }
    public function setLname(?string $lname) { $this->lname= $lname; }
    public function setEmail(?string $email) { $this->email= $email; }
    public function setPassword(?string $password) { $this->password= $password; }
    public function setConfirmPassword(?string $confirm_password) { $this->confirm_password = $confirm_password; }

}

?>