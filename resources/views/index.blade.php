<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>รายการโรงแรม - Premium Collection</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Kanit', sans-serif;
      background: #f8f9fa;
      min-height: 100vh;
      padding: 40px 20px;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
    }

    .header {
      text-align: center;
      margin-bottom: 50px;
    }

    .header h1 {
      font-size: 2.8rem;
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 10px;
    }

    .header .subtitle {
      font-size: 1.1rem;
      color: #7f8c8d;
      font-weight: 400;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
      gap: 24px;
    }

    .hotel-card {
      background: white;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      border: 1px solid #e9ecef;
    }

    .hotel-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 18px;
      padding-bottom: 16px;
      border-bottom: 1px solid #f1f3f5;
    }

    .id-badge {
      background: #f8f9fa;
      color: #495057;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 500;
    }

    .rating {
      display: flex;
      align-items: center;
      gap: 6px;
      background: #fff3cd;
      padding: 6px 14px;
      border-radius: 20px;
      color: #856404;
      font-weight: 600;
      font-size: 0.9rem;
    }

    .rating::before {
      content: "⭐";
      font-size: 14px;
    }

    .hotel-name {
      font-size: 1.4rem;
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 14px;
      line-height: 1.4;
    }

    .info-row {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 12px;
      color: #6c757d;
      font-size: 0.95rem;
    }

    .info-icon {
      font-size: 16px;
      width: 20px;
      display: flex;
      justify-content: center;
    }

    .description {
      color: #6c757d;
      font-size: 0.9rem;
      line-height: 1.6;
      margin-bottom: 20px;
      min-height: 48px;
    }

    .card-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 18px;
      border-top: 1px solid #f1f3f5;
    }

    .price-section {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .price-label {
      font-size: 0.8rem;
      color: #adb5bd;
      font-weight: 400;
    }

    .price {
      display: flex;
      align-items: baseline;
      gap: 4px;
    }

    .price-amount {
      font-size: 1.8rem;
      font-weight: 700;
      color: #2c3e50;
    }

    .price-currency {
      font-size: 1rem;
      font-weight: 500;
      color: #6c757d;
    }

    .rooms-badge {
      display: flex;
      align-items: center;
      gap: 8px;
      background: #e7f5ff;
      color: #1864ab;
      padding: 10px 18px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.9rem;
    }

    .rooms-icon {
      font-size: 16px;
    }

    .empty-state {
      text-align: center;
      padding: 80px 40px;
      background: white;
      border-radius: 16px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      grid-column: 1 / -1;
    }

    .empty-icon {
      font-size: 64px;
      margin-bottom: 20px;
      opacity: 0.4;
    }

    .empty-state h3 {
      font-size: 1.5rem;
      color: #2c3e50;
      margin-bottom: 8px;
      font-weight: 600;
    }

    .empty-state p {
      color: #6c757d;
      font-size: 1rem;
    }

    @media (max-width: 1200px) {
      .card-grid {
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
      }
    }

    @media (max-width: 768px) {
      body {
        padding: 30px 15px;
      }

      .header h1 {
        font-size: 2.2rem;
      }

      .header .subtitle {
        font-size: 1rem;
      }

      .card-grid {
        grid-template-columns: 1fr;
        gap: 18px;
      }

      .hotel-card {
        padding: 20px;
      }

      .hotel-name {
        font-size: 1.3rem;
      }

      .price-amount {
        font-size: 1.6rem;
      }

      .card-footer {
        flex-direction: column;
        gap: 16px;
        align-items: flex-start;
      }

      .rooms-badge {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>🏨 รายการโรงแรม</h1>
      <p class="subtitle">เลือกโรงแรมที่ใช่สำหรับคุณ</p>
    </div>

    <div class="card-grid">
      @forelse($hotels as $h)
        <div class="hotel-card">
          <div class="card-header">
            <span class="id-badge">#{{ $h->id }}</span>
            <span class="rating">{{ number_format($h->rating, 1) }}</span>
          </div>

          <h2 class="hotel-name">{{ $h->name }}</h2>

          <div class="info-row">
            <span class="info-icon">📍</span>
            <span>{{ $h->location }}</span>
          </div>

          <p class="description">{{ $h->description }}</p>

          <div class="card-footer">
            <div class="price-section">
              <span class="price-label">ราคาต่อคืน</span>
              <div class="price">
                <span class="price-amount">{{ number_format($h->price_per_night, 0) }}</span>
                <span class="price-currency">บาท</span>
              </div>
            </div>
            <div class="rooms-badge">
              <span class="rooms-icon">🛏️</span>
              <span>{{ $h->available_rooms }} ห้อง</span>
            </div>
          </div>
        </div>
      @empty
        <div class="empty-state">
          <div class="empty-icon">🏨</div>
          <h3>ยังไม่มีข้อมูลโรงแรม</h3>
          <p>กรุณาเพิ่มข้อมูลโรงแรมเพื่อแสดงผล</p>
        </div>
      @endforelse
    </div>
  </div>
</body>
</html>
