<?php
require 'auth_check.php';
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
    if ($description === '' || $alt === '') {
        $errors[] = 'Description and alt text are required.';
    }
    if (filter_var($levelId, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Choose a level.';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT) === false || $weeks < 1) {
        $errors[] = 'Length must be a whole number of weeks.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses (Title, Description, Image, Alt, LevelID, LengthWeeks, UploadImage)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$title, $description, $image, $alt, $levelId, $weeks, $imageFile]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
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

            <form method="post" enctype="multipart/form-data">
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
                <p><label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file"
                       accept="image/jpeg,image/png,image/webp"></p>
                <button type="submit">Add</button>
            </form>
        </section>
    </main>
</body>
</html>