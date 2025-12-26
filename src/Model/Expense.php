<?php

namespace Ycode\SmartWallet\Model;

use Ycode\SmartWallet\Model\User;
use Ycode\SmartWallet\Model\Category;

class Expense 
{
    private int $user_id;
    private float $amount;
    private int $categoryId;
    private ?string $description = null;
    private ?int $expense_id = null;
    private ?User $user = null;
    private ?string $created_at = null;
    private ?string $updated_at = null;
    private ?Category $category = null;

    public function __construct(int $userId, float $amount, int $categoryId, ?Category $category, string $description, int $id, User $user, \DateTimeImmutable $createdAt)
    {
        $this->categoryId = $categoryId;
        $this->category = $category;  
    }

    public function getCategoryId(): int { return $this->categoryId; }
    public function getCategory(): ?Category { return $this->category; }

    public function setCategoryId(int $categoryId) { $this->categoryId = $categoryId; }
    public function setCategory(Category $category) { $this->category = $category; }

}


?>