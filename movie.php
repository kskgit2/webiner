<?php require "header.php"; ?>

<?php require "sidebar.php"; ?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <style>
    :root{
      --primary:#2563eb;
      --line:#e5e7eb;
      --muted:#6b7280;
      --card:#ffffff;
      --soft:#f9fafb;
    }
    .page-title{
      font-weight: 700;
      font-size: 1.6rem;
    }
    .card-panel{
      background:#fff;
      border:1px solid #eee;
      border-radius:12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.04);
    }
    .card-panel .card-header{
      background:#fff;
      border-bottom:1px solid #f0f0f0;
      border-radius:12px 12px 0 0;
    }
    .form-control{
      background:#fff;
      border-color: var(--line);
      border-radius: 8px;
      height: 40px;
    }
    .btn-primary{
      background: var(--primary);
      border-color: var(--primary);
    }
    .library-grid{
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }
    @media (max-width: 991.98px){
      .library-grid{grid-template-columns: 1fr;}
    }
    .video-card{
      border:1px solid #eee;
      border-radius:12px;
      overflow:hidden;
      background:#fff;
    }
    .video-thumb{
      position: relative;
      height: 180px;
      background: linear-gradient(90deg, rgba(255,0,0,0.25), rgba(0,0,255,0.25));
    }
    .video-thumb.thumb-2{
      background: linear-gradient(90deg, rgba(240,240,240,1), rgba(200,200,200,1));
    }
    .video-thumb.thumb-3{
      background: linear-gradient(90deg, rgba(0,102,255,0.25), rgba(0,204,255,0.25));
    }
    .video-play{
      position:absolute;
      left:50%;
      top:50%;
      transform:translate(-50%,-50%);
      height:58px;
      width:58px;
      border-radius:50%;
      background:#fff;
      display:flex;
      align-items:center;
      justify-content:center;
      box-shadow:0 8px 20px rgba(0,0,0,.15);
      color: var(--primary);
    }
    .video-body{
      padding: 12px 14px 16px;
    }
    .video-meta{
      color:#6b7280;
      font-size: 12px;
      line-height: 1.2;
    }
    .calendar{
      border:1px solid #eee;
      border-radius:12px;
      overflow:hidden;
      background:#fff;
    }
    .calendar .cal-head{
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding: 10px 14px;
      border-bottom:1px solid #f0f0f0;
      background:#fff;
    }
    .calendar .cal-grid{
      width:100%;
      table-layout: fixed;
    }
    .calendar th, .calendar td{
      border:1px solid #f1f1f1;
      vertical-align: top;
      height: 92px;
      padding: 6px;
      font-size: 12px;
    }
    .pill{
      display:inline-block;
      padding: 3px 8px;
      border-radius:8px;
      color:#fff;
      font-size:11px;
      margin-top:4px;
    }
    .pill.red{background:#e11d48;}
    .pill.green{background:#16a34a;}
    .pill.blue{background:#0369a1;}
    .icon-btn{
      border:1px solid var(--line);
      background:#fff;
      border-radius:8px;
      padding:6px 10px;
      color:#374151;
    }
    .material-symbols-outlined{
      vertical-align: middle;
    }
    h4.ec-event-title {
      font-size: 14px;
    }
  </style>

  <div class="pt-3 pb-2 mb-3 border-bottom">
    <h2 class="page-title mb-0">動画コンテンツ管理</h2>
  </div>

  <div class="card-panel mb-4" style="width: 700px;margin: 0 auto;">
    <div class="card-header p-3 px-4">
      <div class="fw-bold">新しいビデオを登録</div>
      <div class="text-muted small">YouTubeのURLを入力して、ビデオライブラリに追加します。</div>
    </div>
    <div class="p-4">
      <div class="mb-3">
        <label class="form-label small text-muted">YouTube URL</label>
        <input type="text" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
      </div>
      <div class="mb-3">
        <label class="form-label small text-muted">動画タイトル</label>
        <input type="text" class="form-control" placeholder="タイトル">
      </div>
      <div class="">
        <label class="form-label small text-muted">メモ（公開されません）</label>
        <input type="text" class="form-control" placeholder="パターンA">
      </div>
      <div class="text-end mt-3">
        <button class="btn btn-primary px-4">ビデオを登録</button>
      </div>
    </div>
  </div>

  <div class="mb-2 fw-bold">動画ライブラリ</div>
  <div class="library-grid mb-4">
    <div class="video-card">
      <div class="video-thumb">
        <div class="video-play"><span class="material-symbols-outlined">play_arrow</span></div>
      </div>
      <div class="video-body">
        <div class="fw-bold mb-2">VideoFlow紹介</div>
        <div class="video-meta">YouTube URL:<br>https://www.youtube.com/watch?...<br><br>メモ：パターンA</div>
        <div class="text-end mt-3">
          <button class="btn btn-primary btn-sm open-schedule">スケジュール登録</button>
        </div>
      </div>
    </div>
    <div class="video-card">
      <div class="video-thumb thumb-2">
        <div class="video-play"><span class="material-symbols-outlined">play_arrow</span></div>
      </div>
      <div class="video-body">
        <div class="fw-bold mb-2">高度なスケジュール機能</div>
        <div class="video-meta">YouTube URL:<br>https://www.youtube.com/watch?...<br><br>メモ：パターンA</div>
        <div class="text-end mt-3">
          <button class="btn btn-primary btn-sm open-schedule">スケジュール登録</button>
        </div>
      </div>
    </div>
    <div class="video-card">
      <div class="video-thumb thumb-3">
        <div class="video-play"><span class="material-symbols-outlined">play_arrow</span></div>
      </div>
      <div class="video-body">
        <div class="fw-bold mb-2">コンテンツ管理のベストプラクティス</div>
        <div class="video-meta">YouTube URL:<br>https://www.youtube.com/watch?...<br><br>メモ：パターンA</div>
        <div class="text-end mt-3">
          <button class="btn btn-primary btn-sm open-schedule">スケジュール登録</button>
        </div>
      </div>
    </div>
  </div>

  <div class="calendar mb-5">
    <div id="movie-calendar"></div>
  </div>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@event-calendar/build@5.1.2/dist/event-calendar.min.css">
  <script src="https://cdn.jsdelivr.net/npm/@event-calendar/build@5.1.2/dist/event-calendar.min.js"></script>
  <script>
    (function(){
      var el = document.getElementById("movie-calendar");
      if(!el) return;
      var cal = EventCalendar.create(el, {
        view: "dayGridMonth",
        headerToolbar: {
          start: "",
          center: "title",
          end: "prev today next",
        },
         buttonText: {
           today: "今日"
         },
        height: 680,
        events: [
          { start: "2026-01-04T09:00:00", end: "2026-01-04T10:30:00", color: "#e11d48", title: "タイトル" },
          { start: "2026-01-05T09:00:00", end: "2026-01-05T10:30:00", color: "#0369a1", title: "タイトル" },
          { start: "2026-01-05T13:30:00", end: "2026-01-05T15:00:00", color: "#0369a1", title: "タイトル" },
          { start: "2026-01-06T09:00:00", end: "2026-01-06T10:30:00", color: "#16a34a", title: "タイトル" },
          { start: "2025-12-13T09:00:00", end: "2025-12-13T10:30:00", color: "#16a34a", title: "タイトル" },
          { start: "2025-12-20T09:00:00", end: "2025-12-20T10:30:00", color: "#16a34a", title: "タイトル" },
          { start: "2025-12-18T09:00:00", end: "2025-12-18T10:30:00", color: "#e11d48", title: "タイトル" }
        ]
      });
    })();
  </script>
  <?php require "schedule-popup.php"; ?>
  <script>
    (function(){
      var openers = document.querySelectorAll(".open-schedule");
      var overlay = document.querySelector(".sched-overlay");
      if(!overlay){ return; }
      openers.forEach(function(btn){
        btn.addEventListener("click", function(){
          overlay.classList.add("show");
          document.body.style.overflow = "hidden";
        });
      });
      document.querySelectorAll(".sched-close, .sched-cancel").forEach(function(el){
        el.addEventListener("click", function(){
          overlay.classList.remove("show");
          document.body.style.overflow = "";
        });
      });
    })();
  </script>
</main>
<?php require "footer.php"; ?>