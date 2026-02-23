<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<pre>";
    print_r($_POST);
    $name = $_POST['name'];

    if ($name == "pankaj") {
        echo "Name is pankaj.<br>";
    } else {
        echo "<script>
            alert('Name kuch or hai === $name');
            window.location.href = 'index.html';
          </script>";
        exit();
    }
}
?>