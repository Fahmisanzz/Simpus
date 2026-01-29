# BAB 4: DOKUMEN PENDUKUNG (Category 3 & 4)

Dokumen ini berisi materi tambahan untuk melengkapi Bab 4, termasuk analisis bisnis dan panduan screenshot.

## 3.1 Panduan Screenshot
Untuk bagian "Screenshots dari Running System", silakan ambil tangkapan layar dari aplikasi lokal Anda sesuai daftar checklist ini. Pastikan URL terlihat `localhost/antigravity` untuk validitas.

1.  **Halaman Login**: Menampilkan form username & password.
2.  **Dashboard Admin**: Menampilkan grafik kunjungan & pendapatan.
3.  **Halaman Pendaftaran**: Saat form "Tambah Pasien Baru" terbuka.
4.  **Halaman Screening**: Menampilkan list pasien dengan status "Menunggu Screening".
5.  **Halaman Poli (E-RME)**: Menampilkan form diagnosa dengan dropdown ICD-10 yang terbuka.
6.  **Halaman Apotek**: Menampilkan detail resep yang sedang diproses.
7.  **Halaman Pembayaran**: Tampilan cetak struk/kwitansi.
8.  **Responsive View**: Buka menu *Inspect Element* (F12) -> Toggle Device Toolbar -> Pilih "Samsung Galaxy S20" -> Screenshot.

---

## 4.2 Lessons Learned (Evaluasi Proyek)
Berikut adalah poin-poin refleksi implementasi untuk sub-bab Evaluasi.

### Tantangan (Challenges)
1.  **Migrasi Data Lama**: Kesulitan menstandarisasi format data pasien dari Excel lama ke database baru karena banyak redudansi.
    *   *Solusi*: Membuat script `cleaner` sebelum import ke SQL.
2.  **Kompatibilitas Printer**: Printer Thermal 58mm lama tidak terdeteksi oleh browser modern secara langsung.
    *   *Solusi*: Menggunakan driver Generic Text Only dan mengatur CSS `@media print` dengan margin 0.
3.  **Resistensi Pengguna**: Staf loket awal merasa input data digital lebih lambat dibanding manual di buku.
    *   *Solusi*: Menambahkan fitur "Cari Pasien Lama" via NIK yang mempercepat proses hingga 200%.

### Rekomendasi Pengembangan (Future Work)
*   Integrasi **BPJS P-Care Bridging** untuk klaim otomatis.
*   Notifikasi WhatsApp Gateway untuk pengingat kontrol pasien.
*   Aplikasi Mobile Android untuk booking antrian online dari rumah.

---

## 4.3 Cost-Benefit Analysis (Analisis Biaya & Manfaat)

### Perhitungan ROI (Return on Investment)

**Biaya Pengembangan (Investment)**:
1.  Hardware (Server Mini PC): Rp 5.000.000
2.  Jasa Pengembangan: Rp 15.000.000
3.  Pelatihan Staf: Rp 2.000.000
**Total Investment**: **Rp 22.000.000**

**Penghematan Tahunan (Savings)**:
1.  Biaya Cetak Manual (Buku Status, Kartu): Hemat Rp 500.000 / bulan -> Rp 6.000.000 / tahun.
2.  Efisiensi Waktu Admin (Gaji Lembur): Hemat Rp 1.000.000 / bulan -> Rp 12.000.000 / tahun.
3.  Mengurangi Kebocoran Obat (Stok Opname): Hemat estimasi Rp 2.000.000 / bulan -> Rp 24.000.000 / tahun.
**Total Savings/Year**: **Rp 42.000.000**

**ROI Calculation**:
`ROI = (Total Savings - Total Investment) / Total Investment * 100%`
`ROI = (42jt - 22jt) / 22jt * 100%`
**ROI = 90.9%** (Break Even Point dicapai dalam waktu ±6-7 bulan).

> **Kesimpulan**: Implementasi SIMPUS sangat layak secara ekonomis dengan ROI > 90% di tahun pertama.
