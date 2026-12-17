# Paket D — Scalable LMS Sederhana & Gudang Materi Kuliah

Portal Learning Management System (LMS) berbasis **Laravel 12 + Vite 6 + Tailwind CSS v4** yang *stateless* untuk **Docker Swarm multi-replica (1 → 3 → 5 replica)**, terintegrasi dengan **Nextcloud** (`Materi_Kuliah` & `Pengumpulan_Tugas`), dan siap diuji dengan **Stress Test**.

## 1. Build Image & Uji Lokal (Docker Compose)
```bash
cp .env.example .env
docker compose up -d --build
```
Buka Nextcloud di `http://<IP-SERVER>:8080`, buat akun `dosen_cloud` dan `mahasiswa_01`, siapkan folder `Materi_Kuliah` (read/download) dan `Pengumpulan_Tugas` (file drop), lalu salin share link ke `.env`.

## 2. Deploy ke Docker Swarm (3 Replica + Rolling Update)
```bash
docker swarm init
docker stack deploy -c docker-stack.yml lms-stack
docker service ps lms-stack_app
```

## 3. Stress Test Komparatif (1 vs 3/5 Replica)
```bash
# Baseline 1 replica
docker service scale lms-stack_app=1
ab -n 500 -c 50 http://<IP-SERVER>:8000/

# Scale up ke 3 atau 5 replica
docker service scale lms-stack_app=3
ab -n 500 -c 50 http://<IP-SERVER>:8000/
```
