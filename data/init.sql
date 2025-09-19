-- Criar tabela de receitas
CREATE TABLE IF NOT EXISTS receitas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    descricao TEXT NOT NULL,
    valor REAL NOT NULL,
    data DATE DEFAULT CURRENT_DATE
);

-- Criar tabela de despesas
CREATE TABLE IF NOT EXISTS despesas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    descricao TEXT NOT NULL,
    valor REAL NOT NULL,
    data DATE DEFAULT CURRENT_DATE
);

-- Criar tabela de caixa (controle diário de saldo e cédulas)
CREATE TABLE IF NOT EXISTS caixa (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data DATE DEFAULT CURRENT_DATE,
    saldo_inicial REAL DEFAULT 0,
    saldo_final REAL DEFAULT 0,
    cedulas_2 INTEGER DEFAULT 0,
    cedulas_5 INTEGER DEFAULT 0,
    cedulas_10 INTEGER DEFAULT 0,
    cedulas_20 INTEGER DEFAULT 0,
    cedulas_50 INTEGER DEFAULT 0,
    cedulas_100 INTEGER DEFAULT 0,
    observacao TEXT
);

-- Inserir saldo inicial zerado (se não existir)
INSERT INTO caixa (data, saldo_inicial, saldo_final)
SELECT CURRENT_DATE, 0, 0
WHERE NOT EXISTS (SELECT 1 FROM caixa WHERE data = CURRENT_DATE);
