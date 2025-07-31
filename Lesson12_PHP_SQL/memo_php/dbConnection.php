<?php
// ini_set('display_errors', 1); // これはindex.phpで設定済みなので不要
// ini_set('display_startup_errors', 1); // これもindex.phpで設定済みなので不要
// error_reporting(E_ALL); // これもindex.phpで設定済みなので不要

$host = 'db'; // docker-compose.yml のサービス名
$db    = 'memo_db'; // データベース名
$user = 'root';
$pass = 'root'; // パスワード
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // エラーモードを例外に設定
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     // フェッチモードを連想配列に設定
    PDO::ATTR_EMULATE_PREPARES   => false,                // プリペアドステートメントのエミュレーションを無効にする
];

try {
    $dbh = new PDO($dsn, $user, $pass, $options);
    // echo "データベース接続成功！"; // デバッグ用。表示されたらコメントアウト
} catch (\PDOException $e) {
    echo "データベース接続エラー: " . $e->getMessage();
    exit(); // 接続失敗したら処理を停止
}
?>