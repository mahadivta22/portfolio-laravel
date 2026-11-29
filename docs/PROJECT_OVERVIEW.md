# PROJECT OVERVIEW
## Maha Divta Sembiring — Personal Developer Portfolio

---

## 1. Project Identity

| Field             | Detail                                      |
|-------------------|---------------------------------------------|
| **Project Name**  | Maha Divta Sembiring Portfolio              |
| **Positioning**   | Full-Stack Developer · Front-End Focus      |
| **Purpose**       | Personal portfolio profesional              |
| **Status**        | Phase 1 — UI/UX & Front-End Development    |
| **Last Updated**  | November 2026                               |

---

## 2. Technology Stack

### Back-End
| Technology        | Version       | Role                             |
|-------------------|---------------|----------------------------------|
| PHP               | ^8.3          | Runtime bahasa                   |
| Laravel           | v13.42.0      | Web framework utama              |
| SQLite            | —             | Database (fase awal / dev)       |

### Front-End
| Technology        | Version       | Role                             |
|-------------------|---------------|----------------------------------|
| Blade             | (bawaan Laravel) | Template engine               |
| Tailwind CSS      | ^4.0.0        | Utility-first CSS framework      |
| Vite              | ^8.0.0        | Asset bundler & dev server       |
| JavaScript (ES Module) | —        | Interaksi & animasi              |

### Dev Tools
| Tool              | Version       | Role                             |
|-------------------|---------------|----------------------------------|
| Laravel Pint      | ^1.27         | PHP code formatter               |
| Pest              | ^4.7          | Testing framework                |
| Laravel Boost     | ^2.2          | Dev productivity utilities       |
| Laravel Pail      | ^1.2.5        | Log viewer                       |

---

## 3. Content Sections

Portfolio ini akan menampilkan:

1. **Hero** — Intro singkat, nama, posisi, CTA button
2. **About** — Deskripsi diri, filosofi kerja
3. **Skills** — Keahlian teknis (grouped by category)
4. **Experience** — Riwayat pekerjaan / pengalaman
5. **Education** — Latar belakang pendidikan
6. **Projects** — Karya/proyek yang telah dibangun
7. **Contact** — Form atau link kontak

---

## 4. Key Files

| File / Folder                | Deskripsi                                       |
|------------------------------|-------------------------------------------------|
| `routes/web.php`             | Definisi route web                              |
| `resources/views/`          | Semua Blade views                               |
| `resources/css/app.css`      | Entry point CSS (Tailwind)                      |
| `resources/js/app.js`        | Entry point JavaScript                          |
| `vite.config.js`             | Konfigurasi Vite + Tailwind                     |
| `app/Http/Controllers/`      | Controller Laravel                              |
| `docs/`                      | Dokumentasi proyek ini                          |

---

## 5. Development Phases

| Phase | Fokus                             | Status         |
|-------|-----------------------------------|----------------|
| 1     | UI/UX & Front-End (Static)        | 🟡 In Progress |
| 2     | Back-End & Database Integration   | ⬜ Planned      |
| 3     | Admin Panel & CMS                 | ⬜ Planned      |
| 4     | Deployment & Optimisasi           | ⬜ Planned      |

> **Phase 1 adalah fokus saat ini.** Tidak ada database, auth, atau CRUD hingga phase 1 selesai dan disetujui.

---

## 6. Important Constraints

- Jangan mengubah konfigurasi proyek tanpa alasan yang jelas.
- Jangan memasang dependency baru tanpa dokumentasi kegunaan.
- Semua komponen harus reusable dan responsif.
- Data profil harus menggunakan informasi asli — tidak boleh dikarang.
- Lanjut ke phase berikutnya hanya setelah phase sebelumnya disetujui.
