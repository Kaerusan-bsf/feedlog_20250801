<?php

session_start();
include('functions.php');
check_session_id();

// id受け取り
$id = $_GET['id'];

// DB接続
// include('functions.php');
$pdo = connect_to_db();

// SQL作成&実行
$sql = 'SELECT * FROM feed_table WHERE id=:id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_STR);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}


$result = $stmt->fetch(PDO::FETCH_ASSOC);
// echo '<pre>';
// var_dump($result);
// echo '</pre>';
// exit();

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>feed_log(input screen)</title>
</head>

<body>
<!-- 送信側の処理
フォームからデータを送信する．action，method，name の漏れやスペルミスがないよう確認しよう．todo_input.php -->
  <form action="feedlog_update.php" method="POST">
    <fieldset>
      <legend>feed_log(input screen)</legend>
      <a href="feedlog_read.php">list screen</a>
      <div>
        feed_date: <input type="date" name="feed_date" lang="en" value="<?= $result['feed_date']?>">
      </div>
      <div>
        feed_type: <input type="text" name="feed_type" value="<?= $result['feed_type']?>">
      </div>
      <div>
        feed_used_kg: <input type="number" name="feed_used_kg" step="0.1" min="0" value="<?= $result['feed_used_kg']?>">
      </div>
      <div>
        fish_dead_count: <input type="number" name="fish_dead_count" min="0" value="<?= $result['fish_dead_count']?>">
      </div>
      <div>
        liming_w_exch_drug_use: <input type="text" name="liming_w_exch_drug_use" value="<?= $result['liming_w_exch_drug_use']?>">
      </div>
      <div>
        observation_notes: <input type="text" name="observation_notes" value="<?= $result['observation_notes']?>">
      </div>
      <div>
        <input type="hidden" name="id" value="<?= $result['id']?>">
      </div>
      <div>
        <button>submit</button>
      </div>
    </fieldset>
  </form>

</body>

</html>