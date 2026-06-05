# Design Document: SIGAP - Sistem Informasi Galang Bantuan Padang

## Overview

SIGAP adalah aplikasi web donasi berbasis CodeIgniter 4 yang memungkinkan penggalangan dana untuk membantu masyarakat Padang. Sistem ini menggunakan arsitektur MVC (Model-View-Controller) dengan MySQL sebagai database backend.

## Architecture

```mermaid
graph TB
    subgraph "Presentation Layer"
        V[Views - PHP Templates]
        A[Assets - CSS/JS]
    end
    
    subgraph "Application Layer"
        C[Controllers]
        F[Filters - Auth/Role]
        L[Libraries]
    end
    
    subgraph "Data Layer"
        M[Models]
        DB[(MySQL Database)]
    end
    
    V --> C
    C --> F
    C --> M
    M --> DB
    A --> V
    L --> C
```

### System Architecture

```mermaid
graph LR
    subgraph "Client"
        Browser[Web Browser]
    end
    
    subgraph "Server"
        CI4[CodeIgniter 4]
        subgraph "Controllers"
            AuthC[AuthController]
            KategoriC[KategoriController]
            KampanyeC[KampanyeController]
            DonasiC[DonasiController]
            PenerimaC[PenerimaController]
            PenyaluranC[PenyaluranController]
            DashboardC[DashboardController]
        end
    end
    
    subgraph "Database"
        MySQL[(MySQL - webdonasi)]
    end
    
    Browser --> CI4
    CI4 --> MySQL
```

## Components and Interfaces

### Controllers

| Controller | Responsibility | Routes |
|------------|----------------|--------|
| AuthController | User authentication, registration, logout | /auth/* |
| DashboardController | Admin dashboard, statistics | /dashboard |
| KategoriController | CRUD kategori bantuan | /admin/kategori/* |
| KampanyeController | CRUD kampanye donasi | /kampanye/*, /admin/kampanye/* |
| DonasiController | Process donations, history | /donasi/*, /riwayat |
| PenerimaController | CRUD penerima bantuan | /admin/penerima/* |
| PenyaluranController | Fund distribution management | /admin/penyaluran/* |
| LaporanController | Generate reports | /admin/laporan/* |

### Models

| Model | Table | Relationships |
|-------|-------|---------------|
| UserModel | users | hasMany(TransaksiDonasi) |
| KategoriModel | kategori_bantuan | hasMany(Kampanye) |
| KampanyeModel | kampanye | belongsTo(Kategori), hasMany(TransaksiDonasi), hasMany(Penyaluran) |
| TransaksiDonasiModel | transaksi_donasi | belongsTo(User), belongsTo(Kampanye) |
| PenerimaBantuanModel | penerima_bantuan | hasMany(Penyaluran) |
| PenyaluranModel | penyaluran | belongsTo(Kampanye), belongsTo(PenerimaBantuan) |

### Filters (Middleware)

| Filter | Purpose |
|--------|---------|
| AuthFilter | Verify user is authenticated |
| AdminFilter | Verify user has admin role |
| DonaturFilter | Verify user has donatur role |

## Data Models

### Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ transaksi_donasi : makes
    kategori_bantuan ||--o{ kampanye : categorizes
    kampanye ||--o{ transaksi_donasi : receives
    kampanye ||--o{ penyaluran : distributes
    penerima_bantuan ||--o{ penyaluran : receives
    
    users {
        int id PK
        string nama
        string email UK
        string password
        enum role
        string no_telepon
        string alamat
        string foto
        datetime created_at
        datetime updated_at
    }
    
    kategori_bantuan {
        int id PK
        string nama_kategori
        text deskripsi
        string icon
        boolean is_active
        datetime created_at
        datetime updated_at
    }
    
    kampanye {
        int id PK
        int kategori_id FK
        string judul
        string slug UK
        text deskripsi
        decimal target_dana
        decimal dana_terkumpul
        decimal dana_tersalurkan
        date tanggal_mulai
        date tanggal_selesai
        string gambar
        enum status
        datetime created_at
        datetime updated_at
    }
    
    transaksi_donasi {
        int id PK
        string kode_transaksi UK
        int user_id FK
        int kampanye_id FK
        decimal jumlah_donasi
        string metode_pembayaran
        enum status
        string bukti_pembayaran
        text pesan
        boolean is_anonim
        datetime tanggal_donasi
        datetime created_at
        datetime updated_at
    }
    
    penerima_bantuan {
        int id PK
        string nama
        string nik UK
        string no_telepon
        text alamat
        text kebutuhan
        enum status_verifikasi
        decimal total_bantuan_diterima
        datetime created_at
        datetime updated_at
    }
    
    penyaluran {
        int id PK
        int kampanye_id FK
        int penerima_id FK
        decimal jumlah_disalurkan
        date tanggal_penyaluran
        text keterangan
        string bukti_penyaluran
        datetime created_at
        datetime updated_at
    }
```

### Table Specifications

#### 1. users
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | NOT NULL | Full name |
| email | VARCHAR(100) | NOT NULL, UNIQUE | Email address |
| password | VARCHAR(255) | NOT NULL | Bcrypt hashed password |
| role | ENUM('admin','donatur','penerima') | NOT NULL, DEFAULT 'donatur' | User role |
| no_telepon | VARCHAR(20) | NULL | Phone number |
| alamat | TEXT | NULL | Address |
| foto | VARCHAR(255) | NULL | Profile photo path |
| created_at | DATETIME | NULL | Record creation time |
| updated_at | DATETIME | NULL | Record update time |

#### 2. kategori_bantuan
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Primary key |
| nama_kategori | VARCHAR(100) | NOT NULL | Category name |
| deskripsi | TEXT | NULL | Category description |
| icon | VARCHAR(50) | NULL | Icon class name |
| is_active | TINYINT(1) | DEFAULT 1 | Active status |
| created_at | DATETIME | NULL | Record creation time |
| updated_at | DATETIME | NULL | Record update time |

#### 3. kampanye
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Primary key |
| kategori_id | INT | FK -> kategori_bantuan.id | Category reference |
| judul | VARCHAR(200) | NOT NULL | Campaign title |
| slug | VARCHAR(220) | NOT NULL, UNIQUE | URL-friendly slug |
| deskripsi | TEXT | NOT NULL | Campaign description |
| target_dana | DECIMAL(15,2) | NOT NULL | Funding target |
| dana_terkumpul | DECIMAL(15,2) | DEFAULT 0 | Collected funds |
| dana_tersalurkan | DECIMAL(15,2) | DEFAULT 0 | Distributed funds |
| tanggal_mulai | DATE | NOT NULL | Start date |
| tanggal_selesai | DATE | NOT NULL | End date |
| gambar | VARCHAR(255) | NULL | Campaign image path |
| status | ENUM('aktif','selesai','ditutup') | DEFAULT 'aktif' | Campaign status |
| created_at | DATETIME | NULL | Record creation time |
| updated_at | DATETIME | NULL | Record update time |

#### 4. transaksi_donasi
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Primary key |
| kode_transaksi | VARCHAR(50) | NOT NULL, UNIQUE | Transaction code |
| user_id | INT | FK -> users.id | Donor reference |
| kampanye_id | INT | FK -> kampanye.id | Campaign reference |
| jumlah_donasi | DECIMAL(15,2) | NOT NULL | Donation amount |
| metode_pembayaran | VARCHAR(50) | NOT NULL | Payment method |
| status | ENUM('pending','berhasil','gagal') | DEFAULT 'pending' | Transaction status |
| bukti_pembayaran | VARCHAR(255) | NULL | Payment proof path |
| pesan | TEXT | NULL | Donor message |
| is_anonim | TINYINT(1) | DEFAULT 0 | Anonymous donation flag |
| tanggal_donasi | DATETIME | NOT NULL | Donation timestamp |
| created_at | DATETIME | NULL | Record creation time |
| updated_at | DATETIME | NULL | Record update time |

#### 5. penerima_bantuan
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | NOT NULL | Beneficiary name |
| nik | VARCHAR(20) | NOT NULL, UNIQUE | National ID number |
| no_telepon | VARCHAR(20) | NULL | Phone number |
| alamat | TEXT | NOT NULL | Address |
| kebutuhan | TEXT | NULL | Needs description |
| status_verifikasi | ENUM('pending','terverifikasi','ditolak') | DEFAULT 'pending' | Verification status |
| total_bantuan_diterima | DECIMAL(15,2) | DEFAULT 0 | Total aid received |
| created_at | DATETIME | NULL | Record creation time |
| updated_at | DATETIME | NULL | Record update time |

#### 6. penyaluran
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Primary key |
| kampanye_id | INT | FK -> kampanye.id | Campaign reference |
| penerima_id | INT | FK -> penerima_bantuan.id | Beneficiary reference |
| jumlah_disalurkan | DECIMAL(15,2) | NOT NULL | Distributed amount |
| tanggal_penyaluran | DATE | NOT NULL | Distribution date |
| keterangan | TEXT | NULL | Notes |
| bukti_penyaluran | VARCHAR(255) | NULL | Distribution proof path |
| created_at | DATETIME | NULL | Record creation time |
| updated_at | DATETIME | NULL | Record update time |



## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: User Role Constraint
*For any* user record in the system, the role field SHALL only contain one of the three valid values: 'admin', 'donatur', or 'penerima'
**Validates: Requirements 1.1**

### Property 2: Password Security
*For any* user record, the stored password SHALL be a bcrypt hash (starting with '$2y$' or '$2a$') and SHALL NOT match the plaintext input
**Validates: Requirements 1.6**

### Property 3: Email Uniqueness
*For any* two distinct user records, their email addresses SHALL be different
**Validates: Requirements 1.2**

### Property 4: Required Field Validation
*For any* model with required fields (kategori_bantuan.nama_kategori, penerima_bantuan.nama/alamat, penyaluran.jumlah_disalurkan/tanggal_penyaluran), attempting to save a record with empty required fields SHALL fail validation
**Validates: Requirements 2.2, 5.2, 6.2**

### Property 5: Default Status Values
*For any* newly created kampanye, the status SHALL be 'aktif'. *For any* newly created transaksi_donasi, the status SHALL be 'pending'
**Validates: Requirements 3.2, 4.3**

### Property 6: Active Records Filter
*For any* query for public display, only records with is_active=1 (kategori) or status='aktif' (kampanye) SHALL be returned
**Validates: Requirements 2.3, 3.5**

### Property 7: Donation Amount Validation
*For any* transaksi_donasi, the jumlah_donasi SHALL be a positive number greater than or equal to 10000 (Rp 10.000)
**Validates: Requirements 4.2**

### Property 8: Transaction Code Uniqueness
*For any* two distinct transaksi_donasi records, their kode_transaksi SHALL be different
**Validates: Requirements 4.4**

### Property 9: Campaign Progress Calculation
*For any* kampanye, the progress percentage SHALL equal (dana_terkumpul / target_dana) * 100, rounded appropriately
**Validates: Requirements 3.3**

### Property 10: Donation Aggregation Consistency
*For any* kampanye, the dana_terkumpul SHALL equal the sum of jumlah_donasi from all transaksi_donasi with status='berhasil' for that kampanye
**Validates: Requirements 4.5, 3.6**

### Property 11: Distribution Amount Constraint
*For any* penyaluran record being created, the jumlah_disalurkan SHALL NOT exceed (kampanye.dana_terkumpul - kampanye.dana_tersalurkan)
**Validates: Requirements 6.3**

### Property 12: Distribution Aggregation Consistency
*For any* kampanye, the dana_tersalurkan SHALL equal the sum of jumlah_disalurkan from all penyaluran records for that kampanye
**Validates: Requirements 6.4**

### Property 13: Beneficiary Aid Tracking
*For any* penerima_bantuan, the total_bantuan_diterima SHALL equal the sum of jumlah_disalurkan from all penyaluran records for that penerima
**Validates: Requirements 5.4**

### Property 14: Referential Integrity on Delete
*For any* kategori_bantuan with associated kampanye records, deletion SHALL be prevented
**Validates: Requirements 2.4**

### Property 15: User Donation History Filter
*For any* donatur viewing their history, only transaksi_donasi records where user_id matches the logged-in user SHALL be returned
**Validates: Requirements 8.1, 8.2**

### Property 16: User Total Donation Calculation
*For any* donatur, the displayed total donations SHALL equal the sum of jumlah_donasi from all their transaksi_donasi with status='berhasil'
**Validates: Requirements 8.4**

## Error Handling

### Validation Errors
- Return validation error messages in Indonesian
- Display field-specific error messages near form inputs
- Log validation failures for debugging

### Database Errors
- Catch database exceptions and display user-friendly messages
- Log detailed error information for admin review
- Implement transaction rollback for multi-table operations

### Authentication Errors
- Display generic "Invalid credentials" message (avoid revealing which field is wrong)
- Implement rate limiting for login attempts
- Log failed login attempts with IP address

### File Upload Errors
- Validate file type and size before upload
- Display specific error messages for invalid files
- Clean up partial uploads on failure

## Testing Strategy

### Unit Tests
- Test model validation rules
- Test helper functions (slug generation, transaction code generation)
- Test calculation methods (progress percentage, totals)

### Integration Tests
- Test controller actions with database
- Test authentication flow
- Test donation process end-to-end

### Property-Based Tests
Using PHPUnit with data providers for property-based testing:
- Generate random valid/invalid data to test validation rules
- Test aggregation calculations with various data sets
- Test uniqueness constraints with multiple records

### Test Configuration
- Minimum 100 iterations per property test
- Use SQLite in-memory database for faster tests
- Tag format: **Feature: sigap-donation-system, Property {number}: {property_text}**
