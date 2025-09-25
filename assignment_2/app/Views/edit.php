<!DOCTYPE html>
<html>
<head>
    <title>New task</title>
</head>
<body>

    <h2>Edit Task</h2>

    <form action="/tasks/update/<?= $task['id']?>"method="POST">

        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title"><br><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description"></textarea><br><br>

        <input type="submit" value="Submit">

    </form>

</body>
