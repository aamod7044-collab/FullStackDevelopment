<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        deleteImage($record['CourseImage']);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

require __DIR__ . '/header.php';
?>
<main>
    <?php if ($error): ?>
        <p class="errors"><?= e($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete <strong><?= e($record['CourseTitle']) ?></strong>?</p>

    <form method="post" class="search-form">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
<?php require __DIR__ . '/footer.php'; ?>
