<?php
require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use App\Repositories\TransactionRepository;
use App\Models\Transaction;

$app = AppFactory::create();

$app->get('/', function ($request, $response) {
    $response->getBody()->write("<h1>Sistema de Caixa</h1><p>Use /nova-receita ou /nova-despesa</p>");
    return $response;
});

$app->get('/nova-receita', function ($request, $response) {
    $repo = new TransactionRepository();
    $tx = new Transaction('income', 100.00, 'venda', 'Venda teste');
    $repo->save($tx);
    $response->getBody()->write("Receita de R$100 registrada!");
    return $response;
});

$app->get('/nova-despesa', function ($request, $response) {
    $repo = new TransactionRepository();
    $tx = new Transaction('expense', 50.00, 'compra', 'Compra teste');
    $repo->save($tx);
    $response->getBody()->write("Despesa de R$50 registrada!");
    return $response;
});

$app->run();
