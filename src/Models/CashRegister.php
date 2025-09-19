<?php
namespace App\Models;

use App\Repositories\TransactionRepository;
use App\Database;
use PDO;

class CashRegister
{
    public ?int $id = null;
    public string $openedAt;
    public ?string $closedAt = null;
    public float $startingAmount;
    private TransactionRepository $txRepo;
    private PDO $pdo;

    public function __construct(float $startingAmount = 0.0)
    {
        $this->startingAmount = $startingAmount;
        $this->openedAt = date('c');
        $this->txRepo = new TransactionRepository();
        $this->pdo = Database::getConnection();
    }

    public function expectedAmount(string $from = null, string $to = null): float
    {
        $from = $from ?? $this->openedAt;
        $to = $to ?? date('c');
        $income = $this->txRepo->sumByTypeBetween('income', $from, $to);
        $expense = $this->txRepo->sumByTypeBetween('expense', $from, $to);
        return round($this->startingAmount + $income - $expense, 2);
    }

    public function close(CashCount $count): array
    {
        $this->closedAt = date('c');
        $expected = $this->expectedAmount($this->openedAt, $this->closedAt);
        $counted = $count->total();
        $discrepancy = round($counted - $expected, 2);

        $stmt = $this->pdo->prepare("INSERT INTO cash_registers (opened_at, closed_at, starting_amount, expected_amount, counted_amount, discrepancy) VALUES (:opened, :closed, :start, :expected, :counted, :discrepancy)");
        $stmt->execute([
            ':opened' => $this->openedAt,
            ':closed' => $this->closedAt,
            ':start' => $this->startingAmount,
            ':expected' => $expected,
            ':counted' => $counted,
            ':discrepancy' => $discrepancy
        ]);
        $this->id = (int)$this->pdo->lastInsertId();

        return [
            'expected' => $expected,
            'counted' => $counted,
            'discrepancy' => $discrepancy
        ];
    }
}
