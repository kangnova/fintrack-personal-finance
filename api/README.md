# FinTrack — REST API Directory (Fase 2)

Direktori ini disiapkan sebagai placeholder untuk endpoint RESTful API
yang akan diaktifkan saat migrasi ke React + REST API (Fase 2).

## Rencana Endpoint API

```
GET    /api/wallets           → List semua wallet
POST   /api/wallets           → Buat wallet baru
GET    /api/wallets/{id}      → Detail satu wallet
PUT    /api/wallets/{id}      → Update wallet
DELETE /api/wallets/{id}      → Hapus wallet

GET    /api/transactions      → List transaksi (support ?period=monthly&wallet_id=1)
POST   /api/transactions      → Buat transaksi baru
GET    /api/transactions/{id} → Detail transaksi
PUT    /api/transactions/{id} → Update transaksi
DELETE /api/transactions/{id} → Hapus transaksi

GET    /api/categories        → List kategori
GET    /api/categories?type=income|expense

POST   /api/budget            → Simpan alokasi budget
GET    /api/budget?month=7&year=2026

GET    /api/reports/summary   → Dashboard summary
GET    /api/reports/period?period=monthly
```

## Cara Migrasi Controller (Fase 1 → Fase 2)

Cukup buat endpoint baru yang memanggil service yang SAMA:

```php
// api/wallets.php (contoh)
require_once '../config/app.php';
require_once '../app/services/WalletService.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$service = new WalletService();
$wallets = $service->getAll();

echo json_encode(['success' => true, 'data' => $wallets]);
```

Models & Services tidak perlu diubah sama sekali! ✅
