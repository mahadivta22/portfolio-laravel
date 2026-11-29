# DESIGN SYSTEM
## Maha Divta Sembiring — Personal Developer Portfolio

> **Version:** 2.0 — Finalized
> **Last Updated:** November 2026
> **Status:** ✅ Ready for Implementation

---

## 1. Design Concept

**Theme:** Modern Dark Developer Portfolio

**Professional Positioning:** Full-Stack Developer | Front-End Development Focus

Portfolio ini dirancang untuk tampil profesional, modern, bersih, interaktif, dan mencerminkan kemampuan Front-End yang kuat. Dark interface dengan aksen biru–ungu memberikan kesan teknologi yang dalam dan elegan.

### Design Principles

| Prinsip         | Penerapan                                                        |
|-----------------|------------------------------------------------------------------|
| **Professional** | Layout terstruktur, tipografi bersih, visual hierarchy kuat      |
| **Modern**       | Dark mode, gradient accent, subtle glow, blur effect             |
| **Clean**        | Whitespace yang cukup, komponen tidak cluttered                  |
| **Interactive**  | Micro-interaction, smooth hover, scroll-triggered animation      |
| **Consistent**   | Token sistem untuk warna, spacing, dan tipografi                 |

---

## 2. Color Palette

### 2.1 Base Colors (Background & Surface)

| Token                    | Hex         | RGB                | Usage                                 |
|--------------------------|-------------|---------------------|---------------------------------------|
| `--color-bg-base`        | `#080D1A`   | 8, 13, 26           | Background utama seluruh halaman      |
| `--color-bg-surface`     | `#10182B`   | 16, 24, 43          | Card, section alt, input bg           |
| `--color-bg-elevated`    | `#141E33`   | 20, 30, 51          | Navbar, elevated card, modal          |
| `--color-bg-muted`       | `#1A2340`   | 26, 35, 64          | Muted panel, tooltip bg               |
| `--color-border-subtle`  | `#1E2A45`   | 30, 42, 69          | Divider, subtle card border           |
| `--color-border-default` | `#243050`   | 36, 48, 80          | Card border default                   |
| `--color-border-hover`   | `#2563EB40` | 37, 99, 235, 0.25   | Card border on hover (blue tint)      |

### 2.2 Accent Colors

| Token                     | Hex         | Usage                                      |
|---------------------------|-------------|---------------------------------------------|
| `--color-accent-blue`     | `#2563EB`   | Primary accent, links, CTA button           |
| `--color-accent-blue-light`| `#3B82F6`  | Hover state blue, badge text                |
| `--color-accent-indigo`   | `#4F46E5`   | Gradient midpoint                           |
| `--color-accent-purple`   | `#8B5CF6`   | Secondary accent, gradient end              |
| `--color-accent-purple-light`| `#A78BFA` | Hover state purple                         |
| `--color-accent-cyan`     | `#06B6D4`   | Tech badge highlight, special tags          |

### 2.3 Text Colors

| Token                    | Hex         | Usage                                      |
|--------------------------|-------------|---------------------------------------------|
| `--color-text-primary`   | `#F8FAFC`   | Heading utama, nama, judul besar            |
| `--color-text-secondary` | `#94A3B8`   | Body text, deskripsi, paragraf              |
| `--color-text-muted`     | `#64748B`   | Placeholder, caption, metadata              |
| `--color-text-disabled`  | `#334155`   | Disabled state                              |
| `--color-text-accent`    | `#60A5FA`   | Link aktif, highlighted text                |
| `--color-text-on-accent` | `#FFFFFF`   | Teks di atas button gradient                |

### 2.4 Status Colors

| Token                   | Hex         | Usage                        |
|-------------------------|-------------|-------------------------------|
| `--color-status-success`| `#22C55E`   | Success indicator             |
| `--color-status-warning`| `#F59E0B`   | Warning badge                 |
| `--color-status-error`  | `#EF4444`   | Error state                   |
| `--color-status-info`   | `#06B6D4`   | Info badge                    |

### 2.5 Gradient Presets

```css
/* Primary Gradient — CTA button, hero heading, accent element */
--gradient-primary: linear-gradient(135deg, #2563EB 0%, #4F46E5 50%, #8B5CF6 100%);

/* Primary Gradient (horizontal) — progress bar, underline */
--gradient-primary-h: linear-gradient(90deg, #2563EB, #8B5CF6);

/* Subtle Gradient — card border glow, background tint */
--gradient-subtle: linear-gradient(135deg, rgba(37,99,235,0.15) 0%, rgba(139,92,246,0.15) 100%);

/* Hero Text Gradient — animated gradient pada hero name */
--gradient-text: linear-gradient(135deg, #60A5FA, #A78BFA, #60A5FA);

/* Radial Glow — background decorative blob */
--gradient-glow-blue: radial-gradient(circle at center, rgba(37,99,235,0.2) 0%, transparent 70%);
--gradient-glow-purple: radial-gradient(circle at center, rgba(139,92,246,0.2) 0%, transparent 70%);
```

### 2.6 CSS Custom Properties — Full Token Sheet

```css
/* resources/css/app.css — letakkan di dalam @theme {} atau :root {} */

:root {
  /* Background */
  --color-bg-base:        #080D1A;
  --color-bg-surface:     #10182B;
  --color-bg-elevated:    #141E33;
  --color-bg-muted:       #1A2340;

  /* Border */
  --color-border-subtle:  #1E2A45;
  --color-border-default: #243050;
  --color-border-hover:   rgba(37, 99, 235, 0.25);
  --color-border-accent:  rgba(37, 99, 235, 0.5);

  /* Accent */
  --color-accent-blue:        #2563EB;
  --color-accent-blue-light:  #3B82F6;
  --color-accent-indigo:      #4F46E5;
  --color-accent-purple:      #8B5CF6;
  --color-accent-purple-light:#A78BFA;
  --color-accent-cyan:        #06B6D4;

  /* Text */
  --color-text-primary:   #F8FAFC;
  --color-text-secondary: #94A3B8;
  --color-text-muted:     #64748B;
  --color-text-disabled:  #334155;
  --color-text-accent:    #60A5FA;
  --color-text-on-accent: #FFFFFF;

  /* Status */
  --color-status-success: #22C55E;
  --color-status-warning: #F59E0B;
  --color-status-error:   #EF4444;
  --color-status-info:    #06B6D4;

  /* Gradients */
  --gradient-primary:    linear-gradient(135deg, #2563EB 0%, #4F46E5 50%, #8B5CF6 100%);
  --gradient-primary-h:  linear-gradient(90deg, #2563EB, #8B5CF6);
  --gradient-text:       linear-gradient(135deg, #60A5FA, #A78BFA, #60A5FA);
  --gradient-subtle:     linear-gradient(135deg, rgba(37,99,235,0.15), rgba(139,92,246,0.15));
}
```

---

## 3. Typography

### 3.1 Font Family

| Role        | Font               | Source                                        |
|-------------|---------------------|-----------------------------------------------|
| **Primary** | Plus Jakarta Sans   | Google Fonts CDN (via `<link>` di `app.blade.php`) |
| **Mono**    | ui-monospace        | System fallback                               |

> ⚠️ **Catatan Font:** Vite saat ini dikonfigurasi dengan Instrument Sans via Bunny CDN.
> Plus Jakarta Sans akan ditambahkan sebagai `<link>` Google Fonts di layout Blade — **tanpa mengubah `vite.config.js`**.

```html
<!-- Ditambahkan di <head> layouts/app.blade.php -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
```

```css
/* app.css — override font-sans untuk Plus Jakarta Sans */
@theme {
  --font-sans: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
}
```

### 3.2 Type Scale

| Level          | Tailwind Class      | Size (mobile) | Size (desktop) | Weight      | Line Height | Usage                      |
|----------------|---------------------|---------------|----------------|-------------|-------------|----------------------------|
| **Display**    | `text-5xl`→`text-7xl` | 48px       | 72px           | 700–800     | 1.1         | Hero title (nama)          |
| **Hero Sub**   | `text-xl`→`text-2xl`  | 20px       | 24px           | 400–500     | 1.5         | Hero subtitle (posisi)     |
| **H1**         | `text-3xl`→`text-4xl` | 30px       | 36px           | 700         | 1.2         | Section heading            |
| **H2**         | `text-2xl`→`text-3xl` | 24px       | 30px           | 600         | 1.3         | Sub-heading dalam section  |
| **H3**         | `text-xl`→`text-2xl`  | 20px       | 24px           | 600         | 1.4         | Card title, item title     |
| **Body Large** | `text-lg`             | 18px       | 18px           | 400         | 1.75        | Intro paragraph, tagline   |
| **Body**       | `text-base`           | 16px       | 16px           | 400         | 1.6         | General body text          |
| **Small**      | `text-sm`             | 14px       | 14px           | 400–500     | 1.5         | Caption, label, metadata   |
| **XS**         | `text-xs`             | 12px       | 12px           | 400–500     | 1.5         | Badge, tag, timestamp      |
| **Nav**        | `text-sm`             | 14px       | 14px           | 500         | 1           | Navigation links           |

### 3.3 Letter Spacing & Tracking

| Element          | Class              | Value  |
|------------------|--------------------|--------|
| Hero display     | `tracking-tight`   | -0.025em |
| Section heading  | `tracking-tight`   | -0.025em |
| Body text        | `tracking-normal`  | 0em    |
| Nav links        | `tracking-wide`    | 0.025em |
| Badge / label    | `tracking-widest`  | 0.1em  |
| Section eyebrow  | `tracking-widest uppercase` | 0.1em |

### 3.4 Font Weights Used

| Weight | Value | Usage                           |
|--------|-------|---------------------------------|
| Light  | 300   | Tagline, subtitle kecil         |
| Regular| 400   | Body text                       |
| Medium | 500   | Nav link, label                 |
| SemiBold | 600 | Card title, sub-heading         |
| Bold   | 700   | Section heading, button text    |
| ExtraBold | 800 | Hero display name              |

---

## 4. Layout System

### 4.1 Container

```css
/* Max-width container — digunakan di semua section */
.container-portfolio {
  width: 100%;
  max-width: 1200px;   /* xl: gunakan max-w-[1200px] */
  margin-left: auto;
  margin-right: auto;
  padding-left: 1.5rem;   /* px-6 */
  padding-right: 1.5rem;  /* px-6 */
}

/* Responsive padding override */
/* md: px-8  (32px) */
/* lg: px-12 (48px) */
```

| Breakpoint | Container Max-Width | Horizontal Padding |
|------------|---------------------|--------------------|
| Default (mobile) | 100%        | 24px (px-6)        |
| `md` (768px)     | 100%        | 32px (px-8)        |
| `lg` (1024px)    | 100%        | 48px (px-12)       |
| `xl` (1280px)    | 1200px      | 48px (px-12)       |

### 4.2 Section Spacing

| Element                | Mobile     | Desktop     | Tailwind                   |
|------------------------|------------|-------------|----------------------------|
| Section vertical padding| 64px (py-16) | 96px (py-24) | `py-16 lg:py-24`         |
| Section gap (between)  | 64px       | 96px        | `gap-16 lg:gap-24`         |
| Section inner gap      | 48px       | 64px        | `gap-12 lg:gap-16`         |
| Component gap          | 32px       | 48px        | `gap-8 lg:gap-12`          |
| Card internal padding  | 24px       | 32px        | `p-6 lg:p-8`               |
| Card gap               | 16px       | 24px        | `gap-4 lg:gap-6`           |

### 4.3 Grid System

```
Mobile    : 1 kolom
Tablet    : 2 kolom
Desktop   : 3 kolom (default), 4 kolom (skill badges)
```

| Grid Usage        | Mobile | Tablet (`md`) | Desktop (`lg`) | Tailwind                              |
|-------------------|--------|----------------|-----------------|---------------------------------------|
| Projects grid     | 1 col  | 2 col          | 3 col           | `grid-cols-1 md:grid-cols-2 lg:grid-cols-3` |
| Skills category   | 1 col  | 2 col          | 3 col           | `grid-cols-1 md:grid-cols-2 lg:grid-cols-3` |
| Contact cards     | 1 col  | 2 col          | 2 col           | `grid-cols-1 md:grid-cols-2`          |
| Hero layout       | stack  | stack          | 2 col (60/40)   | `flex-col lg:flex-row`                |
| About layout      | stack  | stack          | 2 col (50/50)   | `flex-col lg:flex-row`                |

### 4.4 Border Radius

| Token     | Value  | Tailwind       | Usage                              |
|-----------|--------|----------------|------------------------------------|
| `none`    | 0px    | `rounded-none` | Full-bleed element                 |
| `sm`      | 4px    | `rounded-sm`   | Tag kecil, input                   |
| `md`      | 6px    | `rounded-md`   | Button, badge                      |
| `lg`      | 8px    | `rounded-lg`   | Card kecil, skill item             |
| `xl`      | 12px   | `rounded-xl`   | Card standard                      |
| `2xl`     | 16px   | `rounded-2xl`  | Card besar, section panel          |
| `full`    | 9999px | `rounded-full` | Avatar, pill badge, toggle         |

### 4.5 Responsive Breakpoints

| Name   | Min Width | Device                  | Layout Behavior                    |
|--------|-----------|-------------------------|------------------------------------|
| (base) | 0px       | Mobile (< 640px)        | 1 kolom, stacked, hamburger nav    |
| `sm`   | 640px     | Mobile landscape / small tablet | 1–2 kolom                 |
| `md`   | 768px     | Tablet portrait         | 2 kolom, nav bar visible           |
| `lg`   | 1024px    | Tablet landscape / Desktop kecil | 2–3 kolom, full layout   |
| `xl`   | 1280px    | Desktop standar         | Full layout, max-width container   |
| `2xl`  | 1536px    | Desktop besar           | Sama, hanya lebih luas             |

---

## 5. Component Design Guidelines

### 5.1 Navbar

**Behavior:**
- Fixed top, full width, z-index 50
- Transparent saat di atas hero, solid saat scroll
- Backdrop blur aktif setelah scroll threshold

**Visual:**
- Background: `rgba(8, 13, 26, 0.85)` + `backdrop-filter: blur(12px)`
- Border bottom: `1px solid #1E2A45` (hanya saat scrolled)
- Height: `64px` (desktop), `56px` (mobile)

**Layout:**
- Logo / nama di kiri
- Nav links di tengah/kanan (desktop)
- Hamburger menu di kanan (mobile)

**Nav Links:**
- Font: 14px, weight 500, `tracking-wide`
- Color: `--color-text-secondary` default → `--color-text-primary` hover
- Active: gradient underline `2px` di bawah
- Hover transition: `color 200ms ease`

**Mobile Nav:**
- Full-screen atau slide-down panel
- Background: `--color-bg-elevated`
- Links vertikal, ukuran lebih besar (`text-lg`)
- Tutup dengan tombol ✕ atau klik di luar

```
Desktop: [Logo / Name]              [About  Skills  Projects  Contact]  [Hire Me ↗]
Mobile:  [Logo / Name]                                                   [☰]
         ↕ expanded:
         [About] [Skills] [Projects] [Contact] [Hire Me]
```

---

### 5.2 Buttons

#### Primary Button
```
Background  : var(--gradient-primary)
Text        : #FFFFFF, font-weight 600
Padding     : px-6 py-3 (desktop) | px-5 py-2.5 (mobile)
Border Radius: rounded-lg
Shadow      : 0 4px 15px rgba(37, 99, 235, 0.3)
Hover       : brightness-110 + shadow intensified
Active      : scale(0.98)
Transition  : all 300ms ease
```

#### Secondary (Outline) Button
```
Background  : transparent
Border      : 1px solid var(--color-accent-blue)
Text        : var(--color-accent-blue), font-weight 600
Padding     : px-6 py-3
Border Radius: rounded-lg
Hover       : bg rgba(37,99,235,0.1), border brighter
Transition  : all 300ms ease
```

#### Ghost Button
```
Background  : transparent
Border      : none
Text        : var(--color-text-secondary)
Hover       : text-primary + bg rgba(255,255,255,0.05)
Transition  : all 200ms ease
```

#### Icon Button
```
Width/Height : 40px × 40px (rounded-full)
Background  : var(--color-bg-surface)
Border      : 1px solid var(--color-border-default)
Hover       : border-accent + glow
```

---

### 5.3 Project Card

```
Background    : var(--color-bg-surface)
Border        : 1px solid var(--color-border-default)
Border Radius : rounded-xl (12px)
Padding       : p-6
Shadow        : 0 4px 24px rgba(0,0,0,0.3)

Hover:
  Border      : var(--color-border-hover)
  Shadow      : 0 0 0 1px rgba(37,99,235,0.3), 0 8px 32px rgba(37,99,235,0.1)
  Transform   : translateY(-4px)
  Transition  : all 300ms ease

Layout:
  ┌─────────────────────────────┐
  │  [Project Image / Preview]  │  ← aspect-video, rounded-lg, object-cover
  │─────────────────────────────│
  │  [Category Badge]            │  ← xs, tracking-widest, cyan accent
  │  [Project Title]             │  ← H3, text-primary, font-semibold
  │  [Short Description]         │  ← text-sm, text-secondary, 2–3 lines
  │                               │
  │  [Tech Stack Badges]         │  ← row of tech badges
  │                               │
  │  [GitHub ↗]  [Live Demo ↗]  │  ← ghost + outline button
  └─────────────────────────────┘
```

---

### 5.4 Skill Card (Category Group)

```
Background    : var(--color-bg-surface)
Border        : 1px solid var(--color-border-subtle)
Border Radius : rounded-2xl (16px)
Padding       : p-6 lg:p-8

Header:
  Icon        : 24px SVG, accent color
  Title       : H3, font-semibold, text-primary

Skills List:
  Layout      : flex-wrap, gap-2
  Item        : Technology Badge (lihat 5.6)

Hover:
  Border      : gradient border subtle
  Transition  : border-color 300ms ease
```

---

### 5.5 Section Heading

```
Layout        : flex-col, text-center (default) | text-left (optional prop)

Eyebrow Text:
  Font        : xs, tracking-widest, uppercase
  Color       : var(--color-accent-blue-light)
  Margin      : mb-3

Main Title:
  Font        : H1 scale (3xl→4xl), font-bold, text-primary
  Gradient    : optional — gradient text pada kata kunci

Subtitle:
  Font        : body-large, text-secondary
  Max Width   : max-w-2xl (jika text-center)
  Margin      : mt-4

Accent Line:
  Width       : 60px
  Height      : 3px
  Background  : var(--gradient-primary-h)
  Border Radius: rounded-full
  Margin      : mt-6 auto (center) | mt-6 (left)
```

**Blade Props:**
```php
@props([
    'eyebrow' => null,
    'title'   => '',
    'subtitle'=> null,
    'align'   => 'center',   // 'center' | 'left'
])
```

---

### 5.6 Technology Badge

```
Padding       : px-3 py-1 (default) | px-2 py-0.5 (compact)
Border Radius : rounded-md (default) | rounded-full (pill variant)
Font          : text-xs, font-medium, tracking-wide

Variants:
  default     : bg-blue-500/10, text-blue-400, border border-blue-500/20
  purple      : bg-purple-500/10, text-purple-400, border border-purple-500/20
  cyan        : bg-cyan-500/10, text-cyan-400, border border-cyan-500/20
  neutral     : bg-white/5, text-secondary, border border-white/10
```

---

### 5.7 Contact Card

```
Background    : var(--color-bg-surface)
Border        : 1px solid var(--color-border-default)
Border Radius : rounded-xl
Padding       : p-6
Layout        : flex, items-center, gap-4

Icon Container:
  Size        : 48px × 48px
  Background  : gradient subtle
  Border Radius: rounded-lg
  Icon        : 24px SVG, accent color

Content:
  Label       : text-sm, text-muted, uppercase, tracking-widest
  Value       : text-base, font-medium, text-primary

Hover:
  Border      : var(--color-border-hover)
  Icon bg     : brighter gradient
  Transition  : all 300ms ease
```

---

### 5.8 Footer

```
Background    : var(--color-bg-elevated)
Border Top    : 1px solid var(--color-border-subtle)
Padding       : py-8 (mobile) | py-12 (desktop)

Layout (desktop):
  Left        : Logo + tagline singkat
  Center      : Nav links horizontal
  Right       : Social media icons

Layout (mobile): stacked, text-center

Copyright:
  Font        : text-sm, text-muted
  Position    : below main content, border-top, pt-6

Social Icons:
  Style       : Icon Button (lihat 5.2)
  Size        : 36px × 36px
```

---

### 5.9 Timeline Item (Experience & Education)

```
Layout:
  Left side   : dot + vertical line
  Right side  : content card

Dot:
  Size        : 12px × 12px, rounded-full
  Color       : var(--gradient-primary)
  Border      : 2px solid var(--color-bg-base) (isolasi dari line)

Vertical Line:
  Width       : 2px
  Background  : var(--color-border-default)
  Position    : left-[5px], top-0 to bottom-0

Content Card:
  Background  : var(--color-bg-surface)
  Border      : 1px solid var(--color-border-subtle)
  Border Radius: rounded-xl
  Padding     : p-5 lg:p-6

  Header:
    Role/Degree : H3, font-semibold, text-primary
    Company/Inst: text-sm, text-accent, font-medium
    Period      : text-xs, text-muted, float-right (desktop)

  Body:
    Description : text-sm, text-secondary
    Tech/Courses: flex-wrap badges (compact variant)
```

---

## 6. Shadow & Glow System

```css
/* Shadows */
--shadow-card:      0 4px 24px rgba(0, 0, 0, 0.3);
--shadow-elevated:  0 8px 32px rgba(0, 0, 0, 0.4);
--shadow-navbar:    0 1px 20px rgba(0, 0, 0, 0.5);

/* Glow (hover states) */
--glow-blue:    0 0 0 1px rgba(37,99,235,0.3), 0 8px 32px rgba(37,99,235,0.15);
--glow-purple:  0 0 0 1px rgba(139,92,246,0.3), 0 8px 32px rgba(139,92,246,0.15);
--glow-button:  0 4px 15px rgba(37,99,235,0.4);

/* Navbar blur */
--navbar-bg:    rgba(8, 13, 26, 0.85);
--navbar-blur:  blur(12px);
```

---

## 7. Animation System

### 7.1 Global Transition Defaults

```css
/* Durasi */
--duration-fast:   150ms;   /* micro feedback (ripple, active) */
--duration-base:   300ms;   /* hover, color, border */
--duration-medium: 500ms;   /* entrance, transform */
--duration-slow:   700ms;   /* scroll reveal, staggered */

/* Easing */
--ease-default:    cubic-bezier(0.4, 0, 0.2, 1);  /* ease-in-out */
--ease-out:        cubic-bezier(0, 0, 0.2, 1);     /* snappy exit */
--ease-spring:     cubic-bezier(0.34, 1.56, 0.64, 1); /* springy pop */
```

### 7.2 Defined Animations

#### Fade In Up (Section Entrance)
```css
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(32px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
/* Duration: 600ms, Easing: ease-out */
/* Triggered: Intersection Observer (threshold: 0.15) */
/* Stagger: 100ms per child element */
```

#### Scroll Reveal
```css
/* Initial state (sebelum masuk viewport) */
.reveal {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 600ms ease-out, transform 600ms ease-out;
}
.reveal.is-visible {
  opacity: 1;
  transform: translateY(0);
}
/* Stagger children: delay 100ms, 200ms, 300ms, ... */
```

#### Floating Hero Elements
```css
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50%       { transform: translateY(-12px); }
}
/* Duration: 4s, Timing: ease-in-out, Iteration: infinite */
/* Variasi: float-slow (6s), float-fast (3s) */
/* Gunakan untuk: decorative blob, avatar ring, background orb */
```

#### Hover Lift (Cards)
```css
.card-hover {
  transition: transform 300ms ease, box-shadow 300ms ease, border-color 300ms ease;
}
.card-hover:hover {
  transform: translateY(-4px);
  box-shadow: var(--glow-blue);
  border-color: var(--color-border-hover);
}
```

#### Gradient Glow (Button & Accent)
```css
@keyframes gradientShift {
  0%   { background-position: 0% 50%; }
  50%  { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
/* Background-size: 200% 200% */
/* Duration: 3s, Timing: ease, Iteration: infinite */
/* Gunakan untuk: hero name gradient text, button primary hover */
```

#### Gradient Text (Hero Name)
```css
.gradient-text {
  background: var(--gradient-text);
  background-size: 200% auto;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  animation: gradientShift 4s ease infinite;
}
```

#### Smooth Scroll
```css
html {
  scroll-behavior: smooth;
}
/* Offset untuk fixed navbar: scroll-padding-top: 80px */
```

#### Button Transition
```css
.btn {
  transition: transform var(--duration-fast) var(--ease-spring),
              box-shadow var(--duration-base) var(--ease-default),
              background-color var(--duration-base) var(--ease-default),
              border-color var(--duration-base) var(--ease-default);
}
.btn:hover {
  transform: translateY(-2px);
}
.btn:active {
  transform: scale(0.98) translateY(0);
}
```

#### Navbar Scroll Transition
```css
/* Navbar berubah dari transparent ke solid saat scroll */
.navbar {
  transition: background-color 300ms ease,
              border-color 300ms ease,
              backdrop-filter 300ms ease;
}
```

### 7.3 Stagger Animation (JS Pattern)

```javascript
// Gunakan di app.js — trigger via Intersection Observer
const revealElements = document.querySelectorAll('.reveal');

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry, index) => {
    if (entry.isIntersecting) {
      setTimeout(() => {
        entry.target.classList.add('is-visible');
      }, index * 100); // 100ms stagger
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });

revealElements.forEach(el => observer.observe(el));
```

### 7.4 Prefers-Reduced-Motion

```css
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }

  .gradient-text {
    animation: none;
    background-size: 100% auto;
  }

  .float {
    animation: none;
  }
}
```

---

## 8. Responsive Guidelines

### 8.1 Navigation Behavior

| Breakpoint | Behavior                                                     |
|------------|--------------------------------------------------------------|
| Mobile     | Hamburger icon (☰), menu hidden by default, full overlay saat open |
| `md`       | Horizontal nav links mulai tampil                            |
| `lg`+      | Full navbar dengan CTA button                                |

### 8.2 Section Layout Behavior

| Section      | Mobile               | Tablet (`md`)         | Desktop (`lg`+)         |
|--------------|----------------------|-----------------------|--------------------------|
| **Hero**     | Stack (teks atas)    | Stack                 | 2-col (teks kiri, visual kanan) |
| **About**    | Stack                | Stack                 | 2-col (50/50)            |
| **Skills**   | 1 col                | 2 col                 | 3 col                    |
| **Experience** | Full width timeline | Full width timeline   | Timeline dengan lebih lebar content |
| **Education** | Full width timeline | Full width timeline   | Timeline dengan lebih lebar content |
| **Projects** | 1 col                | 2 col                 | 3 col                    |
| **Contact**  | Stack                | 2 col                 | 2 col + form              |
| **Footer**   | Stack, center        | Stack, center         | 3-col horizontal         |

### 8.3 Typography Responsive Scaling

```
Hero Display  : text-4xl sm:text-5xl lg:text-6xl xl:text-7xl
Section H1    : text-2xl sm:text-3xl lg:text-4xl
Section H2    : text-xl sm:text-2xl lg:text-3xl
Body Large    : text-base sm:text-lg
Nav           : text-sm (semua breakpoint)
```

### 8.4 Touch & Mobile Considerations

- Minimum tap target: `44px × 44px`
- Hamburguer menu mudah dijangkau (kanan atas)
- Swipe gesture tidak digunakan (tidak perlu library)
- Card tidak memiliki hover-only state — pastikan info juga tampil tanpa hover

---

## 9. Icon Strategy

### Source
Semua icon menggunakan **SVG inline** — tanpa library tambahan.

### Icon Sets Digunakan

| Kategori         | Icon                              |
|------------------|-----------------------------------|
| Social           | GitHub, LinkedIn, Email (SVG custom) |
| Navigation       | Hamburger, Close (✕), Arrow       |
| UI               | External link, Copy, Check        |
| Technology logos | HTML5, CSS3, JS, Laravel, PHP, Tailwind, Vue, React, MySQL, Git (SVG inline) |
| Section          | Code, Briefcase, GraduationCap, FolderOpen, Mail |

### Ukuran Standar

| Context       | Size      | Tailwind        |
|---------------|-----------|-----------------|
| Nav icon      | 20px      | `w-5 h-5`       |
| Button icon   | 16px      | `w-4 h-4`       |
| Card icon     | 24px      | `w-6 h-6`       |
| Section icon  | 32px      | `w-8 h-8`       |
| Contact icon  | 24px      | `w-6 h-6`       |
| Social icon   | 20px      | `w-5 h-5`       |

---

## 10. Decisions Pending Approval

Berikut keputusan desain yang memerlukan konfirmasi Anda sebelum implementasi:

| # | Keputusan | Opsi A (Default) | Opsi B (Alternatif) |
|---|-----------|-----------------|---------------------|
| 1 | **Font** | Plus Jakarta Sans (Google Fonts CDN) | Tetap Instrument Sans (sudah setup) |
| 2 | **Hero layout** | 2-col: teks kiri, visual kanan (avatar/ilustrasi) | 1-col center dengan nama besar |
| 3 | **Hero visual** | Avatar foto profil dengan gradient ring | Ilustrasi kode / abstrak |
| 4 | **Projects display** | Grid 3 kolom | Grid 2 kolom + featured 1 card besar |
| 5 | **Contact section** | Form + social links | Hanya social links & email (Phase 1 static) |
| 6 | **Navbar CTA** | Tombol "Hire Me" di navbar | Tanpa CTA di navbar |
| 7 | **Background decor** | Gradient blob / radial glow di background | Tanpa dekorasi background |

> ⚠️ Semua item di atas perlu konfirmasi sebelum Milestone 1.2 dimulai.
