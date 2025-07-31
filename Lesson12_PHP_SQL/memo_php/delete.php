<?php

// エラー表示設定 (開発中のみ推奨)
// 本番環境ではセキュリティのため無効にするか、ログに出力する
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// データベース接続ファイルを読み込む
// $dbh (PDOオブジェクト) が必要なので、dbConnection.phpを読み込みます
include './dbConnection.php';

// 対象のメモを削除する
if (isset($_POST["delete_id"])) {

    $delete_id = $_POST["delete_id"];

    /*
     * SQLインジェクション対策が非常に重要です！
     * 直接変数をSQL文に埋め込むのは危険です。
     * プレースホルダ（? または :name）とbindValue/bindParamを使用しましょう。
     */
    $sql = "DELETE FROM memo WHERE id = :id"; // プレースホルダを使用

    /*bindValue関数でバインドする*/
    $stmt = $dbh->prepare($sql); // $resultではなく$stmt（ステートメント）など、一般的な変数名が推奨されます。

    // 値をバインドします
    $stmt->bindValue(':id', $delete_id, PDO::PARAM_INT); // :idに$delete_idを数値としてバインド

    $stmt->execute(); // クエリを実行

    // 削除後にindex.phpにリダイレクトして画面を更新する
    header('Location: index.php');
    exit(); // リダイレクト後は必ずexit()でスクリプトの実行を終了する
}
