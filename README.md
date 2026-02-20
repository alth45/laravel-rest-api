# Belajar REST API Laravel

REST API dibangun dengan Laravel + Sanctum.

## Base URL
```
http://127.0.0.1:8000/api/v1
```

## Authentication
API menggunakan Bearer Token. Tambahkan header berikut di setiap request:
```
Authorization: Bearer {token}
```

---

## Endpoints

### 🔐 Authentication

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | /register | ❌ | Register user baru |
| POST | /login | ❌ | Login dan dapat token |
| POST | /logout | ✅ | Logout |
| GET | /me | ✅ | Profile user |

**Register**
```json
POST /api/v1/register
{
  "name": "Budi Santoso",
  "email": "budi@gmail.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Login**
```json
POST /api/v1/login
{
  "email": "budi@gmail.com",
  "password": "password123"
}
```

---

### 📦 Products

| Method | Endpoint | Auth | Role | Deskripsi |
|--------|----------|------|------|-----------|
| GET | /products | ✅ | all | List semua produk |
| GET | /products/{id} | ✅ | all | Detail produk |
| POST | /products | ✅ | admin | Tambah produk |
| PUT | /products/{id} | ✅ | admin | Update produk |
| DELETE | /products/{id} | ✅ | admin | Hapus produk |

**Query Parameters (GET /products)**
| Param | Tipe | Deskripsi | Contoh |
|-------|------|-----------|--------|
| search | string | Cari by nama/deskripsi | ?search=laptop |
| min_price | integer | Filter harga minimum | ?min_price=1000000 |
| max_price | integer | Filter harga maksimum | ?max_price=5000000 |
| available | boolean | Filter stok tersedia | ?available=true |
| sort | string | Kolom sorting | ?sort=price |
| order | string | Arah sorting | ?order=asc |
| per_page | integer | Data per halaman | ?per_page=10 |
| page | integer | Halaman | ?page=1 |

**Tambah Produk**
```json
POST /api/v1/products
{
  "name": "Laptop Asus ROG",
  "description": "Laptop gaming",
  "price": 18000000,
  "stock": 10
}
```

---

### 🛒 Orders

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| GET | /orders | ✅ | List order milik user |
| GET | /orders/{id} | ✅ | Detail order |
| POST | /orders | ✅ | Buat order baru |
| PATCH | /orders/{id}/cancel | ✅ | Cancel order |

**Buat Order**
```json
POST /api/v1/orders
{
  "products": [
    { "product_id": 1, "quantity": 2 },
    { "product_id": 2, "quantity": 1 }
  ]
}
```

---

## Response Format

Semua response menggunakan format yang konsisten:

**Success**
```json
{
  "success": true,
  "message": "Pesan sukses",
  "data": {}
}
```

**Error**
```json
{
  "success": false,
  "message": "Pesan error",
  "data": null
}
```

**Validation Error**
```json
{
  "success": false,
  "message": "Validasi gagal",
  "data": {
    "field": ["pesan error"]
  }
}
```

---

## HTTP Status Codes

| Code | Deskripsi |
|------|-----------|
| 200 | OK |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthenticated |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Server Error |

---

## Default Accounts (Development)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@gmail.com | password123 |
| User | user@gmail.com | password123 |
