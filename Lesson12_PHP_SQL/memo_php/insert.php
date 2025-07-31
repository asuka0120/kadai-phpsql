<?php
if (isset($_POST["body"])) {
    $body = $_POST["body"];
    $date = date("Y/m/d H:i:s");

    $sql = "INSERT INTO memo(body, date) VALUES (:body, :date)";
    $stmt = $dbh->prepare($sql);
    $stmt->bindValue(':body', $body, PDO::PARAM_STR);
    $stmt->bindValue(':date', $date, PDO::PARAM_STR);
    $stmt->execute();

    // 挿入後もリダイレクトすると良いでしょう
    header('Location: index.php');
    exit();
}