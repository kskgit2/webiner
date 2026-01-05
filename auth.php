<?php
session_start();
$maintenance = "off";

//アクセス制限
if(($_GET["logout"]??"") == "true"){
  $_SESSION = array();
  if (ini_get("session.use_cookies")) {
    setcookie("login", '', time() - 42000, '/');
    setcookie("role", '', time() - 42000, '/');
  }
  session_destroy();

  header('Location: /');
  exit;
}


session_regenerate_id(TRUE);
$_SESSION["login"] = "test";
header("Location: /");
exit;


if($_POST["id"] == ""){
  header('Location: /');
  exit;
}
if(isset($_SESSION["login"])) {
  header('Location: /');
  exit;
}
session_write_close();

//ID,PWD
$id = htmlspecialchars($_POST["id"], ENT_QUOTES, "UTF-8");
$pwd = htmlspecialchars($_POST["password"], ENT_QUOTES, "UTF-8");
$remember = htmlspecialchars(($_POST["remember"]??""), ENT_QUOTES, "UTF-8");




//遷移
if($type == "none"){
  header("Location: /?i={$id}&e=id");
}
else if($type == "miss"){
  header("Location: /?i={$id}&e=pwd");
}
else if($type == "error"){
  header("Location: /?i={$id}&e=error");
}
else{
  session_regenerate_id(TRUE);
  $_SESSION["login"] = $id . "_" . $emails[0];
  $_SESSION["customer_id"] = $customer_id;
  header("Location: /");
}
