<?php

// POSTデータ確認
// var_dump($_POST);
// exit();

// 受信側の処理
// データ受け取り側では以下の処理を実装する．

// 1.必須項目の入力チェック
// 2.データの受け取り
// 3.DB 接続
// 4.SQL 作成&実行
// 5.SQL 実行後の処理（画面の移動）

// 入力チェック
// DB にデータを格納する場合，基本的にデータの欠損は許されない（データなしを許可する設定もある）．
// そのため，以下の条件に合致する場合は以降の処理を中止してエラー画面を表示する．
// 必須項目（todo と deadline）のデータが送信されていない．
// 必須項目（todo と deadline）が空で送信されている．

// todoが設定されていない
// todoが空文字
// deadlineが設定されていない
// deadlineが空文字

session_start();
include('functions.php');
check_session_id();

$user_id = $_SESSION['user_id'];   

// 入力チェック
if(
  !isset($_POST['feed_date']) || $_POST['feed_date'] === '' ||
  !isset($_POST['feed_type']) || $_POST['feed_type'] === '' ||
  !isset($_POST['feed_used_kg']) || $_POST['feed_used_kg'] === '' ||
  !isset($_POST['fish_dead_count']) || $_POST['fish_dead_count'] === '' ||
  !isset($_POST['liming_w_exch_drug_use']) || $_POST['liming_w_exch_drug_use'] === '' ||
  !isset($_POST['observation_notes']) || $_POST['observation_notes'] === ''
){
  exit('データがありません');
}

// データ受け取り
// 前回講義の場合と同様．今回は POST で送信しているため $_POST で受け取る．
$feed_date = $_POST['feed_date'];
$feed_type = $_POST['feed_type'];
$feed_used_kg = $_POST['feed_used_kg'];
$fish_dead_count = $_POST['fish_dead_count'];
$liming_w_exch_drug_use = $_POST['liming_w_exch_drug_use'];
$observation_notes = $_POST['observation_notes'];

// DB 接続
// DB に接続するコードは決まった形式（PDO）．
// include('functions.php');
$pdo = connect_to_db();

// SQL 作成&実行
// SQL（今回は INSERT 文）を実行する場合も手順が決まっている．

// 1.SQL 文の記述．
// 2.バインド変数の設定．
// 3.SQL 実行．
// 4.（SQL 実行に失敗した場合はエラーメッセージを出力する）

// SQL作成&実行
$sql = 'INSERT INTO feed_table (id,user_id, feed_date, feed_type, feed_used_kg, fish_dead_count, liming_w_exch_drug_use, observation_notes, created_at, updated_at) VALUES (NULL,:user_id, :feed_date, :feed_type, :feed_used_kg, :fish_dead_count, :liming_w_exch_drug_use, :observation_notes, now(), now())';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':feed_date', $feed_date, PDO::PARAM_STR);
$stmt->bindValue(':feed_type', $feed_type, PDO::PARAM_STR);
$stmt->bindValue(':feed_used_kg', $feed_used_kg, PDO::PARAM_STR);
$stmt->bindValue(':fish_dead_count', $fish_dead_count, PDO::PARAM_STR);
$stmt->bindValue(':liming_w_exch_drug_use', $liming_w_exch_drug_use, PDO::PARAM_STR);
$stmt->bindValue(':observation_notes', $observation_notes, PDO::PARAM_STR);

// SQL実行（実行に失敗すると `sql error ...` が出力される）
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// SQL 実行時の処理
// SQL が正常に実行された場合は，データ入力画面に移動することとする．
header('Location:feedlog_input.php');
exit();