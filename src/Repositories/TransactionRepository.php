<?php
namespace App\Repositories;

use App\Database;
use App\Models\Transaction;
use PDO;

class TransactionRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function save(Transaction $t): Transaction
    {
        if ($t->id === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO transactions (type, amount, category, description, created_at) VALUES (:type, :amount, :category, :description, :created_at)"
            );
            $stmt->execute([
                ':type' => $t->type,
                ':amount' => $t->amount,
                ':category' => $t->category,
                ':description' => $t->description,
                ':created_at' => $t->createdAt
            ]);
            $t->id = (int)$this->pdo->lastInsertId();
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE transactions SET type = :type, amount = :amount, category = :category, description = :description WHERE id = :id"
            );
            $stmt->execute([
                ':type' => $t->type,
                ':amount' => $t->amount,
                ':category' => $t->category,
                ':description' => $t->description,
                ':id' => $t->id
            ]);
        }
        return $t;
    }

    public function findBetween(string $from, string $to): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE created_at BETWEEN :from AND :to ORDER BY created_at");
        $stmt->execute([':from' => $from, ':to' => $to]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(function($r){
            return new Transaction($r['type'], (float)$r['amount'], $r['category'], $r['description'], $r['created_at'], (int)$r['id']);
        }, $rows);
    }

    public function sumByTypeBetween(string $type, string $from, string $to): float
    {
        $stmt = $this->pdo->prepare("SELECT SUM(amount) as s FROM transactions WHERE type = :type AND created_at BETWEEN :from AND :to");
        $stmt->execute([':type'=>$type, ':from'=>$from, ':to'=>$to]);
        $s = $stmt->fetchColumn();
        return $s === null ? 0.0 : (float)$s;
    }
}
