-- ============================================================
-- FinTrack — Database Seeders
-- Data awal: Kategori default income & expense
-- ============================================================

USE fintrack_db;

-- ------------------------------------------------------------
-- Kategori Pemasukan (Income)
-- ------------------------------------------------------------
INSERT INTO categories (name, type) VALUES
    ('Gaji / Salary',       'income'),
    ('Bonus',               'income'),
    ('Freelance',           'income'),
    ('Investasi',           'income'),
    ('Hadiah',              'income'),
    ('Lain-lain (Masuk)',   'income');

-- ------------------------------------------------------------
-- Kategori Pengeluaran (Expense)
-- ------------------------------------------------------------
INSERT INTO categories (name, type) VALUES
    ('Makan & Minum',       'expense'),
    ('Transportasi',        'expense'),
    ('Belanja & Kebutuhan', 'expense'),
    ('Tagihan & Utilitas',  'expense'),
    ('Kesehatan',           'expense'),
    ('Hiburan',             'expense'),
    ('Pendidikan',          'expense'),
    ('Cicilan / Hutang',    'expense'),
    ('Tabungan',            'expense'),
    ('Lain-lain (Keluar)',  'expense');

-- ------------------------------------------------------------
-- Wallet Awal (Contoh)
-- ------------------------------------------------------------
INSERT INTO wallets (name, balance) VALUES
    ('Dompet Tunai',      0.00),
    ('Rekening Utama',    0.00),
    ('Tabungan BCA',      0.00);
