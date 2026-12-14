<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$title = $description = $weeks = '';
$level = 'Beginner';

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
                'INSERT INTO courses (CourseTitle, CourseDescription, CourseImage, CourseLevel, CourseWeeks)
                 VALUES (:title, :description, :image, :level, :weeks)'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'level' => $level,
                'weeks' => $weeks,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            deleteImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$heading = 'Add Course';
$button = 'Add';
require __DIR__ . '/header.php';
require __DIR__ . '/form.php';
require __DIR__ . '/footer.php';
