<?php

session_start();
include('functions.php');
check_admin();  //管理者専用

$pdo = connect_to_db();
$sql  = 'SELECT id, username, is_admin, created_at
         FROM users_table
         WHERE deleted_at IS NULL
         ORDER BY id ASC';

$rows = $pdo->query($sql)->fetchAll();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Administration</title>
</head>
<body>

    <h1>User list (administrator only)</h1>

    <table>
    <tr>
        <th>id</th>
        <th>username</th>
        <th>is_admin</th>
        <th>created_at</th>
    </tr>

    <?php foreach ($rows as $u): ?>        <!-- ★違い③（列） -->
    <tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['username'] ?></td>
    <td><?= $u['is_admin'] ? 'Administrator' : 'General' ?></td>
    <td><?= $u['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>
    </table>

    <p><a href="feedlog_read.php">← feed_log(list screen)</a></p>

</body>
</html>