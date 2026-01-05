<?php require "header.php"; ?>

<main class="col-md-12 px-md-4">
  <style>
    div.container-fluid{
      padding: 10px;
    }
    .section{
      width: calc(100% - 400px);
    }
    .seminar-hero{
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 16px;
      align-items: start;
      margin-top: 12px;
    }
    .hero-left{
      height: 360px;
      border-radius: 12px;
      overflow: hidden;
      position: relative;
      background: url('https://images.unsplash.com/photo-1521791055366-0d553872125f?q=80&w=1600&auto=format&fit=crop') center/cover no-repeat;
    }
    .hero-badge{
      position: absolute;
      left: 24px;
      top: 24px;
      background: rgba(255,255,255,0.9);
      color: #2563eb;
      padding: 6px 10px;
      border-radius: 999px;
      font-weight: 700;
      font-size: 12px;
    }
    .hero-copy{
      position: absolute;
      left: 24px;
      top: 70px;
      right: 24px;
      color: #fff;
      text-shadow: 0 2px 10px rgba(0,0,0,.4);
    }
    .hero-copy .title{
      font-size: 28px;
      font-weight: 800;
      line-height: 1.4;
    }
    .hero-cta{
      position: absolute;
      left: 24px;
      bottom: 24px;
      background: rgba(37,99,235,1);
      color: #fff;
      padding: 10px 14px;
      border-radius: 999px;
      font-weight: 700;
      font-size: 14px;
    }
    .hero-right{
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 18px 18px 16px;
      background: #fff;
    }
    .hero-right .head{
      font-weight: 700;
      font-size: 14px;
      color: #6b7280;
    }
    .hero-right .title{
      font-weight: 800;
      font-size: 18px;
      line-height: 1.5;
    }
    .kv{
      display: grid;
      grid-template-columns: 90px 1fr;
      gap: 6px 12px;
      margin-top: 12px;
      font-size: 14px;
    }
    .kv .label{
      color: #6b7280;
    }
    .hero-right .btn{
      background: #2563eb;
      border-color: #2563eb;
      font-weight: 700;
      width: 100%;
    }
    .section{
      margin-top: 28px;
    }
    .section h3{
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 10px;
    }
    .quote{
      background: #f3f4f6;
      border-radius: 8px;
      padding: 10px 12px;
      font-size: 14px;
    }
    .schedule-date{
      font-weight: 800;
      margin: 24px 0 8px;
    }
    .slot{
      display: flex;
      align-items: center;
      justify-content: space-between;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      padding: 12px 14px;
      background: #fff;
      margin-bottom: 10px;
    }
    .slot .time{
      font-weight: 600;
    }
    .slot .btn{
      background: #2563eb;
      border-color: #2563eb;
      padding: 6px 14px;
      font-weight: 700;
      border-radius: 8px;
    }
    .footer-links{
      display: flex;
      gap: 18px;
      font-size: 12px;
      color: #6b7280;
      margin: 24px 0 40px;
    }
    @media (max-width: 991.98px){
      .seminar-hero{grid-template-columns: 1fr;}
      .hero-left{height: 280px;}
    }
  </style>

  <div class="seminar-hero">
    <div class="hero-left">
      <div class="hero-badge">毎日無料／先着300名</div>
      <div class="hero-copy">
        <div class="title">期間限定で特典がもらえる<br>スキマ時間で収入を増やしやすい</div>
      </div>
      <div class="hero-cta">毎日無料 300名以上が参加！</div>
    </div>
    <div class="hero-right">
      <div class="head">2024年01月24日(水)〜2025年08月24日(日)</div>
      <div class="title mt-1">【物販システム ACCESS】<br>無料オンライン説明会</div>
      <div class="kv">
        <div class="label">開催企業</div><div>株式会社NEXT</div>
        <div class="label">視聴方法</div><div>オンライン</div>
        <div class="label">定員</div><div>先着 50名</div>
      </div>
      <div class="mt-3">
        <button class="btn btn-primary w-100">参加日程を表示</button>
      </div>
    </div>
  </div>

  <div class="section">
    <h3>概要</h3>
    <div class="mb-3" style="font-size:14px;">
      「システムの改善点が上がれる仕組み」「実際の作業内容」などをシステム画面を共有しながらご説明いたします！
    </div>
    <h3 class="mt-3">— 説明会に参加された方の一声をご紹介！</h3>
    <div class="quote mt-2">
      ・とても丁寧で親切でよくわかりました。とても良い説明会でした。<br>
      ・「今からやってみようかな」と思えました。<br>
      ・「多い問い合わせや落とし穴を体験し、怪しいという思いを払拭する事が出来ました」<br>
      ・「質問になる情報がしっかりまとまっていました」
    </div>
  </div>

  <div class="section">
    <div class="schedule-date">2025年8月19日 (火)</div>
    <div class="slot">
      <div class="time">19:00 - 20:00</div>
      <button class="btn btn-primary">選択する</button>
    </div>
    <div class="slot">
      <div class="time">21:00 - 22:00</div>
      <button class="btn btn-primary">選択する</button>
    </div>

    <div class="schedule-date">2025年8月20日 (水)</div>
    <div class="slot">
      <div class="time">09:00 - 10:00</div>
      <button class="btn btn-primary">選択する</button>
    </div>
    <div class="slot">
      <div class="time">13:00 - 14:00</div>
      <button class="btn btn-primary">選択する</button>
    </div>
    <div class="slot">
      <div class="time">19:00 - 20:00</div>
      <button class="btn btn-primary">選択する</button>
    </div>
    <div class="slot">
      <div class="time">21:00 - 22:00</div>
      <button class="btn btn-primary">選択する</button>
    </div>
  </div>

  <div class="footer-links">
    <a href="#">利用規約</a>
    <a href="#">プライバシーポリシー</a>
  </div>
</main>

<?php require "footer.php"; ?>