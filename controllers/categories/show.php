<?php

$pageTitle = "Emuārs - kategorija";
$customStyles = "post.css";

$sql = "SELECT * FROM categories WHERE id = :id";
$params = ["id" => $_GET["id"]];
$category = $db->query($sql, $params)->fetch();

require "views/categories/show.view.php";