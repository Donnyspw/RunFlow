# PRODUCT REQUIREMENTS DOCUMENT [RunFlow]

**Platform manajemen Event Organizer Running Event** yang membantu client menyelenggarakan acara lari serta membantu tim EO mengelola event, peserta, dan pengambilan keputusan melalui dashboard analitik dan asisten berbasis LLM.

| Atribut | Keterangan |
| :--- | :--- |
| **Version** | v2.1 |
| **Date** | 19 Juni 2026 |
| **Team** | Ayam Sayur (Galang Adika Ramadhan, Nilam Aulia, Muhammad Fadli, Muh.Doni Surya Putra W) |
| **Product Owner** | Galang Adika Ramadhan |
| **Client/Stakeholder** | Calon Penyelenggara Event Running |
| **Status** | In Review |

---

## PART 1: PROBLEM, OBJECTIVES & SCOPE

### 1. Problem Statement

#### 1.1 Background & Context
Penyelenggaraan event lari seperti Fun Run, Charity Run, dan Marathon membutuhkan proses administrasi yang kompleks mulai dari pengajuan event, pengelolaan peserta, monitoring progres pekerjaan, hingga evaluasi hasil kegiatan. Banyak Event Organizer masih mengelola data event menggunakan spreadsheet dan aplikasi komunikasi terpisah sehingga informasi sulit dipantau secara real-time dan pengambilan keputusan menjadi kurang efektif.

#### 1.2 Problem Statement
Tim Event Organizer tidak dapat mengelola dan memonitor penyelenggaraan running event secara efektif karena data event, peserta, dan progres pekerjaan tersebar pada berbagai media, sehingga menyebabkan keterlambatan informasi, kesalahan administrasi, dan pengambilan keputusan yang kurang optimal.

#### 1.3 Who is Affected
* **Primary User Group - Client:** Perusahaan, komunitas, atau instansi pendana yang menyelenggarakan event lari. Mereka membutuhkan akses terhadap visualisasi data demografi, KPI event, dan insight analitik yang dihasilkan oleh asisten LLM. Client bertindak sebagai konsumen data (*data consumer*) yang menggunakan dashboard untuk memantau performa event dan mengambil keputusan strategis (seperti target promosi atau evaluasi acara), tanpa harus mengolah data mentah sendiri.
* **Secondary Affected Group - EO Staff:** Tim operasional dari pihak Event Organizer (termasuk staf dan manajemen internal). Mereka bertindak sebagai penyedia data (*data provider*) yang bertugas membuat rancangan event, memperbarui status operasional (timeline), dan mengimpor kumpulan data peserta ke dalam database sistem agar dapat divisualisasikan oleh dashboard Client.

### 2. Objectives

#### 2.1 Business Objectives
| # | Objective | Why it matters | Success indicator |
| :--- | :--- | :--- | :--- |
| 1 | Digitalisasi pengelolaan running event | Mengurangi proses manual | Seluruh data event tersimpan dalam sistem |
| 2 | Menyediakan dashboard manajerial | Mendukung pengambilan keputusan | Dashboard menampilkan KPI utama event |
| 3 | Mengimplementasikan LLM Assistant | Mempermudah analisis data dan pencarian informasi | AI mampu menjawab pertanyaan terkait data event |

#### 2.2 User Objectives
| Actor | What they need to accomplish | What stops them today |
| :--- | :--- | :--- |
| **Client** | Memantau performa event secara visual dan memperoleh insight dari data menggunakan LLM untuk mengambil keputusan bisnis. | Laporan operasional dari EO masih berupa data mentah atau dokumen statis yang sulit dan lama untuk dianalisis. |
| **EO Staff** | Mengelola pengajuan event, memperbarui progres operasional, dan memasukkan (import) data peserta ke sistem secara terpusat. | Proses pelaporan progres dan pengumpulan data peserta tersebar di berbagai medium komunikasi dan spreadsheet terpisah. |

### 3. Success Metrics

| Metric | Baseline (now) | Target (3 months) | How it is measured |
| :--- | :--- | :--- | :--- |
| Event yang berhasil dikelola | 0 | 10 event | Database event |
| Client terdaftar | 0 | 20 client | Database user |
| Data peserta terdokumentasi | 0% | 100% | Database peserta |
| Progress event tercatat | 0% | 100% | Log sistem |
| Dashboard KPI aktif | 0% | 1 dashboard operasional | Sistem dashboard |
| Waktu analisis laporan event | > 1 jam (manual) | < 5 detik per query | Log performa sistem / LLM |

### 4. Scope

#### 4.1 In Scope & Out of Scope (MVP)
| IN Scope (MVP) | ❌ OUT of Scope (v1) |
| :--- | :--- |
| Login dan registrasi | Payment Gateway |
| Pengajuan event running | Mobile Application |
| Dashboard event | GPS Tracking |
| Pengelolaan event | Live Race Tracking |
| Import / Upload Data Peserta | Marketplace EO |
| Progress tracking event | Integrasi Smartwatch |
| Chat client dan EO | Sistem penjualan merchandise |
| Dashboard analitik / manajerial | Portal registrasi peserta publik |
| LLM Assistant | |

#### 4.2 Assumptions & Constraints
| Type | Description |
| :--- | :--- |
| Assumption | Semua pengguna memiliki akses internet |
| Assumption | EO mengelola seluruh proses event |
| Constraint | Sistem berbasis web |
| Constraint | Pengembangan dilakukan dalam satu semester |
| Constraint | LLM dibatasi pada penggunaan API pihak ketiga untuk data tabular (tanpa training model dari awal) |

---

## PART 2: FUNCTIONAL REQUIREMENTS & WORKFLOWS

### 5. Functional Requirements

#### 5.1 FR Table: [Client]
| FR ID | Actor | The system shall... | Condition / Trigger | Priority | MOSCOW |
| :--- | :--- | :--- | :--- | :--- | :--- |
| FR-001 | Client | Melakukan registrasi dan autentikasi akun | Saat memilih menu register/login | High | M |
| FR-002 | Client | Mengajukan event lari baru (beserta KPI target) | Saat mengisi form pengajuan event | High | M |
| FR-003 | Client | Melihat dashboard analitik (KPI, visualisasi data, demografi peserta) | Saat event disetujui dan data peserta (dummy) telah tersedia | High | M |
| FR-004 | Client | Mengajukan pertanyaan analitik kepada asisten LLM | Saat Client mengirim prompt di kolom chat LLM pada dashboard | High | M |
| FR-005 | Client | Memantau progress timeline operasional event | Saat membuka halaman detail event | High | M |
| FR-006 | Client | Mengirim pesan ke EO Staff (Chat) | Saat menggunakan fitur komunikasi internal | Med | S |
| FR-007 | Client | Memberikan review dan evaluasi performa EO | Saat timeline event berstatus selesai | Med | S |

#### 5.2 FR Table: [EO Staff]
| FR ID | Actor | The system shall... | Condition / Trigger | Priority | MOSCOW |
| :--- | :--- | :--- | :--- | :--- | :--- |
| FR-008 | EO Staff | Mengelola data pengajuan event (Review, Approve, Reject) | Saat menerima notifikasi pengajuan baru dari Client | High | M |
| FR-009 | EO Staff | Mengimpor data peserta secara massal (Upload file CSV/Excel) | Saat EO mengunggah kumpulan dummy data ke database event | High | M |
| FR-010 | EO Staff | Memperbarui status/progress tahapan event | Saat ada perkembangan operasional di lapangan | High | M |
| FR-011 | EO Staff | Membalas pesan client | Saat menerima pesan | High | M |

### 6. User Workflows

#### 6.1 Workflow: Client
* **Goal:** Mengajukan penyelenggaraan event lari kepada EO
* **FRs covered:** FR-001, FR-002, FR-005

**Ideal Path**
| # | Step description |
| :--- | :--- |
| 1 | Client login ke sistem. |
| 2 | Client memilih menu Ajukan Event. |
| 3 | Client mengisi detail form (Nama event, kategori, target jumlah peserta, tanggal, dan melampirkan dokumen TOR). |
| 4 | Sistem memvalidasi data. |
| 5 | Pengajuan berhasil disimpan di database. |
| 6 | EO Staff menerima notifikasi pengajuan baru. |
| 7 | Client dapat memantau status pengajuannya melalui timeline tracker. |

**Decision Points**
| Decision Point | YES / Success path | NO / Error path |
| :--- | :--- | :--- |
| Data event lengkap dan valid? | Sistem memproses penyimpanan pengajuan event. | Sistem menampilkan pesan error dan menyorot kolom yang harus diperbaiki. |
| Pengajuan berhasil disimpan ke database? | Sistem mengirim notifikasi ke EO | Sistem menampilkan pesan kegagalan dan meminta Client mencoba kembali (retry). |

**Edge Cases**
| Edge Case | What the system must do |
| :--- | :--- |
| Tanggal event yang dipilih sudah berlalu | Sistem menolak pengajuan dan menampilkan error validasi penanggalan. |
| Format file lampiran (TOR) tidak didukung | Sistem menolak proses unggah dan meminta Client menggunakan format PDF/DOCX |
| Koneksi internet terputus saat pengajuan | Sistem menolak pengajuan dan menampilkan pesan validasi tanggal |

#### 6.2 Workflow: EO Staff
* **Goal:** Memproses pengajuan event dari Client, memperbarui progres operasional, dan mengimpor data peserta ke dalam sistem.
* **FRs covered:** FR-008, FR-009, FR-010

**Ideal Path**
| # | Step description |
| :--- | :--- |
| 1 | EO Staff login ke sistem dan membuka menu Manajemen Event. |
| 2 | EO Staff melihat daftar pengajuan event baru dari Client. |
| 3 | EO Staff menyetujui (approve) pengajuan dan mengubah statusnya menjadi "In Progress". |
| 4 | EO Staff membuka detail event tersebut dan masuk ke modul Data Peserta. |
| 5 | EO Staff memilih opsi Upload File dan mengunggah file CSV/Excel berisi dummy data pendaftar lari. |
| 6 | Sistem memvalidasi kelengkapan kolom dan format file. |
| 7 | Sistem berhasil mem-parsing data dan menyimpannya ke database. |
| 8 | EO Staff memperbarui timeline tahapan event (misal: "Izin Selesai", "Data Peserta Final"). |

**Decision Points & Edge Cases**
| Decision Point | YES / Success path | NO / Error path |
| :--- | :--- | :--- |
| Format file dan struktur kolom CSV/Excel valid? | Sistem membaca data dan memasukannya ke database. | Sistem menampilkan pesan error dan meminta EO Staff mengunduh template standar. |
| Pertanyaan LLM dapat diproses? | Status event berubah dan timeline tracker di sisi Client aktif. | Sistem meminta EO Staff memasukkan alasan penolakan untuk dikirim ke Client. |

| Edge Case | What the system must do |
| :--- | :--- |
| Tidak ada event pada periode tertentu | Menampilkan nilai KPI=0 dan pesan informasi |
| Data event belum lengkap | Menandai dashboard dengan status "Incomplete Data" |
| Pertanyaan terlalu umum atau ambigu | LLM meminta pengguna memperjelas pertanyaan |
| Jumlah data sangat besar | Sistem membatasi hasil dan menampilkan ringkasan terlebih dahulu |

---

## 7. Design, Data, Release Planning

### Design
| No | Halaman | Tujuan Halaman | Komponen Fitur |
| :--- | :--- | :--- | :--- |
| 1 | Halaman Dashboard Analitik & LLM (Sisi Client) | Memfasilitasi Client sebagai Decision Maker untuk memantau performa event secara real-time dan mendapatkan insight data menggunakan AI. | - Real-time KPI Widget<br>- Grafik Visualisasi Data<br>- LLM Chat Assistant |
| 2 | Halaman Pengajuan Event & Tracker (Sisi Client) | Memfasilitasi Client untuk mengajukan rencana event baru ke EO dan memantau status operasionalnya. | - Formulir Pengajuan Event |
| 3 | Dashboard Manajemen & Import Data (Sisi EO Staff) | Menyediakan antarmuka bagi EO Staff untuk memproses pengajuan event, memperbarui progres, dan memasukkan data mentah ke sistem. | - Timeline Tracker<br>- Workspace Chat<br>- Tabel Antrean Request<br>- Modul Upload Data Peserta<br>- Progress Update Board |

### Data (Database Schema)

**1. users**
| Attribute | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| id_user (PK) | INT | Auto Increment, Primary Key pengguna |
| email | VARCHAR | Email pengguna |
| password | VARCHAR | Password terenkripsi |
| role | ENUM | Role: Client, EO, Admin |
| status_akun | ENUM | 'Aktif', 'nonaktif' |
| created_at | DATETIME | Waktu mendaftar |

**2. client_profiles**
| Attribute | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| id_client (PK/FK) | INT | Relasi One-To-One ke users.id_user |
| nama_instansi | VARCHAR | Nama lengkap client |
| no_hp | VARCHAR | Nomor kontak/whatsApp |
| alamat | TEXT | Alamat domisili |
| nama_pic | VARCHAR | Nama lengkap penanggung jawab |

**3. eo_profiles**
| Attribute | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| id_eo (PK/FK) | INT | Relasi One-To-One users.id_user |
| nama_staff | VARCHAR | Nama EO Staff |
| jabatan | VARCHAR | Posisi di internal EO |

**4. events**
| Attribute | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| id_event (PK) | INT | Auto Increment |
| id_client (FK) | INT | Relasi ke client_profiles.id_client |
| nama_event | VARCHAR | Nama acara lari yang diajukan |
| kategori_event | VARCHAR | Contoh: 'Fun Run', 'Marathon', 'Charity' |
| target_peserta | INT | Target jumlah peserta untuk KPI |
| tanggal_event | DATE | Tanggal pelaksanaan acara |
| file_tor | VARCHAR | URL/Path lampiran dokumen briefing |
| status_event | ENUM | 'Pending', 'In Progress', 'Completed', 'Rejected' |

**5. event_progress**
| Attribute | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| id_progress (PK) | INT | Auto Increment |
| id_event (FK) | INT | Relasi ke events.id_event |
| nama_tahapan | VARCHAR | Contoh: 'Izin Lokasi', 'Cetak Medali' |
| status_tahapan | ENUM | 'Pending', 'On Progress', 'Done' |
| updated_at | DATETIME | Waktu status diperbarui oleh EO Staff |

**6. messages (Chat Internal)**
| Attribute | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| id_message (PK) | INT | Auto Increment |
| id_event (FK) | INT | Mengunci obrolan di dalam proyek tertentu |
| id_pengirim (FK) | INT | Relasi ke users.id_user |
| isi_pesan | TEXT | Teks obrolan |
| created_at | DATETIME | Waktu pesan dikirim |

### Release Planning

| Atribut | Keterangan |
| :--- | :--- |
| **PROJECT TITLE** | TemuEO |
| **PROJECT MANAGER** | Galang Adika Ramadhan |
| **COMPANY NAME** | Ayam Sayur |
| **DATE** | 05/28/2026 |

| No | Task Title | Task Owner | Start Date | Due Date | % Task Complete |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **1.** | **Inisiasi dan Perencanaan Project** | | | | |
| 1.1 | Analisis kebutuhan pengguna dan EO | Team | 1 Mei 2026 | 3 Mei 2026 | 100% |
| 1.2 | Studi scope marketplace EO | Doni + Fadli | 5 Mei 2026 | 6 Mei 2026 | 100% |
| 1.3 | Penentuan fitur inti dan non-inti | Team | 7 Mei 2026 | 9 Mei 2026 | 100% |
| 1.4 | Penyusunan timeline dan pembagian tugas | Galang + Nilam | 12 Mei 2026 | 15 Mei 2026 | 100% |
| **2.** | **Desain Konsep, Prototype Awal, Develop Frontend dan Backend** | | | | |
| 2.1 | Perancangan UI/UX marketplace EO | Nilam + Fadli + Doni | 2 Juni 2026 | 7 Juni 2026 | 70% |
| 2.2 | Pengembangan frontend website | Fadli + Galang | 8 Juni 2026 | 14 Juni 2026 | 60% |
| 2.3 | Implementasi fitur pencarian EO dan request event | Galang + Nilam | 15 Juni 2026 | 20 Juni 2026 | 50% |
| 2.4 | Pengembangan backend dan database | Galang + Nilam + Doni | 21 Juni 2026 | 28 Juni 2026 | 60% |
| 2.5 | Implementasi fitur chat dan progress event | Fadli + Doni | 29 Juni 2026 | 3 Juli 2026 | 70% |
| **3** | **QA & Integration Testing** | | | | |
| 3.1 | Unit Testing | Team | 4 Juli 2026 | 6 Juli 2026 | 80% |
| 3.2 | Integration Testing | Team | 7 Juli 2026 | 10 Juli 2026 | 70% |
| 3.3 | User Acceptance Test (UAT) | Team | 11 Juli 2026 | 14 Juli 2026 | 60% |
| 3.4 | Bug Fix & Refinement | Team | 15 Juli 2026 | 18 Juli 2026 | 60% |
| **4** | **Implementasi & Serah Terima** | | | | |
| 4.1 | Deploy sistem ke server | Team | 19 Juli 2026 | 19 Juli 2026 | 60% |
| 4.2 | Pelatihan penggunaan sistem | Team | 20 Juli 2026 | 20 Juli 2026 | 70% |
| 4.3 | Serah terima aplikasi | Team | 21 Juli 2026 | 21 Juli 2026 | 60% |
| 4.4 | Evaluasi dan penutupan project | Team | 21 Juli 2026 | 21 Juli 2026 | 70% |

### Revision History
| Version | Date | Author | Changes |
| :--- | :--- | :--- | :--- |
| v1.0 | 19-06-2026 | Ayam Sayur | Initial draft |
| v2.1 | 03-07-2026 | Ayam Sayur | Revisi User |
