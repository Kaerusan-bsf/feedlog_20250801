<?php
// まだログインしていない人用の登録画面なので
// セッション開始や check_session_id() は不要です
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>New user registration</title>
</head>
<body>
  <h1>New user registration</h1>

  <!-- 送信先を register_act にする -->
  <form action="feedlog_register_act.php" method="POST">
    <div>
      username: <input type="text" name="username" required>
    </div>
    <div>
      password: <input type="password" name="password" required>
    </div>
    <button>Register</button>
  </form>

  <!-- すでにアカウントがある人用リンク -->
  <p><a href="feedlog_login.php">login is here</a></p>
</body>
</html>
