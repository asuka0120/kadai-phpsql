<?php
// エラー表示設定 (開発中のみ推奨)
ini_set('display_errors', 1); // display_errorsを有効にする
ini_set('display_startup_errors', 1); // 起動時のエラーも表示する
error_reporting(E_ALL); // すべてのエラーを報告する

// データベース接続ファイルを読み込む
include './dbConnection.php';

// もしPOSTメソッドでedit_idが送信されたら
if (isset($_POST["edit_id"])) {
    $edit_id = $_POST["edit_id"];
    // SQLインジェクションを防ぐため、プリペアドステートメントを使用
    $sql = "SELECT * FROM memo WHERE id = :id";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':id', $edit_id, PDO::PARAM_INT);
    $stmt->execute();
    $memo_info = $stmt->fetch(PDO::FETCH_ASSOC);

    // メモが見つからなかった場合
    if (!$memo_info) {
        header('Location: index.php');
        exit;
    }
} else {
    // edit_idが送信されなかった場合はindex.phpにリダイレクト
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>メモ帳 | 編集</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="memo_form">
        <h2>メモを編集</h2>
        <!-- 編集処理用のupdate.phpに送信するフォーム -->
        <form action="update.php" method="post">
            <!-- 既存のメモ内容をvalueに表示 -->
            <input class="memo_text" type="text" name="edit_body" value="<?php echo htmlspecialchars($memo_info['body']); ?>">
            <!-- どのメモを更新するか識別するための隠しフィールド -->
            <input class="memo_id" type="hidden" name="memo_id" value="<?php echo htmlspecialchars($memo_info['id']); ?>">
            <input type="submit" value="更新">
        </form>
        <a href="index.php">戻る</a>
    </div>
</body>
</html>