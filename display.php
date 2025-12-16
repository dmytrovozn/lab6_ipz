<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "students_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT student_id, first_name, last_name, group_name, hobby, programming_languages FROM students";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h1>Список студентів</h1>";
    echo "<table border='1'><tr><th>ID</th><th>Ім'я</th><th>Прізвище</th><th>Група</th><th>Хобі</th><th>Мови програмування</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["student_id"]. "</td><td>" . $row["first_name"]. "</td><td>" . $row["last_name"]. "</td><td>" . $row["group_name"]. "</td><td>" . $row["hobby"]. "</td><td>" . $row["programming_languages"]. "</td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>
