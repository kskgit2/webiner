<?php
  session_start();
  //ページファイル名
  $page_file_name = substr($_SERVER["REQUEST_URI"], mb_strrpos($_SERVER["REQUEST_URI"], "/")+1);
  $page_file_name = trim(str_replace(".php", "", $page_file_name));
  if(strpos($page_file_name, "?")){
    $page_file_name = substr($page_file_name, 0, strpos($page_file_name, "?"));
  }
  //トップページ & ログインしている
  if(isset($_SESSION["login"])) {
    header("Location: /applicant.php");
    exit();
  }
  else{
    header("Location: /login.php");
    exit();
  }
?>
