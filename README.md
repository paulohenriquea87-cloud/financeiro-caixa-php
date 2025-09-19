# 💰 Sistema Financeiro de Caixa em PHP

Sistema simples para gerenciar receitas, despesas e conferência de caixa diário com contagem de cédulas.

## Funcionalidades
- Registro de transações (receita e despesa)
- Controle de abertura e fechamento de caixa
- Contagem de cédulas/moedas (validação do saldo físico)
- Relatório de discrepâncias (quebra de caixa)

## Instalação
```bash
git clone git@github.com:SEU_USUARIO/financeiro-caixa-php.git
cd financeiro-caixa-php
composer install
```

## Executar exemplo (linha de comando)
```bash
php exemplo.php
```

## Executar versão web
```bash
composer start
```

Acesse: [http://localhost:8080](http://localhost:8080)

## Banco de dados
- SQLite salvo em `data/db.sqlite`
- Schema inicial: `migrations/schema.sql`
