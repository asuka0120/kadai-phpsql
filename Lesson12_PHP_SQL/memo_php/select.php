<?php
// $dbh は dbConnection.php で定義されていることを前提とする
if (isset($dbh)) {
    $sql = "SELECT id, body, date FROM memo WHERE invalid = 0 ORDER BY date DESC"; // invalidが0のものを新しい順に
    try {
        $stmt = $dbh->query($sql);
        $memo_list = $stmt->fetchAll();
    } catch (\PDOException $e) {
        echo "クエリ実行エラー: " . $e->getMessage();
        $memo_list = []; // エラー時は空の配列をセット
    }
} else {
    // $dbh が未定義の場合の処理 (dbConnection.php の読み込み失敗など)
    echo "データベースハンドラが未定義です。dbConnection.php の設定を確認してください。";
    $memo_list = [];
}
?>