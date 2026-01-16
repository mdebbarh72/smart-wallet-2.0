<?php

namespace Ycode\SmartWallet\Model;

use Ycode\SmartWallet\Model\User;
use Ycode\SmartWallet\Model\Category;

class Expense 
{
    private int $user_id;
    private float $amount;
    private int $category_id;
    private ?string $description = null;
    private ?int $expense_id = null;
    private ?User $user = null;
    private ?string $created_at = null;
    private ?string $updated_at = null;
    private ?Category $category = null;

    public function __construct(int $userId, float $amount, int $categoryId, ?Category $category, string $description, ?int $id, ?User $user, ?string $createdAt, ?string $updated_at)
    {
        $this->user_id = $userId;
        $this->amount = $amount;
        $this->description = $description;
        $this->expense_id = $id;
        $this->user = $user;
        $this->created_at = $createdAt;
        $this->updated_at = $updated_at;
        $this->category_id = $categoryId;
        $this->category = $category;  
    }

    public function getCategoryId(): int { return $this->category_id; }
    public function getCategory(): ?Category { return $this->category; }
    public function getUserId(): int { return $this->user_id; }
    public function getAmount(): float { return $this->amount; }
    public function getDescription(): ?string { return $this->description; }
    public function getExpenseId(): ?int { return $this->expense_id; }
    public function getUser(): ?User {  return $this->user; }
    public function getCreatedAt(): ?string { return $this->created_at; }
    public function getUpdatedAt(): ?string { return $this->updated_at; }

    public function setCategoryId(int $category_id): void { $this->category_id = $category_id; }
    public function setCategory(?Category $category):void { $this->category = $category; }
    public function setUserId(int $user_id): void { $this->user_id= $user_id; }
    public function setAmount(float $amount): void { $this->amount = $amount; }
    public function setDescription(?string $description): void { $this->description = $description; }
    public function setExpenseId(?int $expense_id): void { $this->expense_id = $expense_id; }
    public function setUser(?User $user): void { $this->user = $user; }
    public function setCreatedAt(?string $created_at): void { $this->created_at = $created_at; }
    public function setUpdatedAt(?string $updated_at): void { $this->updated_at = $updated_at; }
}


?>