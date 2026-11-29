# PROJECT ROADMAP
## Maha Divta Sembiring — Personal Developer Portfolio

---

## Overview Timeline

```
Phase 1 ──────────── Phase 2 ──────────── Phase 3 ──────────── Phase 4
UI/UX & Front-End    Back-End & DB        Admin & CMS          Deploy & Optimize
(saat ini)           (menunggu approval)  (menunggu approval)  (menunggu approval)
```

---

## Phase 1 — UI/UX & Front-End (Static)

**Tujuan:** Membangun tampilan portfolio yang lengkap, responsif, dan profesional secara visual.
**Status:** 🟡 In Progress

### Milestone 1.1 — Project Setup & Dokumentasi ✅
- [x] Analisis struktur proyek Laravel
- [x] Buat folder `docs/`
- [x] Buat `PROJECT_OVERVIEW.md`
- [x] Buat `PROJECT_ROADMAP.md`
- [x] Buat `DESIGN_SYSTEM.md`
- [x] Buat `DEVELOPMENT_RULES.md`
- [x] Rencanakan struktur komponen Blade

### Milestone 1.2 — Layout & Base Components ⬜
- [ ] Buat layout utama `layouts/app.blade.php`
- [ ] Buat komponen `components/navbar.blade.php`
- [ ] Buat komponen `components/footer.blade.php`
- [ ] Setup CSS custom properties (color tokens, typography)
- [ ] Setup font (Instrument Sans sudah tersedia via Bunny CDN)

### Milestone 1.3 — Hero Section ⬜
- [ ] Komponen hero dengan nama, posisi, tagline
- [ ] CTA buttons (Download CV, Contact)
- [ ] Animasi entrance / scroll reveal
- [ ] Responsive mobile + desktop

### Milestone 1.4 — About Section ⬜
- [ ] Deskripsi diri singkat
- [ ] Foto profil (placeholder atau foto asli)
- [ ] Stats / highlight angka (opsional)

### Milestone 1.5 — Skills Section ⬜
- [ ] Grouped skill cards (Frontend, Backend, Tools)
- [ ] Progress indicators atau badge style
- [ ] Icon/logo teknologi

### Milestone 1.6 — Experience Section ⬜
- [ ] Timeline pengalaman kerja
- [ ] Card per posisi: nama perusahaan, role, durasi, deskripsi

### Milestone 1.7 — Education Section ⬜
- [ ] Timeline atau card pendidikan
- [ ] Institusi, jurusan, tahun

### Milestone 1.8 — Projects Section ⬜
- [ ] Grid kartu proyek
- [ ] Per card: nama, deskripsi singkat, tech stack, link
- [ ] Hover effect / overlay

### Milestone 1.9 — Contact Section ⬜
- [ ] Link ke email, LinkedIn, GitHub (static — fase 1)
- [ ] Tampilan kartu kontak atau info sosial media

### Milestone 1.10 — Polish & Review ⬜
- [ ] Review responsivitas semua section (mobile, tablet, desktop)
- [ ] Cek konsistensi warna, spacing, dan typography
- [ ] Smooth scroll behavior
- [ ] Micro-interactions & animasi final
- [ ] Cross-browser check

---

## Phase 2 — Back-End & Database Integration

**Tujuan:** Membuat data portfolio dikelola dari database (MySQL).
**Status:** ⬜ Planned — menunggu approval Phase 1

### Yang akan dibangun:
- Migrasi database MySQL untuk: projects, skills, experience, education
- Eloquent models & factories
- Controller untuk menyajikan data ke views
- Seed data awal (dari data profil asli)
- Ganti data hardcoded di Blade → data dari database

---

## Phase 3 — Admin Panel & CMS

**Tujuan:** Membangun panel admin untuk mengelola konten portfolio.
**Status:** ⬜ Planned — menunggu approval Phase 2

### Yang akan dibangun:
- Autentikasi (Laravel Breeze atau custom)
- Dashboard admin
- CRUD: Projects, Skills, Experience, Education
- Upload foto/gambar

---

## Phase 4 — Deployment & Optimisasi

**Tujuan:** Deploy ke production dan optimasi performa.
**Status:** ⬜ Planned — menunggu approval Phase 3

### Yang akan dibangun:
- Konfigurasi environment production
- Optimisasi aset (minify, cache)
- SEO meta tags
- Sitemap
- Deploy ke Laravel Cloud / VPS

---

## Approval Checkpoints

| Checkpoint      | Siapa yang approve | Kapan         |
|-----------------|--------------------|---------------|
| Phase 1 selesai | Maha Divta         | Setelah review |
| Phase 2 selesai | Maha Divta         | Setelah review |
| Phase 3 selesai | Maha Divta         | Setelah review |
| Phase 4 selesai | Maha Divta         | Setelah review |

> ⚠️ **Tidak ada phase yang dimulai sebelum phase sebelumnya mendapat approval eksplisit.**
