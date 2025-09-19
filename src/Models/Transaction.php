<?php
namespace App\Models;

class Transaction
{
    public ?int $id;
    public string $type; // 'income' or 'expense'
    public float $amount;
    public ?string $category;
    public ?string $description;
    public string $createdAt;

    public function __construct(
        string $type,
        float $amount,
        ?string $category = null,
        ?string $description = null,
        ?string $createdAt = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->type = $type;
        $this->amount = $amount;
        $this->category = $category;
        $this->description = $description;
        $this->createdAt = $createdAt ?? date('c');
    }
}
