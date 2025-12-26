<?php

namespace Ycode\SmartWallet\Repositories;

use Exception;
use Ycode\SmartWallet\Core\Connection;
use PDO;
use PDOException;
use RuntimeException;
use Ycode\SmartWallet\Model\Category;

class CategoryRepository
{
    private ?PDO $db=null;

    public function __construct()
    {
        $this->db= Connection::getConnection();
    }

    public function allCategories()
    {
        try{
            $selectingAllCategories = $this->db->prepare("SELECT * FROM categories");
            $selectingAllCategories->execute();
            $Categories= $selectingAllCategories->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Category::class, [null, null]);
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to fetch categories.", 0, $e);
        }

        return $Categories?: null;
    }

    public function findbyname(string $name): ?Category
    {
        try{
            $selectingCategorie = $this->db->prepare("SELECT * FROM categories WHERE category_name=?");
            $selectingCategorie->execute([$name]);
            $selectingCategorie->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Category::class, [null, null]);
            $Categorie= $selectingCategorie->fetch();
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to fetch categorie.", 0, $e);
        }
        
        return $Categorie ?: null;
    }

    public function findbyId(int $id): ?Category 
    {
        try{
            $selectingCategorie = $this->db->prepare("SELECT * FROM categories WHERE category_id=?");
            $selectingCategorie->execute([$id]);
            $selectingCategorie->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Category::class, [null, null]);
            $Categorie= $selectingCategorie->fetch();
        }catch(PDOException $e)
        {
            throw new RuntimeException("failed to fetch categorie.", 0, $e);
        }
        
        return $Categorie ?: null;
    }
}


?>