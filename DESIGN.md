# DESIGN.md — PayNet (PT Maintek Juara Intisolusi)

## Identity & Character
- **Product**: PayNet — sistem manajemen pelanggan, penagihan, dan pembayaran internet ISP.
- **Audience**: Tim Finance, Administrator, HRD, dan Direktur yang bekerja cepat dengan data pelanggan, tagihan, dan laporan keuangan harian.
- **Tone**: Tegas, terstruktur, tenang, dan dapat dipercaya. Tidak dekoratif.
- **Dial**: `ENERGY 1 / RHYTHM 2 / MOTION 1`

## Color System (WCAG AA Verified)
- **Core Neutrals**:
  - Canvas: `#F4F6F9`
  - Surface / Card: `#FFFFFF`
  - Primary Text: `#1E293B` (14.63:1 on white)
  - Secondary / Muted Text: `#475569` (7.58:1 on white)
  - Border: `#CBD5E1` (divider), `#94A3B8` (form control boundary, >= 3:1)
- **Core Brand & Accent (2 core + 1 accent)**:
  - Primary Navy (`--paynet-primary`): `#0F3D7A` (10.67:1 with `#FFFFFF`)
  - Accent Blue (`--paynet-accent`): `#0B5ED7` (5.84:1 with `#FFFFFF`)
- **Semantic Status (paired with text/icons, never color-only)**:
  - Success: `#157347` (5.87:1 with `#FFFFFF`)
  - Danger: `#B02A37` (6.50:1 with `#FFFFFF`)
  - Warning surface: `#FEF3C7` with `#1E293B` text (13.14:1)

## Typography
- **Font**: `'Source Sans 3', 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif` — jelas untuk angka tagihan, tabel padat, dan form operasional.
- **Tabular numbers**: `font-variant-numeric: tabular-nums` pada angka nominal Rupiah dan metrik agar kolom angka sejajar.

## Radii, Elevation & Motion
- **Radii**: `8px` untuk card, `6px` untuk input & tombol, `4px` untuk badge status. Tidak ada pill-shape menyeluruh.
- **Elevation**: Card duduk rata di canvas dengan border `1px solid #E2E8F0` dan bayangan minimal; fokus ring `3px solid rgba(11, 94, 215, 0.35)` untuk aksesibilitas keyboard.
- **Motion**: `MOTION 1` — hanya transisi state hover/focus ringan (`0.15s ease`), dinonaktifkan otomatis pada `prefers-reduced-motion: reduce`.
