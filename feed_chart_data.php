<?php

session_start();
include('functions.php');
check_session_id(); //// ログイン済みのみ

$pdo = connect_to_db();
$sql = 'SELECT feed_date, feed_used_kg
        FROM feed_table
        WHERE user_id = :user_id
        ORDER BY feed_date ASC'; //ORDER BY feed_date ASC … 折れ線グラフなら日付順に欲しい
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* 例:
[
  ["feed_date"=>"2025-07-20", "feed_used_kg"=>"12.5"],
  ["feed_date"=>"2025-07-21", "feed_used_kg"=>"13.0"],
  ...
]
*/

// フロントに JSON で返す
header('Content-Type: application/json');
echo json_encode($data);
exit();