<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start(); // Prevents "headers already sent" errors
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SPK Harga Jual Bakso - UMKM Bakso Onny</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

/* ==========================================================
   CSS VARIABLES — COLOR PALETTE
   Merah Profesional + Kuning Aksen + Putih Bersih
========================================================== */
:root {
    --merah-utama:   #C0392B;
    --merah-gelap:   #A93226;
    --merah-muda:    #E74C3C;
    --merah-bg:      #FDEDED;
    --kuning-utama:  #F39C12;
    --kuning-gelap:  #D68910;
    --kuning-muda:   #FEF3CD;
    --putih:         #FFFFFF;
    --bg-warm:       #FDF8F7;
    --bg-section:    #F9F0EF;
    --teks-utama:    #1A1A2E;
    --teks-muted:    #6B7280;
    --border:        #EDD5D2;
    --hijau:         #27AE60;
    --hijau-bg:      #D5F5E3;
    --shadow-sm:     0 2px 8px rgba(192,57,43,0.08);
    --shadow-md:     0 4px 20px rgba(192,57,43,0.12);
    --radius:        10px;
    --radius-sm:     6px;
}

/* ==========================================================
   GLOBAL RESET & BASE
========================================================== */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Inter', sans-serif;
    background: var(--bg-warm);
    color: var(--teks-utama);
    font-size: 14px;
    line-height: 1.6;
}

/* ==========================================================
   SIDEBAR
========================================================== */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 240px;
    height: 100vh;
    background: linear-gradient(180deg, var(--merah-utama) 0%, var(--merah-gelap) 100%);
    overflow-y: auto;
    z-index: 1000;
    box-shadow: 4px 0 20px rgba(0,0,0,0.15);
}

.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.3); border-radius: 4px; }

.logo {
    color: var(--putih);
    text-align: center;
    padding: 24px 20px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

.logo i {
    font-size: 32px;
    color: var(--kuning-utama);
}

.logo-title {
    font-size: 16px;
    font-weight: 700;
    margin-top: 8px;
    letter-spacing: 0.5px;
}

.logo-sub {
    font-size: 11px;
    color: rgba(255,255,255,0.7);
    margin-top: 2px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgba(255,255,255,0.85);
    text-decoration: none;
    padding: 12px 20px;
    font-size: 13.5px;
    font-weight: 500;
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
}

.sidebar a i {
    font-size: 16px;
    width: 20px;
    text-align: center;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.12);
    color: var(--putih);
    border-left-color: var(--kuning-utama);
}

.sidebar a.active {
    background: rgba(255,255,255,0.18);
    color: var(--putih);
    border-left-color: var(--kuning-utama);
    font-weight: 600;
}

.sidebar a.active i {
    color: var(--kuning-utama);
}

.sidebar-section {
    padding: 14px 20px 6px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.2px;
    color: rgba(255,255,255,0.45);
    text-transform: uppercase;
}

/* ==========================================================
   MAIN CONTENT AREA
========================================================== */
.content {
    margin-left: 240px;
    padding: 28px 30px;
    min-height: 100vh;
}

/* ==========================================================
   TOPBAR
========================================================== */
.topbar {
    background: var(--putih);
    padding: 16px 22px;
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    margin-bottom: 24px;
    border-left: 4px solid var(--merah-utama);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.topbar h5 {
    font-size: 18px;
    font-weight: 700;
    color: var(--teks-utama);
    margin: 0;
}

.topbar small {
    color: var(--teks-muted);
    font-size: 12px;
}

/* ==========================================================
   PAGE CARD
========================================================== */
.page-card {
    background: var(--putih);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    padding: 28px;
    margin-bottom: 24px;
    border: 1px solid var(--border);
}

.page-card h2,
.page-card h3 {
    color: var(--teks-utama);
    font-weight: 700;
    margin-bottom: 6px;
}

.page-card .page-subtitle {
    color: var(--teks-muted);
    font-size: 13px;
    margin-bottom: 20px;
}

.page-divider {
    border: none;
    border-top: 1px solid var(--border);
    margin: 16px 0 22px;
}

/* ==========================================================
   STAT CARDS (Dashboard)
========================================================== */
.stat-card {
    border-radius: var(--radius);
    padding: 22px;
    color: var(--putih);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: -20px;
    right: -20px;
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.12);
    border-radius: 50%;
}

.stat-card::after {
    content: '';
    position: absolute;
    bottom: -30px;
    right: 10px;
    width: 110px;
    height: 110px;
    background: rgba(255,255,255,0.07);
    border-radius: 50%;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}

.stat-card .stat-icon {
    font-size: 28px;
    margin-bottom: 10px;
    display: block;
    opacity: 0.9;
}

.stat-card .stat-number {
    font-size: 36px;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 4px;
}

.stat-card .stat-label {
    font-size: 13px;
    opacity: 0.85;
    font-weight: 500;
}

.stat-merah   { background: linear-gradient(135deg, var(--merah-utama), var(--merah-muda)); }
.stat-kuning  { background: linear-gradient(135deg, var(--kuning-gelap), var(--kuning-utama)); }
.stat-hijau   { background: linear-gradient(135deg, #1E8449, #27AE60); }
.stat-gelap   { background: linear-gradient(135deg, #2C3E50, #34495E); }

/* ==========================================================
   TABLES
========================================================== */
.spk-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
    background: var(--putih);
}

.spk-table th {
    background: var(--merah-utama);
    color: var(--putih);
    padding: 12px 14px;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.spk-table th:first-child { border-radius: 8px 0 0 0; }
.spk-table th:last-child  { border-radius: 0 8px 0 0; }

.spk-table td {
    padding: 11px 14px;
    border-bottom: 1px solid var(--border);
    text-align: center;
    color: var(--teks-utama);
    vertical-align: middle;
}

.spk-table tr:last-child td { border-bottom: none; }

.spk-table tr:nth-child(even) td {
    background: var(--bg-section);
}

.spk-table tr:hover td {
    background: var(--merah-bg);
    transition: background 0.15s ease;
}

.spk-table td.text-left { text-align: left; padding-left: 16px; }

/* ==========================================================
   BUTTONS — GLOBAL CLASSES
========================================================== */
.btn-tambah, .btn-simpan, .btn-edit, .btn-hapus, .btn-batal, .btn-info, .btn-cetak {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border: none;
    border-radius: var(--radius-sm);
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
    line-height: 1.4;
}

.btn-tambah, .btn-simpan {
    background: var(--merah-utama);
    color: var(--putih);
}
.btn-tambah:hover, .btn-simpan:hover {
    background: var(--merah-gelap);
    color: var(--putih);
}

.btn-edit {
    background: var(--kuning-utama);
    color: var(--putih);
    padding: 6px 14px;
    font-size: 12px;
}
.btn-edit:hover {
    background: var(--kuning-gelap);
    color: var(--putih);
}

.btn-hapus {
    background: var(--merah-muda);
    color: var(--putih);
    padding: 6px 14px;
    font-size: 12px;
}
.btn-hapus:hover {
    background: #C0392B;
    color: var(--putih);
}

.btn-batal {
    background: #6B7280;
    color: var(--putih);
}
.btn-batal:hover {
    background: #4B5563;
    color: var(--putih);
}

.btn-info {
    background: #2980B9;
    color: var(--putih);
}
.btn-info:hover {
    background: #1F618D;
    color: var(--putih);
}

.btn-cetak {
    background: var(--teks-utama);
    color: var(--putih);
}
.btn-cetak:hover {
    background: #374151;
    color: var(--putih);
}

/* ==========================================================
   FORM ELEMENTS
========================================================== */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--teks-utama);
    font-size: 13.5px;
}

.form-group input[type="text"],
.form-group input[type="number"],
.form-group input[type="password"],
.form-group input[type="email"],
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    color: var(--teks-utama);
    background: var(--putih);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    outline: none;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: var(--merah-utama);
    box-shadow: 0 0 0 3px rgba(192,57,43,0.12);
}

.form-group input[readonly],
.form-group input[disabled] {
    background: var(--bg-section);
    color: var(--teks-muted);
    cursor: not-allowed;
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.form-group select {
    cursor: pointer;
}

.form-group .field-hint {
    font-size: 12px;
    color: var(--teks-muted);
    margin-top: 4px;
}

.form-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
}

/* ==========================================================
   BADGES
========================================================== */
.badge-benefit {
    display: inline-block;
    background: var(--hijau-bg);
    color: #1E8449;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.badge-cost {
    display: inline-block;
    background: var(--merah-bg);
    color: var(--merah-utama);
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.badge-rekomendasi {
    display: inline-block;
    background: var(--merah-utama);
    color: var(--putih);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.badge-admin {
    display: inline-block;
    background: var(--kuning-utama);
    color: var(--putih);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

/* ==========================================================
   ALERTS
========================================================== */
.alert-sukses {
    background: var(--hijau-bg);
    color: #1A5E35;
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    border: 1px solid #A9DFBF;
    margin-bottom: 18px;
    font-size: 13.5px;
    font-weight: 500;
}

.alert-gagal {
    background: var(--merah-bg);
    color: var(--merah-gelap);
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    border: 1px solid #F5B7B1;
    margin-bottom: 18px;
    font-size: 13.5px;
    font-weight: 500;
}

.alert-warning-spk {
    background: var(--kuning-muda);
    color: #7D6608;
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    border: 1px solid #FAD7A0;
    margin-bottom: 18px;
    font-size: 13.5px;
    font-weight: 500;
}

/* ==========================================================
   SAW TABLE
========================================================== */
.table-saw {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 24px;
    background: var(--putih);
}

.table-saw th {
    background: var(--merah-utama);
    color: var(--putih);
    padding: 12px 14px;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid rgba(255,255,255,0.2);
}

.table-saw td {
    padding: 10px 14px;
    border: 1px solid var(--border);
    text-align: center;
    font-size: 13.5px;
    vertical-align: middle;
}

.table-saw tr:nth-child(even) td { background: var(--bg-section); }
.table-saw tr:hover td { background: var(--merah-bg); }

/* ==========================================================
   INPUT NILAI PENILAIAN
========================================================== */
.input-nilai {
    width: 100%;
    max-width: 110px;
    padding: 7px 10px;
    text-align: center;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 13px;
    outline: none;
    transition: border-color 0.2s;
    font-family: 'Inter', sans-serif;
    -moz-appearance: textfield;
}

.input-nilai::-webkit-inner-spin-button,
.input-nilai::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.input-nilai:focus {
    border-color: var(--merah-utama);
    box-shadow: 0 0 0 3px rgba(192,57,43,0.12);
}

/* ==========================================================
   PRINT STYLES
========================================================== */
@media print {
    .sidebar, .topbar, .no-print { display: none !important; }
    .content { margin-left: 0 !important; padding: 0 !important; }
    #area-laporan {
        position: static !important;
        transform: none !important;
        width: 100% !important;
        max-width: 210mm;
        margin: 0 auto;
    }
}

</style>
</head>
<body>