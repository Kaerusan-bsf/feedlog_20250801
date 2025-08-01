<?php

session_start();
include('functions.php');
check_session_id();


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
  <form action="feedlog_create.php" method="POST">
    <fieldset>
      <legend>feed_log(input screen)</legend>
      <a href="feedlog_read.php">list screen</a>
      <div>
        feed_date: <input type="date" name="feed_date" lang="en">
      </div>
      <div>
        feed_type: <input type="text" name="feed_type">
      </div>
      <div>
        feed_used_kg: <input type="number" name="feed_used_kg" step="0.1" min="0" required>
      </div>
      <div>
        fish_dead_count: <input type="number" name="fish_dead_count" min="0" value="0">
      </div>
      <div>
        liming_w_exch_drug_use: <input type="text" name="liming_w_exch_drug_use">
      </div>
      <div>
        observation_notes: <input type="text" name="observation_notes">
      </div>
      <div>
        <button>submit</button>
      </div>
    </fieldset>
  </form>

</body>

</html>