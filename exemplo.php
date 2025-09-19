<?php
require __DIR__ . '/vendor/autoload.php';

use App\Database;
use App\Models\Transaction;
use App\Models\CashCount;
use App\Models\CashRegister;
use App\Repositories\TransactionRepository;

$pdo = App\Database::getConnection(__DIR__.'/data/db.sqlite');
$schema = file_get_contents(__DIR__.'/migrations/schema.sql');
$pdo->exec($schema);

$txRepo = new TransactionRepository();
$tx1 = new Transaction('income', 150.00, 'venda', 'Venda de medicamentos');
$tx2 = new Transaction('expense', 30.00, 'fornecedor', 'Compra de suprimentos');
$tx3 = new Transaction('income', 200.00, 'venda', 'Venda à vista');
$txRepo->save($tx1);
$txRepo->save($tx2);
$txRepo->save($tx3);

$register = new CashRegister(100.00);
$cashCount = new CashCount();
$cashCount->setCount(200.0, 1);
$cashCount->setCount(100.0, 1);
$cashCount->setCount(50.0, 1);
$cashCount->setCount(20.0, 2);
$cashCount->setCount(10.0, 1);
$cashCount->setCount(2.0, 2);
$cashCount->setCount(1.0, 3);
$cashCount->setCount(0.5, 2);

$result = $register->close($cashCount);

echo "Saldo esperado: R$ " . number_format($result['expected'], 2, ',', '.') . PHP_EOL;
echo "Total contado: R$ " . number_format($result['counted'], 2, ',', '.') . PHP_EOL;
echo "Diferença (quebra): R$ " . number_format($result['discrepancy'], 2, ',', '.') . PHP_EOL;
