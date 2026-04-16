<?php

$pageTitle = "Emuārs - ieraksts";
$customStyles = "post.css";

if (!isset($_GET["id"]) || $_GET["id"] == "") {
    http_response_code(404);
    require "controllers/404.php";
    die();
}

$sql = "SELECT posts.*, categories.category_name 
        FROM posts 
        LEFT JOIN categories ON posts.category_id = categories.id 
        WHERE posts.id = :id";
$params = ["id" => $_GET["id"]];
$post = $db->query($sql, $params)->fetch();

if (!$post) {
    header("Location: /categories");
    exit();
}

require "views/posts/show.view.php";