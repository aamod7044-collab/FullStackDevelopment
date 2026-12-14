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

$errors = [];
$title = $record['CourseTitle'];
$description = $record['CourseDescription'];
$level = $record['CourseLevel'];
$weeks = $record['CourseWeeks'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $weeks = trim($_POST['weeks'] ?? '');

    $errors = validateCourse($title, $description, $level, $weeks);
    $imageFile = uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET CourseTitle = :title, CourseDescription = :description,
                     CourseImage = COALESCE(:image, CourseImage),
                     CourseLevel = :level, CourseWeeks = :weeks
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'level' => $level,
                'weeks' => $weeks,
                'id' => $id,
            ]);
            if ($imageFile !== null) {
                deleteImage($record['CourseImage']); // remove the old image
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            deleteImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$heading = 'Edit Course';
$button = 'Save changes';
require __DIR__ . '/header.php';
require __DIR__ . '/form.php';
require __DIR__ . '/footer.php';
