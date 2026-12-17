<?php
require __DIR__ . '/connect.php';

$levels = $pdo->query('SELECT LevelID, LevelName FROM Levels')->fetchAll();

$errors = [];
$title = $description = $image = $alt = $levelId = $weeks = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $levelId = trim($_POST['level'] ?? '');
    $weeks = trim($_POST['weeks'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (max 150 characters).';
    }
    if ($description === '' || $image === '' || $alt === '') {
        $errors[] = 'Description, image link and alt text are required.';
    }
    if (filter_var($levelId, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Choose a level.';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT) === false || $weeks < 1) {
        $errors[] = 'Length must be a whole number of weeks.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Courses (Title, Description, Image, Alt, LevelID, LengthWeeks)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$title, $description, $image, $alt, $levelId, $weeks]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
    <title>Add Course</title>
</head>
<body>
    <header>
        <h1>Add Course</h1>
        <a href="index.php">Back to courses</a>
    </header>

    <main>
        <section>
            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post">
                <p><label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>"></p>

                <p><label for="description">Description</label>
                <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea></p>

                <p><label for="image">Image link</label>
                <input type="text" id="image" name="image" value="<?= htmlspecialchars($image) ?>"></p>

                <p><label for="alt">Alt text</label>
                <input type="text" id="alt" name="alt" value="<?= htmlspecialchars($alt) ?>"></p>

                <p><label for="level">Level</label>
                <select id="level" name="level">
                    <option value="">Choose</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['LevelID'] ?>" <?= $levelId == $level['LevelID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select></p>

                <p><label for="weeks">Length (weeks)</label>
                <input type="text" id="weeks" name="weeks" value="<?= htmlspecialchars($weeks) ?>"></p>

                <button type="submit">Add</button>
            </form>
        </section>
    </main>
</body>
</html>