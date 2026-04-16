<?php

require "Validator.php";
$pageTitle = "Izveidot kategoriju";
$customStyles = "article.css";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    if (!Validator::string($_POST["category_name"], min: 3, max:  50)) {
        $errors["category_name"] = "Kategoriju nosaukumam jābūt no 3 līdz 25 rakstzīmēm";
    }
    
    if (empty($errors)) {
        $sql = "INSERT INTO categories (category_name) VALUES (:category_name)";
        $params = ["category_name" => $_POST["category_name"]];
        $db->query($sql, $params);
        

        header("Location: /categories");
        exit();
    }
}

require "views/categories/create.view.php";