<?php 

namespace Ycode\SmartWallet\Model;

use Ycode\SmartWallet\Model\User;

class Income 
{  
    private int $user_id;
    private float $amount;
    private ?string $description = null;
    private ?int $income_id = null;
    private ?User $user = null;
    private ?string $created_at = null;
    private ?string $updated_at = null;
    
    
    
    public function __construct(int $userId, float $amount, ?int $id, ?string $description, ?string $createdAt, ?User $user, ?string $updated_at)
    {
        $this->user_id = $userId;
        $this->amount = $amount;
        $this->description = $description;
        $this->income_id = $id;
        $this->user = $user;
        $this->created_at = $createdAt;
        $this->updated_at = $updated_at;
    }

    public function getUserId(): int { return $this->user_id; }
    public function getAmount(): float { return $this->amount; }
    public function getDescription(): ?string { return $this->description; }
    public function getId(): ?int { return $this->income_id; }
    public function getUser(): ?User { return $this->user; }
    public function getCreatedAt(): ?string { return $this->created_at; }
    public function getUpdatedAt(): ?string { return $this->updated_at; }

    public function setUserId(int $userId) { $this->user_id= $userId; }
    public function setAmount(float $amount) { $this->amount = $amount; }
    public function setDescription(string $description) { $this->description = $description; }
    public function setId(int $id) { $this->income_id = $id; }
    public function setUser(User $user) { $this->user = $user; }
    public function setCreatedAt(string $createdAt) { $this->created_at = $createdAt;}
    public function setUpdatedAt(string $updated_at) { $this->updated_at = $updated_at;}

}



?>