<?php

function dd($value) {
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die();
}

$x = "Kaķēni";

dd($x); 

dd(isset($x));

if (isset($x)) {
    $y = $x;
} else {
    $y = "Ups!";
}

dd($y); 

$y_ternary = isset($x) ? $x : "Ups!";
dd($y_ternary);

$y_null = $x ?? "Ups!";
dd($y_null);

unset($x);

dd(isset($x));

$y_missing = $x ?? "Ups!";
dd($y_missing); 
