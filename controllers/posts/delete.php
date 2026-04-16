<?php

require "Validator.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /");
    exit();
}
if (!Validator::number($_POST["id"])) {
    header("Location: /");
    exit();
}

$sql = "DELETE FROM posts WHERE id = :id";
$params = ["id" => $_POST["id"]];
$db->query($sql, $params);
header("Location: /");
exit();