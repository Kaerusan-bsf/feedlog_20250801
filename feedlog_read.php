<?php

// 処理の流れは以下の通り．
// 1.表示ファイル（todo_read.php）へアクセス時，DB 接続する．
// 2.データ参照用 SQL 作成 → 実行．
// 3.取得したデータを HTML に埋め込んで画面を表示．
// ※必要に応じて，並び替えやフィルタリングを実施してみよう．


// DB 接続
// DB に接続するコードは決まった形式（PDO）．

// // 各種項目設定
// $dbn ='mysql:dbname=feed_log;charset=utf8mb4;port=3306;host=localhost';
// $user = 'root';
// $pwd = '';

// // DB接続
// try {
//   $pdo = new PDO($dbn, $user, $pwd);
// } catch (PDOException $e) {
//   echo json_encode(["db error" => "{$e->getMessage()}"]);
//   exit();
// }



session_start();
include('functions.php');

// ★ここでログイン中ユーザー ID を変数に入れる
$user_id  = $_SESSION['user_id'];   // ← 追加
$is_admin = $_SESSION['is_admin'];  // （管理者かどうかも使うなら）

// feedlog_read.php はゲストにも公開したいので ログイン強制ガードを呼ばない。
// check_session_id();

//<ゲスト判定>
// $_SESSION['session_id'] が 存在しない → 未ログイン（ゲスト）
// 存在する → ログイン済み（一般 or 管理者）
$is_guest = !isset($_SESSION['session_id']); 

// うまく動いたか確認する
// var_dump($_SESSION["is_admin"]);
// exit();

$pdo = connect_to_db();


if ($is_guest) {
  // ゲストは一覧を見せたくない場合はログイン画面へ飛ばす
  header('Location: feedlog_login.php');
  exit();
}

if ($is_admin) {
  // 管理者：全ユーザー分を取得
  $sql  = 'SELECT * FROM feed_table ORDER BY feed_date DESC';
  $stmt = $pdo->prepare($sql);
} else {
  // 一般ユーザー：自分のレコードだけ
  $sql  = 'SELECT * FROM feed_table
           WHERE user_id = :user_id
           ORDER BY feed_date DESC';
  $stmt = $pdo->prepare($sql);
  $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
}

// SQL 作成&実行
// データ作成処理と同様に SQL を記述して実行する．今回は「ユーザが入力したデータ」を使用しないのでバインド変数は不要
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// SQL 実行後の処理
// SQL が正常に実行された場合は以下の流れで処理が実行される．
// fetchAll() 関数でデータ自体を取得する．
// 繰り返し処理を用いて，取得したデータから HTML タグを生成する．
// （HTML 内の任意の位置に作成したタグを設置

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$elements = "";
// foreach ($result as $record) は 「配列 $result を 1 行ずつ $record へ取り出し、ブロック内の処理を繰り返す」
foreach($result as $record){

  // 行の共通部分をまず作る
  $elements .= "
  <tr>
    <td>{$record["feed_date"]}</td>
    <td>{$record["feed_type"]}</td>
    <td>{$record["feed_used_kg"]}</td>
    <td>{$record["fish_dead_count"]}</td>
    <td>{$record["liming_w_exch_drug_use"]}</td>
    <td>{$record["observation_notes"]}</td>
    <td>";
    
    // ログイン済み（＝ゲストではない）なら編集リンクを追加
    if(!$is_guest){
      $elements .= "
        <a href='feedlog_edit.php?id={$record["id"]}'>edit</a>
        <a href='feedlog_delete.php?id={$record["id"]}'>delete</a>";   
    }
    // 行を閉じる
    $elements .= "
    </td>
  </tr>
  ";
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>feed_log(list screen)</title>
</head>

<body>
  <fieldset>
  <!-- 画面タイトルと “ログイン中ならユーザ名” -->
  <legend>
    feed_log (list screen)
    <?php if (!$is_guest): ?>
      <?= htmlspecialchars($_SESSION['username']) ?>
    <?php endif; ?>
  </legend>

    <!-- 画面上部のリンクを“ゲスト／一般／管理者”で切り替え
    ゲスト → 「login」だけ
    一般ユーザ → 「input」「logout」
    管理者 → 上に「user management」も追加 -->

    <!--  リンク切り替え -->
  <?php if ($is_guest): ?>
    <!-- ゲスト：login のみ -->
    <a href="feedlog_login.php">login</a>

  <?php else: ?>
    <!-- 一般ユーザ以上：input と logout -->
      <a href="feedlog_input.php">input screen</a>
      <a href="feedlog_logout.php">logout</a>
      <a href="feed_chart.php">chart</a>

        <?php if ($_SESSION['is_admin']): ?>
            <!-- 管理者だけ user management を追加 -->
            | <a href="user_list.php">user management</a>
        <?php endif; ?>
  <?php endif; ?>
  
    <table>
      <thead>
        <tr>
          <th>feed_date</th>
          <th>feed_type</th>
          <th>feed_used_kg</th>
          <th>fish_dead_count</th>
          <th>liming_w_exch_drug_use</th>
          <th>observation_notes</th>
        </tr>
        
      </thead>
      <tbody>
        <!-- ここに<tr><td>deadline</td><td>todo</td><tr>の形でデータが入る -->
          <?= $elements ?>
      </tbody>
    </table>
  </fieldset>
</body>

</html>