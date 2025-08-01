<?php

function connect_to_db()
{
  $dbn = 'mysql:dbname=feed_log;charset=utf8mb4;port=3306;host=localhost';
  $user = 'root';
  $pwd = '';

    try {
    $pdo = new PDO($dbn, $user, $pwd);
    return $pdo;
    } catch (PDOException $e) {
    echo json_encode(["db error" => "{$e->getMessage()}"]);
    exit();
    }
}

function check_session_id()
{
  if (!isset($_SESSION["session_id"]) ||$_SESSION["session_id"] !== session_id()) {
    header('Location:feedlog_login.php');
    exit();
  } else {
    session_regenerate_id(true);
    $_SESSION["session_id"] = session_id();
  }
}

function check_admin()
{
    check_session_id();               // まずはログインしているか判定。未ログイン ⇒ ログイン画面へ
    if ($_SESSION['is_admin'] !== 1) {  //数字の 1 だけを管理者とみなします
        exit('This page can only be accessed by administrators.');  //一般ユーザ ⇒ 「管理者のみアクセスできます」と表示して終了
    }
}
