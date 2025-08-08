<?php
// エラー表示設定 (開発中のみ推奨)
ini_set('display_errors', 1); // display_errorsを有効にする
ini_set('display_startup_errors', 1); // 起動時のエラーも表示する
error_reporting(E_ALL); // すべてのエラーを報告する

// データベース接続ファイルを読み込む
include './dbConnection.php';

// もしPOSTメソッドでメモIDと本文が送信されたら
if (isset($_POST["memo_id"]) && isset($_POST["edit_body"])) {

    $body = $_POST["edit_body"];
    $memo_id = $_POST["memo_id"];

    // SQLインジェクションを防ぐため、プリペアドステートメントを使用
    $sql = "UPDATE memo SET body = :body WHERE id = :id";
    
    try {
        $stmt = $dbh->prepare($sql);
        // パラメータをバインド
        $stmt->bindParam(':body', $body, PDO::PARAM_STR);
        $stmt->bindParam(':id', $memo_id, PDO::PARAM_INT);
        // SQLを実行
        $stmt->execute();
        
        // 更新成功後、index.phpにリダイレクト
        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        // エラーが発生した場合の処理
        echo "データベースエラー: " . $e->getMessage();
        exit;
    }
} else {
    // 必要なデータが送信されなかった場合はindex.phpにリダイレクト
    header('Location: index.php');
    exit;
}
?>