<?php require "header.php"; ?>

<main class="col-md-12 px-md-4">
  <style>
    div.container-fluid{
      padding: 10px;
    }
    .stream-wrap{
      display: grid;
      grid-template-columns: 3fr 1fr;
      gap: 16px;
    }
    .stream-title{
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 8px 0 2px;
      font-weight: 800;
      font-size: 28px;
    }
    .stream-sub{
      color: #6b7280;
      margin-bottom: 12px;
    }
    .yt-box{
      background: #0f172a;
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid #e5e7eb;
      position: relative;
    }
    .yt-player{
      width: 100%;
      aspect-ratio: 16 / 9;
      background: radial-gradient(ellipse at center, #1f2937 0%, #0f172a 60%, #0b1220 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .yt-player .material-symbols-outlined{
      font-size: 90px;
      color: #374151;
    }
    .live-badge{
      position: absolute;
      left: 14px;
      top: 12px;
      background: #ef4444;
      color: #fff;
      font-size: 12px;
      padding: 3px 8px;
      border-radius: 999px;
      font-weight: 700;
    }
    .yt-note{
      border-top: 1px solid #e5e7eb;
      background: #fff;
      color: #6b7280;
      font-size: 13px;
      padding: 10px 12px;
    }
    .btn-exit{
      background: #dc3545;
      border-color: #dc3545;
      padding: 8px 18px;
      font-weight: 700;
      border-radius: 8px;
    }
    .side-card{
      background:#fff;
      border:1px solid #eee;
      border-radius:12px;
      padding:12px 12px;
      margin-bottom:12px;
      font-size: 12px;
    }
    .side-card textarea{
      font-size: 12px;
    }
    .side-card h6{
      font-weight: 700;
      font-size: 14px;
      margin-bottom:8px;
    }
    .side-actions{
      position: sticky;
      bottom: 0;
      display: flex;
      justify-content: flex-end;
      margin-top: 6px;
    }
    .btn-survey{
      background:#2563eb;
      border-color:#2563eb;
      font-weight:700;
      border-radius:8px;
      padding:10px 16px;
    }
    @media (max-width: 991.98px){
      .stream-wrap{ grid-template-columns: 1fr; }
    }
  </style>

  <div class="stream-wrap">
    <div>
      <div class="stream-title">
        <span class="material-symbols-outlined" style="color:#2563eb;">play_circle</span>
        ACCESSオンライン説明会
      </div>
      <div class="stream-sub">リアルタイムのインタラクティブなイベントに参加してください。</div>
      <div class="yt-box">
        <div class="live-badge">LIVE</div>
        <div class="yt-player">
          <span class="material-symbols-outlined">play_circle</span>
        </div>
        <div class="yt-note">最高の視聴体験のために、安定したインターネット接続を確保してください。コメント機能はありません。</div>
      </div>
      <div class="mt-3">
        <button class="btn btn-danger btn-exit">退出</button>
      </div>
    </div>

    <div>
      <div class="side-card">
        <h6>このイベントに参加した理由を具体的に教えてください。</h6>
        <textarea class="form-control" rows="6" placeholder="例: 特定のセッションに興味がありました、ネットワーキングのため"></textarea>
      </div>

      <div class="side-card">
        <h6>いつ頃から新規事業や副業をスタートしたいと思っていますか？</h6>
        <div class="form-check"><input class="form-check-input" type="radio" name="q1" id="q1_1"><label class="form-check-label" for="q1_1">条件さえあればすぐでも</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="q1" id="q1_2"><label class="form-check-label" for="q1_2">数ヶ月以内/数ヶ月〜半年以内</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="q1" id="q1_3"><label class="form-check-label" for="q1_3">それ以降</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="q1" id="q1_4"><label class="form-check-label" for="q1_4">まだ分からない</label></div>
      </div>

      <div class="side-card">
        <h6>新規事業や副業を始める際にご準備可能な予算はどれくらいでしょうか？</h6>
        <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_1"><label class="form-check-label" for="q2_1">300万円以上</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_2"><label class="form-check-label" for="q2_2">100〜299万円</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_3"><label class="form-check-label" for="q2_3">50〜99万円</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_4"><label class="form-check-label" for="q2_4">49万円以下</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_5"><label class="form-check-label" for="q2_5">予算はほぼない</label></div>
      </div>

      <div class="side-actions">
        <button class="btn btn-primary btn-survey">アンケートを送信</button>
      </div>
    </div>
  </div>
</main>

<?php require "footer.php"; ?>