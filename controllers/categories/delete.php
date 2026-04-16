<?php
require "Validator.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /categories");
    exit();
}

if (!Validator::number($_POST["id"])) {
    header("Location: /categories");
    exit();
}

$sql = "DELETE FROM categories WHERE id = :id";
$params = ["id" => $_POST["id"]];
$db->query($sql, $params);

header("Location: /categories");
exit();