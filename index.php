<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма для введення даних</title>
</head>
<body>
    <h1>Додавання студента</h1>
    <form action="insert.php" method="post">
        <label for="first_name">Ім'я:</label>
        <input type="text" id="first_name" name="first_name" required><br><br>
        <label for="last_name">Прізвище:</label>
        <input type="text" id="last_name" name="last_name" required><br><br>
	<label for="group">Група:</label>
	<input type="text" id="group" name="group" required><br><br>
        <label for="hobby">Хобі:</label>
        <textarea id="hobby" name="hobby"></textarea><br><br>
        <label for="programming_languages">Мови програмування:</label>
        <textarea id="programming_languages" name="programming_languages"></textarea><br><br>
        <button type="submit">Додати студента</button>
    </form>
</body>
</html>
