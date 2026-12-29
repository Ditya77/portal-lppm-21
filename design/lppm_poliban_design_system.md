---
name: "LPPM Poliban Academic Portal"
description: "Sistem desain akademik modern, bersih, dan berkontras tinggi untuk Portal Penelitian dan Pengabdian kepada Masyarakat Politeknik Negeri Banjarmasin."
---

## Overview

Sistem desain ini dirancang untuk Portal LPPM Politeknik Negeri Banjarmasin (Poliban) dengan karakter **akademik modern**, **bersih**, dan **berkontras tinggi**. Target penggunanya mencakup dosen peneliti, mitra pengabdian masyarakat, sivitas akademika, serta pengelola/admin hibah. Antarmuka harus terasa kredibel, terstruktur, dan mudah dipindai baik pada layar ponsel 360px maupun desktop 1366px.

Pendekatan visual memadukan **Corporate / Modern** dan **Minimalism**: ruang putih yang lega, tipografi editorial yang berwibawa untuk judul, huruf sans-serif humanis yang jernih untuk isi dan tabel data, serta hierarki permukaan tonal tanpa bayangan berat.

## Colors

Palet warna berakar pada biru akademis Poliban (`#0F4C81`) yang diturunkan menjadi biru tua berwibawa (`#00355F`) untuk elemen aksi utama dan navigasi, dipadukan dengan aksen kuning-tembaga hangat (`#C97F43`) serta warna status semantik yang tegas untuk lencana skema dan status hibah.

- **Primary:** Biru akademis untuk tombol utama, tautan aktif, dan penanda navigasi.
- **Secondary & Surface:** Abu-abu kebiruan yang bersih dan netral dingin untuk memisahkan bagian konten tanpa garis batas yang ramai.
- **Status Colors:** Hijau (`success`), kuning-amber (`warning`), dan merah (`error`) digunakan secara eksklusif untuk status hibah (`Dibuka`, `Segera Ditutup`, `Ditutup`) serta umpan balik formulir.

```yaml
colors:
  accent: "#C97F43"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#00355F"
    on-primary: "#FFFFFF"
    primary-container: "#0F4C81"
    on-primary-container: "#FFFFFF"
    secondary: "#4F6076"
    on-secondary: "#FFFFFF"
    secondary-container: "#D2E4FF"
    on-secondary-container: "#0A1C30"
    tertiary: "#532800"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#743B00"
    on-tertiary-container: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F9F9FE"
    on-background: "#191C1F"
    surface: "#F9F9FE"
    surface-dim: "#D9DADF"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F3F3F8"
    surface-container: "#EDEDF3"
    surface-container-high: "#E7E8ED"
    surface-container-highest: "#E2E2E7"
    on-surface: "#191C1F"
    surface-variant: "#DEE2ED"
    on-surface-variant: "#42474F"
    outline: "#727780"
    outline-variant: "#C2C7D1"
    inverse-surface: "#2E3034"
    inverse-on-surface: "#F0F0F5"
    inverse-primary: "#A0C9FF"
  dark:
    primary: "#A0C9FF"
    on-primary: "#00325A"
    primary-container: "#0F4C81"
    on-primary-container: "#FFFFFF"
    secondary: "#B6C8E2"
    on-secondary: "#203146"
    secondary-container: "#37485E"
    on-secondary-container: "#D2E4FF"
    tertiary: "#FFB780"
    on-tertiary: "#4E2600"
    tertiary-container: "#743B00"
    on-tertiary-container: "#FFFFFF"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#111317"
    on-background: "#E2E2E7"
    surface: "#111317"
    surface-dim: "#111317"
    surface-bright: "#37393D"
    surface-container-lowest: "#0C0E12"
    surface-container-low: "#191C1F"
    surface-container: "#1D2023"
    surface-container-high: "#282A2E"
    surface-container-highest: "#333539"
    on-surface: "#E2E2E7"
    surface-variant: "#42474F"
    on-surface-variant: "#C2C7D1"
    outline: "#8C919A"
    outline-variant: "#42474F"
    inverse-surface: "#E2E2E7"
    inverse-on-surface: "#2E3034"
    inverse-primary: "#2D6197"
```

## Typography

Sistem tipografi memadukan **Libre Baskerville** untuk judul utama (*headline* dan *display*) guna menghadirkan wibawa akademis, **PT Sans** untuk teks isi, label navigasi, dan kontrol UI demi keterbacaan optimal pada ukuran kecil maupun layar lebar, serta **Source Code Pro** untuk kode skema hibah, nomor SK, dan angka tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Libre Baskerville"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 54px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Libre Baskerville"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Libre Baskerville"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Libre Baskerville"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Libre Baskerville"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "PT Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "PT Sans"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fluid Grid** pada perangkat seluler (`360px`) dengan satu kolom penuh dan padding halaman `16px`, serta bertransisi ke **Fixed-Max-Width Grid** (`max-w-[1280px]`, ideal di `1366px`) dengan 12 kolom pada desktop. Skala spasi berbasis kelipatan `4px` / `8px` menjaga ritme vertikal dan keteraturan antar komponen.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant`). Permukaan bertingkat dari `surface` ke `surface-container-low` dan `surface-container-lowest` (putih bersih untuk kartu konten dan tabel). Hindari bayangan tebal atau efek kaca (*glassmorphism*).

## Shapes

Bahasa bentuk mengutamakan sudut membulat yang moderat dan fungsional: `8px` sebagai standar tombol dan input, `12px` untuk kartu informasi dan modal, serta `full` khusus untuk lencana status (*badge*) dan chip filter.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, terukur, dan bebas dekorasi berlebihan. Perubahan status tombol dan tautan berlangsung seketika (`100ms`), sedangkan kemunculan modal atau panel filter menggunakan perlambatan halus (`220ms`). Seluruh animasi menghormati `prefers-reduced-motion` dan hanya menganimasikan `transform`, `opacity`, atau warna.

```yaml
motion:
  state-change:
    duration: 100ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada suara:** Formal-akademis, lugas, informatif, dan mudah dipahami oleh dosen maupun mitra eksternal.
- **Kapitalisasi:** Gunakan *Title Case* untuk judul halaman, nama skema hibah, dan tajuk bagian; gunakan *Sentence case* untuk paragraf, label formulir, dan deskripsi singkat.
- **Label aksi:** Selalu gunakan frasa kata kerja yang jelas (contoh: `Ajukan Proposal`, `Simpan Data Hibah`, `Lihat Detail Skema`, bukan sekadar `Kirim` atau `OK`).
- **Format angka & tanggal:** Gunakan format mata uang Rupiah (`Rp 75.000.000`) dan tanggal Indonesia (`15 Maret 2026`) dengan angka tabular pada tabel dan kartu.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
