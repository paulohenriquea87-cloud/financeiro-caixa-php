<?php
namespace App\Models;

class CashCount
{
    /** @var array denomination => count */
    public array $counts = [];

    public static function defaultDenominations(): array
    {
        return [200.0, 100.0, 50.0, 20.0, 10.0, 5.0, 2.0, 1.0, 0.5, 0.25, 0.10, 0.05, 0.01];
    }

    public function __construct(array $counts = [])
    {
        foreach (self::defaultDenominations() as $d) {
            $this->counts[(string)$d] = isset($counts[(string)$d]) ? (int)$counts[(string)$d] : 0;
        }
    }

    public function setCount(float $denomination, int $count): void
    {
        $this->counts[(string)$denomination] = $count;
    }

    public function total(): float
    {
        $sum = 0.0;
        foreach ($this->counts as $den => $count) {
            $sum += ((float)$den) * $count;
        }
        return round($sum, 2);
    }
}
