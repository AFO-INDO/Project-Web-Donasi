# Requirements Document

## Introduction

Sistem Informasi Galang Bantuan Padang (SIGAP) adalah platform web donasi yang memungkinkan penggalangan dana untuk membantu masyarakat Padang. Sistem ini mencakup manajemen donatur, kategori bantuan, kampanye donasi, pencatatan transaksi, dan pelaporan yang komprehensif.

## Glossary

- **SIGAP**: Sistem Informasi Galang Bantuan Padang
- **Admin**: Pengguna dengan akses penuh untuk mengelola seluruh sistem
- **Donatur**: Pengguna yang memberikan donasi
- **Penerima_Bantuan**: Individu atau kelompok yang menerima bantuan dari donasi
- **Kampanye**: Program penggalangan dana dengan target dan durasi tertentu
- **Kategori_Bantuan**: Klasifikasi jenis bantuan (bencana alam, pendidikan, kesehatan, dll)
- **Transaksi_Donasi**: Catatan pembayaran donasi dari donatur
- **Penyaluran**: Proses distribusi dana donasi kepada penerima bantuan

## Requirements

### Requirement 1: Manajemen User dan Autentikasi

**User Story:** As an admin, I want to manage user accounts and roles, so that I can control access to the system.

#### Acceptance Criteria

1. THE System SHALL support three user roles: Admin, Donatur, and Penerima_Bantuan
2. WHEN a user registers, THE System SHALL validate email uniqueness and password strength
3. WHEN a user logs in with valid credentials, THE System SHALL create an authenticated session
4. IF a user provides invalid credentials, THEN THE System SHALL display an error message and deny access
5. WHEN an admin creates a new user, THE System SHALL assign the specified role to that user
6. THE System SHALL store passwords using secure hashing algorithm (bcrypt)

### Requirement 2: Manajemen Kategori Bantuan

**User Story:** As an admin, I want to manage donation categories, so that donations can be organized by type of assistance.

#### Acceptance Criteria

1. THE System SHALL allow admin to create, read, update, and delete kategori bantuan
2. WHEN a kategori is created, THE System SHALL require nama_kategori and deskripsi fields
3. THE System SHALL display all active kategori bantuan to donatur
4. IF a kategori has associated kampanye, THEN THE System SHALL prevent deletion and show warning

### Requirement 3: Manajemen Kampanye Donasi

**User Story:** As an admin, I want to create and manage donation campaigns, so that funds can be raised for specific causes.

#### Acceptance Criteria

1. THE System SHALL allow admin to create kampanye with judul, deskripsi, target_dana, tanggal_mulai, tanggal_selesai, and kategori_id
2. WHEN a kampanye is created, THE System SHALL set status to 'aktif' by default
3. THE System SHALL calculate and display progress_donasi as percentage of target_dana
4. WHEN tanggal_selesai is reached, THE System SHALL automatically update status to 'selesai'
5. THE System SHALL display all active kampanye on public homepage
6. WHEN viewing kampanye detail, THE System SHALL show total donations collected and donor count

### Requirement 4: Proses Donasi

**User Story:** As a donatur, I want to make donations to campaigns, so that I can contribute to helping others.

#### Acceptance Criteria

1. WHEN a donatur selects a kampanye, THE System SHALL display donation form with jumlah_donasi field
2. THE System SHALL validate that jumlah_donasi is a positive number greater than minimum amount (Rp 10.000)
3. WHEN a donation is submitted, THE System SHALL create transaksi_donasi record with status 'pending'
4. THE System SHALL generate unique kode_transaksi for each donation
5. WHEN payment is confirmed, THE System SHALL update transaksi status to 'berhasil' and update kampanye total
6. IF payment fails or expires, THEN THE System SHALL update transaksi status to 'gagal'
7. THE System SHALL send email notification to donatur upon successful donation

### Requirement 5: Manajemen Penerima Bantuan

**User Story:** As an admin, I want to manage beneficiary data, so that donations can be distributed to verified recipients.

#### Acceptance Criteria

1. THE System SHALL allow admin to register penerima_bantuan with nama, alamat, no_telepon, and kebutuhan
2. WHEN registering penerima, THE System SHALL validate required fields are not empty
3. THE System SHALL allow admin to verify penerima_bantuan status
4. THE System SHALL track total bantuan received by each penerima

### Requirement 6: Penyaluran Bantuan

**User Story:** As an admin, I want to record fund distributions, so that donation usage can be tracked transparently.

#### Acceptance Criteria

1. THE System SHALL allow admin to create penyaluran record linking kampanye to penerima_bantuan
2. WHEN creating penyaluran, THE System SHALL require jumlah_disalurkan, tanggal_penyaluran, and bukti_penyaluran
3. THE System SHALL validate that jumlah_disalurkan does not exceed available kampanye funds
4. THE System SHALL update kampanye dana_tersalurkan after successful penyaluran
5. THE System SHALL display penyaluran history on kampanye detail page

### Requirement 7: Dashboard dan Laporan

**User Story:** As an admin, I want to view reports and statistics, so that I can monitor donation activities.

#### Acceptance Criteria

1. THE System SHALL display dashboard with total donasi, total kampanye aktif, total donatur, and total penyaluran
2. THE System SHALL generate laporan donasi filtered by date range and kategori
3. THE System SHALL generate laporan penyaluran with details of fund distribution
4. THE System SHALL export reports in PDF format
5. WHEN viewing dashboard, THE System SHALL show recent transactions and top campaigns

### Requirement 8: Riwayat Donasi Donatur

**User Story:** As a donatur, I want to view my donation history, so that I can track my contributions.

#### Acceptance Criteria

1. WHEN a donatur logs in, THE System SHALL display their donation history
2. THE System SHALL show transaksi details including kampanye name, jumlah, tanggal, and status
3. THE System SHALL allow donatur to download donation receipt for successful transactions
4. THE System SHALL calculate and display total donations made by donatur
