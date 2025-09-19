-- SQLite schema
CREATE TABLE IF NOT EXISTS transactions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  type TEXT NOT NULL,
  amount REAL NOT NULL,
  category TEXT,
  description TEXT,
  created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS cash_registers (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  opened_at TEXT NOT NULL,
  closed_at TEXT,
  starting_amount REAL NOT NULL,
  expected_amount REAL,
  counted_amount REAL,
  discrepancy REAL
);

CREATE TABLE IF NOT EXISTS cash_register_transactions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  register_id INTEGER NOT NULL,
  transaction_id INTEGER NOT NULL,
  FOREIGN KEY(register_id) REFERENCES cash_registers(id),
  FOREIGN KEY(transaction_id) REFERENCES transactions(id)
);
