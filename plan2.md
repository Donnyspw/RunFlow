### Revisi UI/UX: Implementasi Grafik Visualisasi Demografi

**Referensi Dokumen:** FR-003 (Prioritas: High / Must Have)[cite: 1]
**Target Halaman:** Halaman Dashboard Analitik & LLM (Sisi Client)[cite: 1]

#### 1. Deskripsi Masalah
Pada implementasi antarmuka saat ini, seksi "Demografi Peserta" (Gender dan Usia) masih dirender menggunakan tabel teks mentah. Pendekatan ini menyalahi spesifikasi wajib pada FR-003 yang mensyaratkan adanya visualisasi data[cite: 1]. Format teks statis membuat Client tidak dapat memantau performa event secara real-time dengan intuitif, sehingga menghambat fungsi utama dashboard untuk memfasilitasi Client sebagai *Decision Maker*[cite: 1].

#### 2. Kriteria Penerimaan (Acceptance Criteria)
Sesuai dengan spesifikasi komponen fitur pada dokumen PRD, sistem **wajib** mengubah format teks tersebut menjadi:
*   **Grafik Visualisasi Data:** Harus berupa *chart* interaktif (Demografi Usia, Gender, Kategori Lari) hasil olahan data pendaftar[cite: 1].
*   **Visualisasi Gender:** Data Laki-laki dan Perempuan harus direpresentasikan menggunakan **Pie Chart** atau **Donut Chart** untuk menunjukkan proporsi audiens.
*   **Visualisasi Usia:** Data rentang usia (`under_20`, `20-29`, `30-39`, dst.) harus direpresentasikan menggunakan **Bar Chart** (grafik batang) agar Client dapat dengan cepat mengidentifikasi kelompok usia yang dominan.

#### 3. Tindakan Lanjutan (Action Items) untuk Tim Developer
*   [ ] Menghapus tabel teks murni pada seksi "Demografi Peserta".
*   [ ] Mengintegrasikan *library* grafik interaktif (rekomendasi: Chart.js atau ApexCharts) ke dalam *frontend*.
*   [ ] Mengonfigurasi *backend* Laravel untuk mengirimkan *payload* JSON agregasi data (hasil fungsi `COUNT` dan `GROUP BY` pada kolom gender/usia) ke komponen grafik.
*   [ ] Memastikan grafik bersifat interaktif (menampilkan *tooltip* atau detail angka saat area grafik disorot/kursor di-*hover*).