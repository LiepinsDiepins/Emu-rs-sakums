<?php

require "Validator.php";

$pageTitle = "Rediģēt kategoriju";
$customStyles = "article.css";

$sql = "SELECT * FROM categories WHERE id = :id";
$params = ["id" => $_GET["id"]];
$category = $db->query($sql, $params)->fetch();

if (!$category) {
    header("Location: /categories");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    if (!Validator::string($_POST["category_name"], min: 3, max: 25)) {
        $errors["category_name"] = "Kategorijas nosaukumam jābūt no 3 līdz 25 rakstzīmēm";
    }

    if (empty($errors)) {
        $sql = "UPDATE categories 
                SET category_name = :category_name 
                WHERE id = :id";

        $params = [
            "category_name" => $_POST["category_name"],
            "id" => $_POST["id"]
        ];

        $db->query($sql, $params);

        header("Location: /categories/show?id=" . $_POST["id"]);
        exit();
    }
}

require __DIR__ . "/../../views/categories/edit.view.php";