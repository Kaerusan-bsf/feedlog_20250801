<?php

// feed_chart.php  ── グラフ表示ページ
session_start();
include('functions.php');
check_session_id();                 // ログイン必須

?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>Feeding Chart</title>

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body{font-family:sans-serif;margin:20px}
    canvas{max-width:700px}
  </style>
</head>
<body>
<h2>給餌量推移（<?= htmlspecialchars($_SESSION['username']) ?>）</h2>

<canvas id="feedChart" width="700" height="350"></canvas>

<script>
/* -------- ① PHP で作った JSON API からデータ取得 -------- */
fetch('feed_chart_data.php')
  .then(res => res.json())
  .then(rows => {

    /* -------- ② 日付ラベルと数値配列に整形 -------- */
    const labels = rows.map(r => r.feed_date);
    const data   = rows.map(r => parseFloat(r.feed_used_kg));

    /* -------- ③ Chart.js で折れ線グラフ描画 -------- */
    new Chart(document.getElementById('feedChart'), {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'kg / day',
          data: data,
          fill: false,
          tension: 0.3            // 緩やかな曲線
        }]
      },
      options: {
        plugins:{ legend:{display:false} },
        scales:{
          x:{ title:{display:true,text:'Date'} },
          y:{ title:{display:true,text:'Feed (kg)'} }
        }
      }
    });
  })
  .catch(err => console.error(err));
</script>

<p><a href="feedlog_read.php">← feed log list</a></p>
</body>
</html>
