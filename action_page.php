<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<pre>";
    print_r($_POST);
    $name = $_POST['name'];

    if ($name == "pankaj") {
        echo "Name is pankaj.<br>";

    } else {
        echo "Name kuch or  hai  === " . $name . "<br>";
        echo "header('Location: index.html')";
    }
}
