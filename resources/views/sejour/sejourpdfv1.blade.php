<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
  <meta charset="utf-8">
  <title>{{ $sejour->titre }} - Ole Voyages</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap');

    @page {
      size: A4;
      margin: 0;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f6fb;
      color: #2c2c54;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    /* ── COVER HEADER ── */
    .cover-header {
      background: linear-gradient(135deg, #1a1a4e 0%, #312d65 50%, #1a1a4e 100%);
      padding: 36px 48px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }

    .cover-header::before {
      content: '';
      position: absolute;
      top: -60px; right: -60px;
      width: 220px; height: 220px;
      background: rgba(255, 165, 0, 0.12);
      border-radius: 50%;
    }

    .cover-header::after {
      content: '';
      position: absolute;
      bottom: -40px; left: 30%;
      width: 140px; height: 140px;
      background: rgba(255, 165, 0, 0.08);
      border-radius: 50%;
    }

    .logo-wrap img {
      width: 90px;
      border-radius: 8px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.3);
    }

    .header-text {
      flex: 1;
      text-align: center;
    }

    .header-text .brand {
      font-size: 11px;
      letter-spacing: 4px;
      text-transform: uppercase;
      color: #f0a500;
      margin-bottom: 6px;
    }

    .header-text h1 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: #ffffff;
      line-height: 1.3;
    }

    .header-badge {
      background: linear-gradient(135deg, #f0a500, #ff6b35);
      color: white;
      padding: 8px 18px;
      border-radius: 24px;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      white-space: nowrap;
    }

    /* ── GOLD DIVIDER ── */
    .gold-bar {
      height: 5px;
      background: linear-gradient(90deg, #f0a500, #ff6b35, #f0a500);
    }

    /* ── MAIN CONTENT ── */
    .main-content {
      padding: 32px 48px;
    }

    /* ── DESCRIPTION BLOCK ── */
    .description-card {
      background: white;
      border-radius: 16px;
      padding: 28px 32px;
      margin-bottom: 28px;
      box-shadow: 0 4px 20px rgba(49, 45, 101, 0.08);
      border-left: 5px solid #f0a500;
      line-height: 1.8;
      font-size: 14px;
      color: #444;
    }

    .description-card h2 {
      font-family: 'Playfair Display', serif;
      color: #312d65;
      font-size: 18px;
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .description-card h2::before {
      content: '✦';
      color: #f0a500;
    }

    /* ── DATES TABLE ── */
    .table-section {
      background: white;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 24px rgba(49, 45, 101, 0.10);
      margin-bottom: 28px;
    }

    .table-header {
      background: linear-gradient(135deg, #312d65, #1a1a4e);
      padding: 18px 32px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .table-header h2 {
      font-family: 'Playfair Display', serif;
      color: white;
      font-size: 18px;
    }

    .table-header .icon {
      font-size: 22px;
    }

    table.dates-table {
      width: 100%;
      border-collapse: collapse;
    }

    .dates-table thead tr {
      background: linear-gradient(135deg, #f0a500, #ff8c00);
    }

    .dates-table thead th {
      color: white;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      padding: 14px 24px;
      text-align: center;
    }

    .dates-table tbody tr {
      transition: background 0.2s;
      border-bottom: 1px solid #f0f0f8;
    }

    .dates-table tbody tr:nth-child(even) {
      background: #f9f8ff;
    }

    .dates-table tbody tr:last-child {
      border-bottom: none;
    }

 
    .date-cell {
      display: flex;
      flex-direction: column;
      gap: 8px;
      align-items: center;
    }

    .date-row {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
    }

    .plane-icon {
      color: #f0a500;
      font-size: 14px;
    }

    .plane-return {
      transform: scaleX(-1);
      display: inline-block;
    }

    .date-label {
      color: #888;
      font-size: 11px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .date-value {
      color: #312d65;
      font-weight: 600;
    }

    .date-separator {
      width: 1px;
      height: 16px;
      background: #ddd;
    }

    .formule-badge {
      background: linear-gradient(135deg, #f0f0ff, #e8e8ff);
      color: #312d65;
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      border: 1px solid #d0d0f0;
      display: inline-block;
    }

    .price-cell {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2px;
    }

    .price-amount {
      font-size: 20px;
      font-weight: 700;
      color: #f0a500;
    }

    .price-unit {
      font-size: 10px;
      color: #999;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* ── FOOTER ── */
    .pdf-footer {
      background: linear-gradient(135deg, #1a1a4e, #312d65);
      padding: 20px 48px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .footer-brand {
      color: #f0a500;
      font-weight: 600;
      font-size: 13px;
      letter-spacing: 1px;
    }

    .footer-tagline {
      color: rgba(255,255,255,0.5);
      font-size: 11px;
    }

    .footer-contact {
      color: rgba(255,255,255,0.7);
      font-size: 11px;
      text-align: right;
    }

    /* ── PRINT STYLES ── */
    @media print {
      body { background: white; }
      .cover-header, .pdf-footer, .dates-table thead tr,
      .table-header {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      .main-content { padding: 24px 36px; }
      .table-section { box-shadow: none; border: 1px solid #eee; }
      .description-card { box-shadow: none; border: 1px solid #eee; border-left: 5px solid #f0a500; }
    }
  </style>
</head>
<body>

 <!-- ══ HEADER ══ -->
  <div class="cover-header">
    <div class="logo-wrap">
      <img style="margin-top: 20px" src="https://olevoyages.ma/assets/images/brand/logoolenew.jpeg" alt="Ole Voyages">
    </div>
    <div class="header-text" style="margin-top: 30px">
      <div class="brand">Ole Voyages</div>
      <h1 style="color:black" >{{$sejour->titre}}</h1>
    </div>

  </div>

 
  
  <!-- ══ MAIN CONTENT ══ -->
  <div class="main-content">

    <!-- Description -->
    <div class="description-card">
      <h2>Présentation du séjour</h2>
      {!! $sejour->contenu !!}
    </div>

  

  </div>

 
</body>
</html>