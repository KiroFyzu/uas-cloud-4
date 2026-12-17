# HANDOVER ESTAFET — KELOMPOK [4] | PAKET [D]

- **Anggota Sesi 1 / 2 / 3** : Hidayat Nur Said 60200124071 | Fauziah 60200124104 | Lilis puspitasari 60200124114
- **Link Authorize Tailscale**: [\[https://login.tailscale.com/a/... atau Link Invite/Share Node\]](https://login.tailscale.com/admin/invite/m7DzZWiyk7P5vgs48sCm11)
- **Link Website Aplikasi**   : [http://178.83.180.197:<Port-App>]
- **Link Website Storage**    : [http://178.83.180.197:<Nextcloud>] (User: ..., Pass: ...)
- **Jaringan & Image/Swarm**  : IP LAN [178.83.180.197], IP Tailscale [...], Image/Service [lms-kampus:v1]
- **Progres & Bug Fixed**     : [Ringkasan langkah selesai & bug repo yang diperbaiki]
- **Catatan / Kendala**       : [Peringatan atau langkah sisa untuk sesi selanjutnya]

---

## Log Progres per Sesi

## Sesi 1
- [ ] Pemeriksaan resource dan percobaan pemeriksaan port.
- [ ] Siapkan compose.yaml, cloud.sh
- [ ] Pulihkan DNS dan akses Docker
- [ ] Koneksi tailscale dan Cloduflare
### Sesi 2 (Menit 35–70)
- [ ] Periksa cluster dan konflik nama sebelum menjalankan bash swarm.sh.
- [ ] Simpan hasil service ps dan logs setelah menyamarkan data sensitif.
- [ ] Ping IP passed.

### Sesi 3 (Menit 70–105)
- [ ] Selesai: ...
- Hasil Pengujian / Stress Test / Validasi Akhir: ...
## Sesi 1 — 17 Desember 2026

- Nextcloud 35.0.4 di http://100.102.57.102:8080/ melalui Tailscale. Port container 80, volume persisten kelompok4d_data, SQLite.
- Admin admin_k4, pemilik folder dosen_cloud, pembaca mahasiswa_01. Password disimpan terpisah di /root/.config/lms-k4/ (admin, dosen_cloud, mahasiswa_01). Jangan lampirkan password dalam laporan.
- Repo /root/cc-2026 branch paket-d-lms. Dockerfile memakai npm ci dan menyesuaikan izin baca Nginx dan PHP-FPM. Stack mewajibkan URL Nextcloud dan kedua share, memakai secret lms_key dan menghubungkan Nextcloud terpisah. APP_PORT mengatur port host, Nginx dan healthcheck menggunakan 8000.
- Konfigurasi Nextcloud dan deploy.sh di /root/uas-komputasi-awan/paket-d/. Gunakan deploy.sh untuk stack pada server ini.

## Sesi 2
 
Status 17 Desember 2026 pukul 09.50 WITA — 3/3 Running dan healthy. Rolling update completed. Semua 25 sampel selama update mendapat HTTP 200. Setelah update, 9 permintaan HTTP 200 tersebar merata pada 3 hostname. Kedua tautan dan API berhasil diuji. Log akhir tidak menunjukkan HTTP 500.

- LMS http://100.102.57.102:8000/ (Tailscale) dan http://192.168.62.34:8000/ (LAN) menghasilkan HTTP 200 dari server. Tautan Nextcloud memerlukan koneksi Tailscale.
- Uji dari server ke IP keluar http://<IP-publik>:8000/ gagal tersambung. Alamat tersebut tidak terpasang pada interface server. Akses internet eksternal belum terverifikasi. Periksa pemetaan port di gateway sebelum pengujian eksternal.
- Image lokal lms-kampus:v1, service lms-stack_app, overlay lms-net pada satu node cloud-stack-399. Update start-first satu replika per 10 detik dengan rollback jika gagal.
- Perbaikan HTTP 500 pada LmsController menggunakan Illuminate\Routing\Controller. Healthcheck diubah dari /up menjadi / karena /up sempat lolos meski halaman utama gagal.
- Akun mahasiswa_01 berhasil mengunduh modul (200) dan percobaan menulis ditolak (403).

## Sesi 3 — Pengujian

Endpoint stress test GET http://100.102.57.102:8000/ dan API GET /api/courses. Perbandingan beban 1 dan 3 replika belum dilakukan. Bukti di /root/bukti-lms/. Tautan akses dihapus dari salinan ini.
