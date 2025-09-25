<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tasks</h1>
    <ul>
        <?php foreach ($tasks as $task): ?>
            <li><?= esc($task['title']) ?> - <?= esc($task['description']) ?>   <a href="/tasks/edit/<?= $task['id']?>">Edit</a> <a href="/tasks/delete/<?= $task['id']?>" onclick="return confirm('Are you sure you want to delete this task?');">Delete</a></li>
        <?php endforeach; ?>
    </ul>
    <a href="new" class="btn btn-primary">Add new task</a>
</body>
</html>