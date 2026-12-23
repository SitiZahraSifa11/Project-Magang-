# Admin Dashboard Design System

## 1. Design direction

**Nama konsep:** Modern Minimalist Admin Dashboard  
**Referensi:** Jobgio Admin Dashboard  
**Karakter:** Minimal, clean, professional, spacious, soft, structured.

Desain menggunakan kontras antara:
- Sidebar putih (`#FFFFFF`).
- Canvas utama abu-abu terang (`#F3F3F3`).
- Card putih (`#FFFFFF`).
- Teks hitam (`#171717`) dan abu-abu (`#595959` / `#777777`).
- Aksen hitam (`#171717`) untuk navigasi aktif dan aksi utama.

Tujuan desain adalah meningkatkan keterbacaan, hierarki informasi, dan konsistensi visual tanpa mengubah fungsi aplikasi.

## 2. Color palette

| Token | Nilai | Penggunaan |
| --- | --- | --- |
| `--app-bg` | `#F3F3F3` | Background utama |
| `--surface` | `#FFFFFF` | Card, sidebar, modal |
| `--surface-muted` | `#F8F8F8` | Area sekunder |
| `--text-primary` | `#171717` | Judul dan teks utama |
| `--text-secondary` | `#595959` | Deskripsi dan metadata (WCAG AA 7.00:1 di atas putih) |
| `--text-muted` | `#737373` | Placeholder dan teks tersier |
| `--border` | `#EAEAEA` | Border dan divider |
| `--accent` | `#171717` | Tombol utama dan menu aktif |
| `--accent-foreground` | `#FFFFFF` | Teks di atas accent |
| `--success-bg` | `#EAF5EE` | Background status berhasil/aktif |
| `--success-text` | `#34734B` | Teks status berhasil/aktif |
| `--warning-bg` | `#FFF4DF` | Background status pending |
| `--warning-text` | `#85580A` | Teks status pending (WCAG AA >= 4.5:1 di `#FFF4DF`) |
| `--danger-bg` | `#FCECEC` | Background status gagal/expired |
| `--danger-text` | `#A84646` | Teks status gagal/expired |
| `--info-bg` | `#EDF2FA` | Background status informasi |
| `--info-text` | `#49658D` | Teks status informasi |

## 3. Typography

- Font: system sans-serif stack / Source Sans Pro yang tersedia di proyek.
- Page title: `22-26px`, weight `600-700`, line-height `1.25`.
- Section title: `16-18px`, weight `600`.
- Card value: `24-30px`, weight `600-700`, `tabular-nums`.
- Body & Navigation: `13-14px`, weight `400-500`, line-height `1.5`.
- Table header: `11-12px`, weight `600`, warna sekunder.

## 4. Radius, border, dan shadow

- Main dashboard panel & statistic card: `18px`
- Sidebar active item & badge: `999px` (pill)
- Button & input: `11px`
- Modal: `18-20px`
- Border default: `1px solid #EAEAEA`
- Shadow card: `0 2px 12px rgba(0, 0, 0, 0.025)`
- Shadow overlay: `0 8px 28px rgba(0, 0, 0, 0.08)`

## 5. App layout & Sidebar

- Desktop: sidebar putih (`#FFFFFF`) di sisi kiri dengan border kanan tipis `#EAEAEA`, main content `#F3F3F3` di sisi kanan dengan padding `24-28px`.
- Tablet & Mobile: sidebar collapse / drawer overlay, padding konten `16px`, kartu stack 1-2 kolom, tabel scroll horizontal di dalam wrapper `.table-responsive` tanpa overflow halaman.
- Menu aktif: pill hitam (`#171717`) dengan teks dan ikon putih (`#FFFFFF`).
- Menu nonaktif: transparan dengan teks abu-abu gelap (`#404040`), hover `#F8F8F8`.
