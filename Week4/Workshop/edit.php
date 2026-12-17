<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description FROM Courses WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$description = $record['Description'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Courses SET Title = :title, Description = :description
             WHERE CourseID = :id'
        );
        $stmt->execute(['title' => $title, 'description' => $description, 'id' => $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="styles.css">
    <title>Edit Course</title>
</head>
<body>
    <main>
        <section>
            <h1>Edit Course</h1>

            <?php if ($errors): ?>
                <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post">
                <label for="title">Title</label>
                <input type="text" id="title" name="title"
                       value="<?= htmlspecialchars($title) ?>">

                <label for="description">Description</label>
                <input type="text" id="description" name="description"
                       value="<?= htmlspecialchars($description) ?>">

                <button type="submit">Save changes</button>
            </form>
        </section>
    </main>
</body>
</html>