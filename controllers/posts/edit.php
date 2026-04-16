<?php
require "Validator.php";
$validator = new Validator();
$pageTitle = "Rediģēt ierakstu";
$customStyles = "article.css";

$sql = "SELECT * FROM posts WHERE id = :id";
$params = ["id" => $_GET["id"]];
$post = $db->query($sql, $params)->fetch();

$sql = "SELECT * FROM categories";
$categories = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    if (!Validator::string($_POST["content"], max: 50)) {
        $errors["content"] = "Saturam jābūt ievadītam, bet ne garākam par 50 rakstzīmēm";
    }
    if (empty($errors)) {
        $sql = "UPDATE posts SET content = :content, category_id = :category_id WHERE id = :id";
        $params = [
            "content" => $_POST["content"],
            "category_id" => $_POST["category_id"] ?? null,
            "id" => $_POST["id"]
        ];
        $db->query($sql, $params);  
        header("Location: /show?id=" . $_POST["id"]);
        exit();
    }
}
require "views/posts/edit.view.php";