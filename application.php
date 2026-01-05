<?php require "header.php"; ?>

<main class="col-md-12 px-md-4">
  <style>
    div.container-fluid{
      padding: 10px;
    }
    .app-wrapper{
      max-width: 860px;
      margin: 20px auto 40px;
    }
    .app-card{
      background:#fff;
      border:1px solid #eee;
      border-radius:14px;
      box-shadow:0 10px 25px rgba(0,0,0,.05), 0 1px 2px rgba(0,0,0,.04);
      padding: 28px 28px 24px;
    }
    .app-title{
      text-align:center;
      font-size:28px;
      font-weight:800;
      margin-bottom:6px;
    }
    .app-sub{
      text-align:center;
      color:#6b7280;
      font-size:13px;
      margin-bottom:22px;
    }
    .form-label{
      font-weight:600;
    }
    .form-control, .form-select{
      height: 44px;
      border-radius:8px;
      border-color:#e5e7eb;
    }
    .form-text{
      color:#6b7280;
    }
    .btn-apply{
      height:48px;
      font-weight:700;
      border-radius:8px;
      background:#2563eb;
      border-color:#2563eb;
    }
  </style>

  <div class="app-wrapper">
    <div class="app-card">
      <div class="app-title">セミナー参加フォーム</div>
      <div class="app-sub">主催企業：株式会社NEXT</div>

      <form action="#" method="post">
        <div class="mb-3">
          <label class="form-label">参加希望日時</label>
          <select class="form-select">
            <option>2025年9月10日 19:00</option>
            <option>2025年9月10日 21:00</option>
            <option>2025年9月11日 09:00</option>
            <option>2025年9月11日 13:00</option>
          </select>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">姓</label>
            <input type="text" class="form-control" placeholder="例: 山田">
          </div>
          <div class="col-md-6">
            <label class="form-label">名</label>
            <input type="text" class="form-control" placeholder="例: 太郎">
          </div>
        </div>

        <div class="mt-3">
          <label class="form-label">メールアドレス</label>
          <input type="email" class="form-control" placeholder="例: example@example.com">
        </div>

        <div class="mt-3">
          <label class="form-label">職業</label>
          <select class="form-select">
            <option selected>選択式　「法人経営者・役員」「法人担当者」の選択された時に下記会社名の記入がでる</option>
            <option>法人経営者・役員</option>
            <option>法人担当者</option>
            <option>個人事業主</option>
            <option>フリーランス</option>
            <option>その他</option>
          </select>
        </div>

        <div class="row g-3 mt-3">
          <div class="col-md-6">
            <label class="form-label">会社名</label>
            <input type="text" class="form-control" placeholder="例: 株式会社イベントフロー">
          </div>
          <div class="col-md-6">
            <label class="form-label">職種</label>
            <input type="text" class="form-control" placeholder="例: マーケティングマネージャー">
          </div>
        </div>

        <div class="mt-3">
          <label class="form-label">電話番号</label>
          <input type="text" class="form-control" placeholder="例: 090-1234-5678">
        </div>

        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" value="" id="agree-non-disclosure">
          <label class="form-check-label" for="agree-non-disclosure">
            機密保持契約に同意します。
          </label>
        </div>
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" value="" id="agree-privacy">
          <label class="form-check-label" for="agree-privacy">
            プライバシーポリシーに同意します。
          </label>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" class="btn btn-primary btn-apply">お申し込み</button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php require "footer.php"; ?>