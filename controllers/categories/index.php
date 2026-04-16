<?php

$pageTitle = "Kategorijas";
$customStyles = "categories.css";
$title = "Kategorijas";

$sql = "SELECT * FROM categories";
$categories = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

require "views/categories/index.view.php";