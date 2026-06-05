# Implementation Plan: SIGAP - Sistem Informasi Galang Bantuan Padang

## Overview

Implementasi sistem donasi SIGAP menggunakan CodeIgniter 4 dengan PHP. Tasks disusun secara incremental dimulai dari database migrations, models, kemudian controllers.

## Tasks

- [x] 1. Setup Database Migrations
  - [x] 1.1 Create migration for users table
    - Create migration file with columns: id, nama, email, password, role, no_telepon, alamat, foto, timestamps
    - Add UNIQUE constraint on email
    - Add ENUM for role ('admin', 'donatur', 'penerima')
    - _Requirements: 1.1, 1.2, 1.6_

  - [x] 1.2 Create migration for kategori_bantuan table
    - Create migration file with columns: id, nama_kategori, deskripsi, icon, is_active, timestamps
    - _Requirements: 2.1, 2.2_

  - [x] 1.3 Create migration for kampanye table
    - Create migration file with columns: id, kategori_id, judul, slug, deskripsi, target_dana, dana_terkumpul, dana_tersalurkan, tanggal_mulai, tanggal_selesai, gambar, status, timestamps
    - Add foreign key to kategori_bantuan
    - Add UNIQUE constraint on slug
    - _Requirements: 3.1, 3.2_

  - [x] 1.4 Create migration for transaksi_donasi table
    - Create migration file with columns: id, kode_transaksi, user_id, kampanye_id, jumlah_donasi, metode_pembayaran, status, bukti_pembayaran, pesan, is_anonim, tanggal_donasi, timestamps
    - Add foreign keys to users and kampanye
    - Add UNIQUE constraint on kode_transaksi
    - _Requirements: 4.3, 4.4_

  - [x] 1.5 Create migration for penerima_bantuan table
    - Create migration file with columns: id, nama, nik, no_telepon, alamat, kebutuhan, status_verifikasi, total_bantuan_diterima, timestamps
    - Add UNIQUE constraint on nik
    - _Requirements: 5.1, 5.2_

  - [x] 1.6 Create migration for penyaluran table
    - Create migration file with columns: id, kampanye_id, penerima_id, jumlah_disalurkan, tanggal_penyaluran, keterangan, bukti_penyaluran, timestamps
    - Add foreign keys to kampanye and penerima_bantuan
    - _Requirements: 6.1, 6.2_

- [x] 2. Create Database Seeders
  - [x] 2.1 Create UserSeeder with admin account
    - Create default admin user with hashed password
    - Create sample donatur accounts
    - _Requirements: 1.1, 1.6_

  - [x] 2.2 Create KategoriSeeder with sample categories
    - Create sample kategori bantuan (Bencana Alam, Pendidikan, Kesehatan, Sosial)
    - _Requirements: 2.1_

  - [x] 2.3 Create KampanyeSeeder with sample campaigns
    - Create sample active campaigns linked to categories
    - _Requirements: 3.1_

- [x] 3. Checkpoint - Run migrations and seeders
  - Run `php spark migrate` and `php spark db:seed`
  - Verify all tables created correctly
  - Ensure all tests pass, ask the user if questions arise

- [x] 4. Create Models
  - [x] 4.1 Create UserModel
    - Define table, primaryKey, allowedFields
    - Add validation rules for email uniqueness and required fields
    - Add password hashing in beforeInsert/beforeUpdate
    - _Requirements: 1.1, 1.2, 1.6_

  - [x] 4.2 Create KategoriModel
    - Define table, primaryKey, allowedFields
    - Add validation rules for required fields
    - Add method getActiveKategori()
    - _Requirements: 2.1, 2.2, 2.3_

  - [x] 4.3 Create KampanyeModel
    - Define table, primaryKey, allowedFields
    - Add validation rules
    - Add methods: getActiveKampanye(), getBySlug(), calculateProgress(), updateDanaTerkumpul()
    - _Requirements: 3.1, 3.2, 3.3, 3.5, 3.6_

  - [x] 4.4 Create TransaksiDonasiModel
    - Define table, primaryKey, allowedFields
    - Add validation rules for minimum amount
    - Add methods: generateKodeTransaksi(), getByUser(), getByKampanye()
    - _Requirements: 4.2, 4.3, 4.4, 4.5_

  - [x] 4.5 Create PenerimaBantuanModel
    - Define table, primaryKey, allowedFields
    - Add validation rules for required fields and NIK uniqueness
    - Add method updateTotalBantuan()
    - _Requirements: 5.1, 5.2, 5.3, 5.4_

  - [x] 4.6 Create PenyaluranModel
    - Define table, primaryKey, allowedFields
    - Add validation rules
    - Add methods: validateAmount(), getByKampanye(), getByPenerima()
    - _Requirements: 6.1, 6.2, 6.3, 6.4_

- [ ]* 4.7 Write property tests for models
  - **Property 3: Email Uniqueness**
  - **Property 4: Required Field Validation**
  - **Property 7: Donation Amount Validation**
  - **Property 8: Transaction Code Uniqueness**
  - **Validates: Requirements 1.2, 2.2, 4.2, 4.4, 5.2, 6.2**

- [x] 5. Checkpoint - Verify models
  - Test model CRUD operations manually
  - Ensure all tests pass, ask the user if questions arise

- [x] 6. Create Auth Filter and Controllers
  - [x] 6.1 Create AuthFilter for authentication check
    - Check if user is logged in via session
    - Redirect to login if not authenticated
    - _Requirements: 1.3, 1.4_

  - [x] 6.2 Create AdminFilter for admin role check
    - Verify user has admin role
    - Return 403 if not admin
    - _Requirements: 1.1_

  - [x] 6.3 Create AuthController
    - Implement login(), logout(), register() methods
    - Handle session management
    - _Requirements: 1.2, 1.3, 1.4_

- [x] 7. Create Admin Controllers
  - [x] 7.1 Create DashboardController
    - Display statistics: total donasi, kampanye aktif, donatur, penyaluran
    - Show recent transactions and top campaigns
    - _Requirements: 7.1, 7.5_

  - [x] 7.2 Create KategoriController
    - Implement CRUD operations for kategori bantuan
    - Add delete protection for kategori with kampanye
    - _Requirements: 2.1, 2.4_

  - [x] 7.3 Create KampanyeController (Admin)
    - Implement CRUD operations for kampanye
    - Handle image upload
    - Auto-generate slug from judul
    - _Requirements: 3.1, 3.2_

  - [x] 7.4 Create PenerimaBantuanController
    - Implement CRUD operations for penerima
    - Handle verification status update
    - _Requirements: 5.1, 5.2, 5.3_

  - [x] 7.5 Create PenyaluranController
    - Implement create and list operations
    - Validate distribution amount against available funds
    - Update kampanye.dana_tersalurkan and penerima.total_bantuan_diterima
    - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5_

  - [x] 7.6 Create LaporanController
    - Generate donation reports with date filter
    - Generate distribution reports
    - _Requirements: 7.2, 7.3_

- [x] 8. Create Public Controllers
  - [x] 8.1 Create HomeController
    - Display active campaigns on homepage
    - Show campaign details with progress
    - _Requirements: 3.5, 3.6_

  - [x] 8.2 Create DonasiController
    - Handle donation form submission
    - Generate transaction code
    - Create transaksi_donasi record
    - Update kampanye.dana_terkumpul on payment confirmation
    - _Requirements: 4.2, 4.3, 4.4, 4.5_

  - [x] 8.3 Create RiwayatController
    - Display donatur's donation history
    - Show transaction details with kampanye info
    - Calculate total donations
    - _Requirements: 8.1, 8.2, 8.4_

- [ ]* 8.4 Write property tests for controllers
  - **Property 9: Campaign Progress Calculation**
  - **Property 10: Donation Aggregation Consistency**
  - **Property 11: Distribution Amount Constraint**
  - **Property 12: Distribution Aggregation Consistency**
  - **Validates: Requirements 3.3, 4.5, 6.3, 6.4**

- [x] 9. Configure Routes
  - [x] 9.1 Setup routes in app/Config/Routes.php
    - Define auth routes (login, logout, register)
    - Define admin routes with filter
    - Define public routes for kampanye and donasi
    - _Requirements: All_

- [x] 10. Final Checkpoint
  - Run all migrations and seeders
  - Test all CRUD operations
  - Verify authentication and authorization
  - Ensure all tests pass, ask the user if questions arise

- [x] 11. Create Views with Dark Theme (Epic Games Store Style)
  - [x] 11.1 Create main layout with dark theme CSS variables
    - Define color scheme: bg-primary (#121212), accent-cyan (#00d4aa), accent-blue (#0078f2)
    - Add responsive navbar with gradient brand
    - Add footer with contact info
    - _Requirements: All frontend_

  - [x] 11.2 Create auth views (login, register)
    - Modern dark forms with gradient accents
    - Responsive design
    - _Requirements: 1.2, 1.3_

  - [x] 11.3 Create home and campaign views
    - Hero section with stats
    - Campaign cards with hover effects
    - Category cards with icons
    - Campaign detail with donation sidebar
    - _Requirements: 3.5, 3.6_

  - [x] 11.4 Create donation and history views
    - Quick amount selection buttons
    - Payment method selection
    - Transaction history table
    - Transaction detail view
    - _Requirements: 4.2, 4.3, 8.1, 8.2_

  - [x] 11.5 Create admin layout with dark sidebar
    - Fixed sidebar with navigation sections
    - Top bar with user info
    - Consistent dark theme styling
    - _Requirements: 7.1_

  - [x] 11.6 Create admin dashboard
    - Stat cards with gradient icons
    - Recent transactions table
    - Top campaigns progress
    - Quick action buttons
    - _Requirements: 7.1, 7.5_

  - [x] 11.7 Create admin CRUD views
    - Kategori: index, create, edit
    - Kampanye: index, create, edit, show
    - Penerima: index, create, edit
    - Penyaluran: index, create, by_kampanye
    - Laporan: donasi, penyaluran with filters
    - _Requirements: 2.1, 3.1, 5.1, 6.1, 7.2, 7.3_

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties
- All views use Epic Games Store inspired dark theme with modern UI components
