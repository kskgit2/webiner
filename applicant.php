<?php require "header.php"; ?>

<?php require "sidebar.php"; ?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <style>
    :root{
      --primary:#2563eb;
      --muted:#6b7280;
      --line:#e5e7eb;
      --card:#ffffff;
    }
    .page-title{
      font-weight: 700;
      font-size: 1.75rem;
    }
    .toolbar .form-control{
      background: #fff;
      border-color: var(--line);
      border-radius: 8px;
      height: 40px;
    }
    .toolbar .input-group-text{
      background:#fff;
      border-color:var(--line);
      border-right:0;
      border-radius:8px 0 0 8px;
    }
    .toolbar .input-group .form-control{
      border-left:0;
    }
    .toolbar .btn{
      height: 40px;
      border-radius: 8px;
      font-weight: 600;
    }
    .toolbar .btn.btn-primary{
      background: var(--primary);
      border-color: var(--primary);
    }
    .toolbar .btn.btn-outline-secondary{
      background:#fff;
      border-color: var(--line);
      color:#374151;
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
    .badge{
      font-weight:600;
      padding:.45em .7em;
      border-radius: 999px;
    }
    .badge-soft-red{background:#fee2e2;color:#b91c1c;}
    .badge-soft-green{background:#dcfce7;color:#166534;}
    .badge-soft-blue{background:#dbeafe;color:#1d4ed8;}
    .badge-soft-gray{background:#e5e7eb;color:#374151;}
    .badge-soft-amber{background:#fde68a;color:#92400e;}
    .table > :not(caption) > * > *{
      vertical-align: middle;
    }
    .material-symbols-outlined{
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    td a{
      color: #555;
      text-decoration: none;
    }
    th,td{
      font-size: 14px;
    }
    td .material-symbols-outlined {
      transform: scale(0.8);
    }
    .small-text{
      font-size: 12px;
    }
  </style>

  <div class="pt-3 pb-2 mb-3 border-bottom">
    <h2 class="h3 page-title mb-0">応募者管理ダッシュボード</h2>
  </div>

  <div class="toolbar d-flex flex-wrap align-items-center gap-2 gap-md-3 mb-3" style="justify-content: space-between;">
    <div style="display: flex;width: 500px;">
      <div style="display: flex;flex-flow: wrap;gap: 10px;width: 400px;">
        <div class="input-group" style="width:390px;">
          <span class="input-group-text"><span class="material-symbols-outlined">search</span></span>
          <input type="text" class="form-control" placeholder="応募者、メールアドレスを検索…">
        </div>
        <div class="input-group" style="width:190px;">
          <span class="input-group-text"><span class="material-symbols-outlined">calendar_month</span></span>
          <input type="text" class="form-control" placeholder="開始日を選択">
        </div>
        <div class="input-group" style="width:190px;">
          <span class="input-group-text"><span class="material-symbols-outlined">calendar_month</span></span>
          <input type="text" class="form-control" placeholder="終了日を選択">
        </div>
      </div>
      <button class="btn btn-primary px-3" style="height: 90px;">絞り込み</button>
    </div>
    <div class="ms-auto d-flex gap-2" style="gap: 10px;align-self: self-end;">
      <button class="btn btn-outline-secondary px-3"><span class="material-symbols-outlined align-middle me-1">upload_file</span>CSVインポート</button>
      <button class="btn btn-outline-secondary px-3"><span class="material-symbols-outlined align-middle me-1">download</span>CSVエクスポート</button>
    </div>
  </div>

  <div class="card-panel mb-4">
    <div class="card-header p-3 px-4">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <div class="fw-bold">応募者リスト</div>
          <div class="text-muted small">イベント応募者の詳細情報とステータスを表示します。</div>
        </div>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead class="bg-light">
          <tr>
            <th class="text-muted small">名前</th>
            <th class="text-muted small">メール</th>
            <th class="text-muted small">電話番号</th>
            <th class="text-muted small">参加日時</th>
            <th class="text-muted small">職業</th>
            <th class="text-muted small" style="font-size: 10px;">アンケート</th>
            <th class="text-muted small">参加状況</th>
            <th class="text-muted small text-end">アクション</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>伊藤 恵子</td>
            <td>伊藤恵子0@example.com</td>
            <td>090xxxxxxxx</td>
            <td>2025/08/06 11:52</td>
            <td>法人経営者</td>
            <td><span class="badge badge-soft-red">未回答</span></td>
            <td><span class="badge badge-soft-blue">参加済</span></td>
            <td class="text-end"><a href="#" class="me-3"><span class="material-symbols-outlined align-middle me-1">edit</span>編集</a><a href="#" class="small-text"><span class="material-symbols-outlined align-middle me-1">article</span>アンケート回答表</a></td>
          </tr>
          <tr>
            <td>渡辺 健太</td>
            <td>渡辺健太1@example.com</td>
            <td>090xxxxxxxx</td>
            <td>2025/07/27 03:42</td>
            <td>法人経営者</td>
            <td><span class="badge badge-soft-green">完了</span></td>
            <td><span class="badge badge-soft-gray">キャンセル</span></td>
            <td class="text-end"><a href="#" class="me-3"><span class="material-symbols-outlined align-middle me-1">edit</span>編集</a><a href="#" class="small-text"><span class="material-symbols-outlined align-middle me-1">article</span>アンケート回答表</a></td>
          </tr>
          <tr>
            <td>渡辺 健太</td>
            <td>渡辺健太2@example.com</td>
            <td>090xxxxxxxx</td>
            <td>2025/08/11 19:52</td>
            <td>法人経営者</td>
            <td><span class="badge badge-soft-green">完了</span></td>
            <td><span class="badge badge-soft-gray">キャンセル</span></td>
            <td class="text-end"><a href="#" class="me-3"><span class="material-symbols-outlined align-middle me-1">edit</span>編集</a><a href="#" class="small-text"><span class="material-symbols-outlined align-middle me-1">article</span>アンケート回答表</a></td>
          </tr>
          <tr>
            <td>高橋 明美</td>
            <td>高橋明美3@example.com</td>
            <td>090xxxxxxxx</td>
            <td>2025/07/25 08:59</td>
            <td>法人経営者</td>
            <td><span class="badge badge-soft-red">未回答</span></td>
            <td><span class="badge badge-soft-blue">参加済</span></td>
            <td class="text-end"><a href="#" class="me-3"><span class="material-symbols-outlined align-middle me-1">edit</span>編集</a><a href="#" class="small-text"><span class="material-symbols-outlined align-middle me-1">article</span>アンケート回答表</a></td>
          </tr>
          <tr>
            <td>鈴木 一郎</td>
            <td>鈴木一郎4@example.com</td>
            <td>090xxxxxxxx</td>
            <td>2025/07/01 03:25</td>
            <td>法人経営者</td>
            <td><span class="badge badge-soft-green">完了</span></td>
            <td><span class="badge badge-soft-amber">未参加</span></td>
            <td class="text-end"><a href="#" class="me-3"><span class="material-symbols-outlined align-middle me-1">edit</span>編集</a><a href="#" class="small-text"><span class="material-symbols-outlined align-middle me-1">article</span>アンケート回答表</a></td>
          </tr>
          <tr>
            <td>田中 太郎</td>
            <td>田中太郎5@example.com</td>
            <td>090xxxxxxxx</td>
            <td>2025/07/18 15:32</td>
            <td>法人経営者</td>
            <td><span class="badge badge-soft-red">未回答</span></td>
            <td><span class="badge badge-soft-blue">参加済</span></td>
            <td class="text-end"><a href="#" class="me-3"><span class="material-symbols-outlined align-middle me-1">edit</span>編集</a><a href="#" class="small-text"><span class="material-symbols-outlined align-middle me-1">article</span>アンケート回答表</a></td>
          </tr>
          <tr>
            <td>高橋 明美</td>
            <td>高橋明美6@example.com</td>
            <td>090xxxxxxxx</td>
            <td>2025/08/07 16:38</td>
            <td>法人経営者</td>
            <td><span class="badge badge-soft-red">未回答</span></td>
            <td><span class="badge badge-soft-amber">未参加</span></td>
            <td class="text-end"><a href="#" class="me-3"><span class="material-symbols-outlined align-middle me-1">edit</span>編集</a><a href="#" class="small-text"><span class="material-symbols-outlined align-middle me-1">article</span>アンケート回答表</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php require "footer.php"; ?>