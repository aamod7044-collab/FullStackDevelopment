<?php

const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

function e($text) {
    return htmlspecialchars((string) $text);
}

function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
    return array_filter($courses, fn($course) => $course["CourseLevel"] === $level);
}

function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["CourseTitle"] . " (" . formatDuration((int) $course["CourseWeeks"]) . ")",
        $courses
    );
}

function getTotalWeeks($courses) {
    return array_reduce($courses, fn($total, $course) => $total + (int) $course["CourseWeeks"], 0);
}

// Returns a list of error messages for the course fields
function validateCourse($title, $description, $level, $weeks) {
    $errors = [];
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if ($description === '' || mb_strlen($description) > 500) {
        $errors[] = 'Description is required (maximum 500 characters).';
    }
    if (!in_array($level, LEVELS, true)) {
        $errors[] = 'Please choose a level.';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
        $errors[] = 'Weeks must be a whole number from 1 to 52.';
    }
    return $errors;
}

// Saves the uploaded image and returns its new name, or null
function uploadImage(&$errors) {
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $file = $_FILES['file'] ?? null;

    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }
    if ($errors) {
        return null; // do not keep the file if another field is wrong
    }
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }
    return $name;
}

function deleteImage($name) {
    if (!empty($name)) {
        $path = __DIR__ . '/uploads/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
