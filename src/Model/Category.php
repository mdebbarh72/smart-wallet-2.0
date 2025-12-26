<?php

namespace Ycode\SmartWallet\Model;

class Category
{
    private ?int $category_id = null;
    private ?string $category_name = null;

    public function __construct(?int $id, ?string $name)
    {
        $this->category_id = $id;
        $this->category_name = $name;
    }

    public function getId(): ?int { return $this->category_id; }
    public function getName(): ?string { return $this->category_name; }

    public function setId(int $id) { $this->category_id = $id; }
    public function setName(string $name) { $this->category_name = $name; }
}


?>