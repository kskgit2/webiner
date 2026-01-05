<?php require "header.php"; ?>

<style>
  div.container-fluid{
    padding: 10px;
  }
  .app-wrapper{
    max-width: 860px;
    margin: 20px auto 40px;
  }
  header{display:none;}
  .container-fluid{padding-top:0 !important;}
  .login-section{padding: 40px 0;}
  .login-card{
    width: 100%;
    max-width: 480px;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    padding: 32px;
  }
  .login-logo{
    color:#2563eb;
    font-weight:700;
    font-size:26px;
    letter-spacing:.5px;
  }
  .login-desc{
    color:#6b7280;
    font-size:.9rem;
  }
  .login-form .form-control{
    background:#eef2f7;
    border-color: transparent;
    border-radius: 8px;
    height: 44px;
  }
  .login-form .form-control:focus{
    background:#e9eef5;
    box-shadow: 0 0 0 2px rgba(37,99,235,0.18);
  }
  .forgot-link{
    font-size:.9rem;
    text-decoration:none;
  }
  .forgot-link:hover{
    text-decoration:underline;
  }
  .login-btn{
    height: 46px;
    border-radius: 8px;
    font-weight:600;
  }
</style>

<section class="login-section d-flex align-items-center">
  <div class="container d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 80px);">
    <div class="login-card">
      <div class="text-center mb-3">
        <div class="login-logo">＊log</div>
      </div>
      <div class="text-center mb-2">
        <h1 class="mb-0 h3">管理ログイン</h1>
      </div>
      <p class="text-center login-desc mb-4">管理パネルにアクセスするためにメールアドレスとパスワードを入力してください。</p>
      <div class="text-center mb-3">
        <div class="mb-0 h6 text-danger">
          <?php
            if(($_GET["e"]??"") == "id"){ echo "IDが見つかりません。"; }
            if(($_GET["e"]??"") == "pwd"){ echo "Passwordが一致しません。"; }
            if(($_GET["e"]??"") == "error"){ echo "外部の認証システムに一時的な障害が発生しています。<br>しばらくしてからログインし直してください"; }
            if(($_GET["e"]??"") == "email"){ echo "ログインされたアカウントにはメールアドレスが登録されていません。<br>管理者にお問い合わせください。"; }
            if(isset($_GET["r"])){ echo "このアカウントは".$_GET["r"]."です。"; }
          ?>
        </div>
      </div>
      <form action="auth.php" class="login-form" method="POST">
        <div class="mb-3">
          <label class="form-label">メールアドレス</label>
          <input type="text" value="<?php echo ($_GET["i"]??"");?>" class="form-control" name="id" placeholder="メールアドレスを入力" autofocus="" required="">
        </div>
        <div class="mb-3">
          <label class="form-label">パスワード</label>
          <input type="password" value="<?php echo ($_GET["p"]??"");?>" class="form-control" name="password" placeholder="パスワードを入力" required="">
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" checked value="remember" id="remember" name="remember">
            <label class="form-check-label mb-0" for="remember">次から入力を省略する</label>
          </div>
          <a href="#" class="forgot-link">パスワードを忘れた方</a>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn login-btn w-100">ログイン</button>
        </div>
      </form>
    </div>
  </div>
</section>


<?php require "footer.php"; ?>