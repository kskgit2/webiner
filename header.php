
<?php require "restrictions.php"; ?>
<?php
ini_set("display_errors", 'On');
error_reporting(E_ALL);
session_start();
?>
<?php
  //ページファイル名
  $page_file_name = substr($_SERVER["REQUEST_URI"], mb_strrpos($_SERVER["REQUEST_URI"], "/")+1);
  $page_file_name = trim(str_replace(".php", "", $page_file_name));
  if(strpos($page_file_name, "?")){
    $page_file_name = substr($page_file_name, 0, strpos($page_file_name, "?"));
  }
  //トップページ & ログインしている
  if($_SERVER["REQUEST_URI"] == "/login.php"){
    if(isset($_SESSION["login"])) {
      header("Location: /");
      exit();
    }
  }
  else{
    //トップページ以外 & ログインしていない
    if(!isset($_SESSION["login"])) {

      if(
        $_SERVER["REQUEST_URI"] != "/login.php"
        && $_SERVER["REQUEST_URI"] != "/seminar.php"
        && $_SERVER["REQUEST_URI"] != "/application.php"
        && $_SERVER["REQUEST_URI"] != "/stream.php"
        && $_SERVER["REQUEST_URI"] != "/feedback.php"
        ){
        //header("Location: /login.php");
        //exit();
      }
    }
  }
  $page_path = substr($_SERVER["REQUEST_URI"], 0, strpos($_SERVER["REQUEST_URI"], ".php"));
  $page_path = str_replace("/", "_", $page_path);
?>
<!DOCTYPE html>
<html lang="jp" class="<?php echo $page_path;?>">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ウェビナー</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" integrity="sha384-r4NyP46KrjDleawBgD5tp8Y7UzmLA05oM1iAEQ17CSuDqnUK2+k9luXQOfXJCJ4I" crossorigin="anonymous">
  <link rel="stylesheet" href="/css/common.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
  <style>
    .navbar {
      box-shadow: inset 0 -1px 0 rgba(0, 0, 0, .1);
      top: 0;
      position: fixed;
      width: 100%;
      z-index: 999;
    }
    div.container-fluid{
      padding-top: 60px;
      padding-left: 210px;
    }
    main{
      width: 100% !important;
    }
  </style>
</head>
<body>
  <?php if($_SERVER["REQUEST_URI"] != "/login.php"
          && $_SERVER["REQUEST_URI"] != "/seminar.php"
          && $_SERVER["REQUEST_URI"] != "/application.php"
          && $_SERVER["REQUEST_URI"] != "/stream.php"
          && $_SERVER["REQUEST_URI"] != "/feedback.php"
          ){ ?>
    <header class="navbar navbar-light bg-light p-3 user-select-none">
      <div class="d-flex mb-2 mb-lg-0 flex-wrap flex-md-nowrap justify-content-between header-title">
        <button class="navbar-toggler d-md-none collapsed mb-3" type="button" data-toggle="collapse" data-target="#sidebar" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
      <style>.navbar{height:60px;}</style>
      <div style='position:absolute;'>ウェビナー</div>
      <?php
      if($_SERVER["REQUEST_URI"] != "/login.php"){ ?>
        <div class="d-flex align-items-center justify-content-md-end mt-3 mt-md-0 header-account">
          <a class="logout" href="/auth.php?logout=true">Logout</a>
        </div>
      <?php
      }
      ?>
    </header>
  <?php } ?>
  <div class="container-fluid">
    <div class="row">

    <script>
      var h_height = document.querySelector("header").clientHeight;
      document.querySelector("div.container-fluid").style.paddingTop = h_height + "px";
    </script>