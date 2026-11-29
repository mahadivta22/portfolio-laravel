# DEVELOPMENT RULES
## Maha Divta Sembiring — Personal Developer Portfolio

---

## 1. General Rules

1. **Jangan pernah mengubah konfigurasi proyek** (`composer.json`, `package.json`, `vite.config.js`, `.env`, `config/*`) tanpa alasan yang jelas dan eksplisit.
2. **Jangan menambah dependency baru** (composer atau npm) tanpa menjelaskan kegunaannya dan mendapat persetujuan.
3. **Jangan melompat ke phase berikutnya** sebelum phase sebelumnya selesai, direview, dan disetujui.
4. **Gunakan data profil asli** — tidak boleh mengarang informasi, nama, pengalaman, atau proyek yang tidak nyata.
5. **Ikuti konvensi kode yang sudah ada** — periksa file sibling sebelum membuat file baru.

---

## 2. PHP & Laravel Rules

- Ikuti aturan di `AGENTS.md` dan `.ai/rules/` (jika ada).
- Gunakan PHP 8.3 features: constructor property promotion, named arguments, enum, match.
- Selalu deklarasikan return types dan type hints.
- Gunakan `php artisan make:` untuk membuat file baru (Controller, Model, Migration, dll).
- Jalankan `vendor/bin/pint --dirty --format agent` setelah setiap perubahan PHP.
- Gunakan curly braces untuk semua control structures, meski single-line.

---

## 3. Blade Template Rules

### Struktur Views

```
resources/views/
├── layouts/
│   └── app.blade.php          ← layout utama
├── components/
│   ├── navbar.blade.php       ← navigasi
│   ├── footer.blade.php       ← footer
│   ├── hero.blade.php         ← section hero
│   ├── about.blade.php        ← section about
│   ├── skills.blade.php       ← section skills
│   ├── experience.blade.php   ← section experience
│   ├── education.blade.php    ← section education
│   ├── projects.blade.php     ← section projects
│   ├── contact.blade.php      ← section contact
│   └── ui/                    ← reusable UI micro-components
│       ├── button.blade.php
│       ├── badge.blade.php
│       ├── card.blade.php
│       └── section-heading.blade.php
└── portfolio.blade.php        ← halaman utama (merakit semua section)
```

### Blade Conventions
- Gunakan `x-` prefix untuk anonymous components: `<x-navbar />`, `<x-ui.button />`.
- Props komponen didefinisikan dengan `@props([])` di awal file.
- Gunakan `{{ $slot }}` untuk konten dinamis dalam komponen wrapper.
- Jangan taruh logic bisnis di Blade — gunakan Controller atau View Composer.
- Komentar Blade: `{{-- ini komentar --}}` (tidak tampil di HTML).

---

## 4. CSS & Tailwind Rules

### File Structure

```
resources/css/
└── app.css          ← entry point, Tailwind import & custom CSS vars
```

### CSS Rules
- **Mobile-first**: tulis class default untuk mobile, override dengan breakpoint (`sm:`, `md:`, `lg:`).
- **Tailwind utility classes diutamakan**. Gunakan custom CSS hanya untuk hal yang tidak bisa dilakukan Tailwind.
- **Custom properties** (CSS variables) didefinisikan di `:root` dalam `app.css` untuk color tokens.
- **Jangan gunakan `!important`** kecuali benar-benar tidak ada cara lain.
- Gunakan `@layer components {}` untuk komponen CSS custom yang reusable.
- Gunakan `@layer utilities {}` untuk utility custom.

### Tailwind Conventions
- Urutan class: `layout → spacing → sizing → typography → colors → effects → responsive → state`
- Gunakan arbitrary values `[]` hanya jika nilai tidak ada di Tailwind dan tidak perlu diulang.
- Jangan definisikan warna portfolio sebagai arbitrary values berulang — daftarkan sebagai CSS custom property di `app.css`.

---

## 5. JavaScript Rules

### File Structure

```
resources/js/
└── app.js           ← entry point utama
```

### JS Rules
- Gunakan **ES Modules** (sudah dikonfigurasi `"type": "module"` di `package.json`).
- Jangan gunakan jQuery atau library besar tanpa persetujuan.
- Animasi dan interaksi menggunakan **Vanilla JS** + **CSS transitions/animations**.
- Gunakan **Intersection Observer API** untuk scroll-triggered animations.
- Semua JS harus `defer` atau diletakkan di akhir body (Vite menangani ini otomatis).
- Gunakan `const` dan `let`, tidak pernah `var`.
- Fungsi harus memiliki nama yang deskriptif.

---

## 6. File Naming Conventions

| Jenis File          | Konvensi                 | Contoh                     |
|---------------------|--------------------------|----------------------------|
| Blade Views         | `kebab-case.blade.php`   | `section-heading.blade.php`|
| Blade Components    | `kebab-case.blade.php`   | `project-card.blade.php`   |
| PHP Classes         | `PascalCase.php`         | `PortfolioController.php`  |
| CSS files           | `kebab-case.css`         | `animations.css`           |
| JS files            | `camelCase.js`           | `scrollAnimations.js`      |

---

## 7. Git & Code Quality

- Jalankan `vendor/bin/pint --dirty --format agent` sebelum commit PHP files.
- Jalankan `npm run build` untuk verifikasi frontend build tidak ada error.
- Pastikan tidak ada `console.log()` tertinggal di production code.
- Jangan commit file `.env` — sudah ada di `.gitignore`.

---

## 8. Testing Rules

- Gunakan **Pest** (sudah dikonfigurasi).
- Buat test dengan `php artisan make:test --pest {Name}`.
- Phase 1: test minimal untuk memastikan route `/` mengembalikan response 200.
- Phase berikutnya: test per controller dan model.
- Jalankan test dengan `php artisan test --compact`.

---

## 9. Performance Rules

- Semua gambar harus dioptimasi sebelum dimasukkan ke `public/`.
- Gunakan format WebP jika memungkinkan.
- Hindari animasi yang berat di mobile (gunakan `prefers-reduced-motion` media query).
- Lazy load gambar proyek (`loading="lazy"`).

---

## 10. Accessibility Rules

- Semua gambar harus memiliki `alt` attribute yang deskriptif.
- Gunakan HTML semantic: `<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`, `<article>`.
- Warna teks harus memenuhi WCAG AA contrast ratio minimum.
- Interactive elements harus fokusable dan memiliki focus style yang jelas.
- Gunakan `aria-label` untuk icon-only buttons.
