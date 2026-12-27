<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, UploadImage FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        if (!empty($record['UploadImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['UploadImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="styles.css">
    <title>Delete Course</title>
</head>
<body>
    <main>
        <section>
            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <p>Are you sure you want to delete
               <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

            <form method="post">
                <button type="submit">Yes, delete</button>
                <a href="index.php">Cancel</a>
            </form>
        </section>
    </main>
</body>
</html>