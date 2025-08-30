<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Docker Sample Page</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        h1, h2 { border-bottom: 2px solid #eee; padding-bottom: 5px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status { padding: 10px; border-radius: 5px; color: white; }
        .success { background-color: #28a745; }
        .error { background-color: #dc3545; }
    </style>
</head>
<body>
    <h1>Docker環境 動作確認ページ</h1>

    <!-- MySQL 接続確認 -->
    <h2>MySQL データベース接続</h2>
    <?php
    $host = getenv('MYSQL_HOST');
    $dbname = getenv('MYSQL_DATABASE');
    $user = getenv('MYSQL_USER');
    $pass = getenv('MYSQL_PASSWORD');

    try {
        $pdo = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8", $user, $pass);
        echo "<p class='status success'>データベースへの接続に成功しました。</p>";

        // データ取得
        $stmt = $pdo->query("SELECT id, name, email, created_at FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($users) {
            echo "<h3>users テーブルのサンプルデータ</h3>";
            echo "<table>";
            echo "<tr><th>ID</th><th>名前</th><th>Email</th><th>登録日時</th></tr>";
            foreach ($users as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "<td>" . htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>データが見つかりませんでした。</p>";
        }

    } catch (PDOException $e) {
        echo "<p class='status error'>データベース接続エラー: " . $e->getMessage() . "</p>";
    }
    ?>

    <!-- Redis 接続確認 -->
    <h2>Redis キャッシュ接続</h2>
    <?php
    try {
        $redis_host = getenv('REDIS_HOST');
        $redis = new Redis();
        $redis->connect($redis_host, 6379);
        $ping = $redis->ping();
        if ($ping === '+PONG' || $ping === true) {
            echo "<p class='status success'>Redisへの接続に成功しました。(PING response: " . $ping . ")</p>";
        } else {
            echo "<p class='status error'>Redisへの接続に失敗しました。</p>";
        }
    } catch (Exception $e) {
        echo "<p class='status error'>Redis接続エラー: " . $e->getMessage() . "</p>";
    }
    ?>
</body>
</html>