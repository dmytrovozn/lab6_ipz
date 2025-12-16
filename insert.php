<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "students_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $group_name = $_POST['group'];
    $hobby = $_POST['hobby'];
    $programming_languages = $_POST['programming_languages'];

    $sql = "INSERT INTO students (first_name, last_name, group_name, hobby, programming_languages)
            VALUES ('$first_name', '$last_name', '$group_name', '$hobby', '$programming_languages')";

    if ($conn->query($sql) === TRUE) {
        echo "Запис успішно додано!";
    } else {
        echo "Помилка: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
