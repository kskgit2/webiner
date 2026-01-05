<?php require "header.php"; ?>

<main class="col-md-12 px-md-4">
  <style>
    div.container-fluid{
      padding: 10px;
    }
    .survey-wrap{
      max-width: 820px;
      margin: 10px auto 40px;
    }
    .survey-card{
      background:#fff;
      border:1px solid #eee;
      border-radius:14px;
      box-shadow:0 10px 25px rgba(0,0,0,.05), 0 1px 2px rgba(0,0,0,.04);
      padding: 22px;
    }
    .survey-title{
      text-align:center;
      font-size: 24px;
      font-weight: 800;
      margin-bottom: 16px;
    }
    .q-label{
      font-weight: 700;
      margin-bottom: 6px;
    }
    .form-control, .form-select{
      border-radius: 8px;
      border-color: #e5e7eb;
    }
    .q-box{
      margin-bottom: 16px;
    }
    .q-two-col{
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px 32px;
    }
    .submit-area{
      text-align: center;
      margin-top: 12px;
    }
    .btn-submit{
      background:#2563eb;
      border-color:#2563eb;
      font-weight:700;
      border-radius:8px;
      padding:10px 18px;
    }
    .radio-col .form-check{
      margin-bottom: 6px;
    }
    textarea.form-control{
      min-height: 90px;
      font-size: 14px;
    }
    .survey-card {
      font-size: 14px;
    }
  </style>

  <div class="survey-wrap">
    <div class="survey-card">
      <div class="survey-title">イベントフィードバックアンケート</div>

      <form action="#" method="post">
        <div class="q-box">
          <div class="q-label">今回、オンライン合同説明会に参加しようと思った理由は何ですか？</div>
          <textarea class="form-control" placeholder="ご意見を入力してください..."></textarea>
        </div>

        <div class="q-box">
          <div class="q-label">いつ頃から新規事業や副業をスタートしたいと思っていますか？</div>
          <div class="radio-col">
            <div class="form-check"><input class="form-check-input" type="radio" name="q1" id="q1_1"><label class="form-check-label" for="q1_1">条件さえあればすぐでも</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="q1" id="q1_2"><label class="form-check-label" for="q1_2">数ヶ月以内</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="q1" id="q1_3"><label class="form-check-label" for="q1_3">それ以降</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="q1" id="q1_4"><label class="form-check-label" for="q1_4">まだ分からない</label></div>
          </div>
        </div>

        <div class="q-box">
          <div class="q-label">新規事業や副業を始める際にご準備可能な予算はどれくらいでしょうか？</div>
          <div class="radio-col q-two-col">
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_1"><label class="form-check-label" for="q2_1">300万円以上</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_2"><label class="form-check-label" for="q2_2">50〜99万円</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_3"><label class="form-check-label" for="q2_3">予算はほぼない</label></div>
            </div>
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_4"><label class="form-check-label" for="q2_4">100〜299万円</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q2" id="q2_5"><label class="form-check-label" for="q2_5">49万円以下</label></div>
            </div>
          </div>
        </div>

        <div class="q-box">
          <div class="q-label">他にどのようなフランチャイズやサービスなどを検討していますか？</div>
          <textarea class="form-control" placeholder="ご検討中のフランチャイズやサービスがあれば入力してください..."></textarea>
        </div>

        <div class="q-box">
          <div class="q-label">その他に説明会でもっと詳しく知りたかった内容はありますか？</div>
          <textarea class="form-control" placeholder="詳しく知りたい内容があれば入力してください..."></textarea>
        </div>

        <div class="q-box">
          <div class="q-label">現在のご住居について、最も当てはまるものをお選びください。</div>
          <div class="radio-col q-two-col">
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q3" id="q3_1"><label class="form-check-label" for="q3_1">配偶者や子どもと同居している</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q3" id="q3_2"><label class="form-check-label" for="q3_2">同居親と暮らしている</label></div>
            </div>
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q3" id="q3_3"><label class="form-check-label" for="q3_3">一人暮らしをしている</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q3" id="q3_4"><label class="form-check-label" for="q3_4">その他</label></div>
            </div>
          </div>
        </div>

        <div class="q-box">
          <div class="q-label">弊社からクレジットカード紹介やご案内できるプランの確認の為、お持ちの可動費金額をお選びください。</div>
          <div class="radio-col q-two-col">
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q4" id="q4_1"><label class="form-check-label" for="q4_1">可動費：100万円以上</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q4" id="q4_2"><label class="form-check-label" for="q4_2">可動費：30万〜49万円</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q4" id="q4_3"><label class="form-check-label" for="q4_3">可動費：50万〜99万円</label></div>
            </div>
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q4" id="q4_4"><label class="form-check-label" for="q4_4">消費費：50万〜99万円</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q4" id="q4_5"><label class="form-check-label" for="q4_5">消費費：10万〜29万円</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q4" id="q4_6"><label class="form-check-label" for="q4_6">消費費：50万以下</label></div>
            </div>
          </div>
        </div>

        <div class="q-box">
          <div class="q-label">ご年収についてお選びください。</div>
          <div class="radio-col q-two-col">
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q5" id="q5_1"><label class="form-check-label" for="q5_1">200万未満</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q5" id="q5_2"><label class="form-check-label" for="q5_2">300万〜400万</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q5" id="q5_3"><label class="form-check-label" for="q5_3">500万〜700万</label></div>
            </div>
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q5" id="q5_4"><label class="form-check-label" for="q5_4">200万〜300万</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q5" id="q5_5"><label class="form-check-label" for="q5_5">400万〜500万</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q5" id="q5_6"><label class="form-check-label" for="q5_6">700万以上</label></div>
            </div>
          </div>
        </div>

        <div class="q-box">
          <div class="q-label">連絡のとりやすい時間帯をお選びください。</div>
          <div class="radio-col q-two-col">
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q6" id="q6_1"><label class="form-check-label" for="q6_1">9時〜12時</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q6" id="q6_2"><label class="form-check-label" for="q6_2">15時〜18時</label></div>
            </div>
            <div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q6" id="q6_3"><label class="form-check-label" for="q6_3">12時〜15時</label></div>
              <div class="form-check"><input class="form-check-input" type="radio" name="q6" id="q6_4"><label class="form-check-label" for="q6_4">18時以降</label></div>
            </div>
          </div>
        </div>

        <div class="q-box">
          <div class="q-label">本サービスにご興味はございますか？</div>
          <div class="radio-col">
            <div class="form-check"><input class="form-check-input" type="radio" name="q7" id="q7_1"><label class="form-check-label" for="q7_1">とても興味がある／参加してみたい</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="q7" id="q7_2"><label class="form-check-label" for="q7_2">興味がある／話を聞いてみたい</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="q7" id="q7_3"><label class="form-check-label" for="q7_3">そこまで興味はないが、説明を聞いてみても良い</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="q7" id="q7_4"><label class="form-check-label" for="q7_4">サービスに興味はない／ノウハウは興味ない</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="q7" id="q7_5"><label class="form-check-label" for="q7_5">興味がなく話を聞いては無駄かもしれない</label></div>
          </div>
        </div>

        <div class="submit-area">
          <button type="submit" class="btn btn-primary btn-submit">アンケートを送信</button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php require "footer.php"; ?>