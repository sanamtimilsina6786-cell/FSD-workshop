<?php
// functions.php - helper functions

const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

// Safely print text inside HTML
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

// Read the form values sent by add.php / edit.php
function readCourseForm(): array
{
    $course = [];
    foreach (['title', 'description', 'level', 'link'] as $field) {
        $value = $_POST[$field] ?? '';
        $course[$field] = is_string($value) ? trim($value) : '';
    }
    return $course;
}

// Return a list of error messages (empty list = valid)
function validateCourse(array $course): array
{
    $errors = [];
    if ($course['title'] === '' || mb_strlen($course['title']) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if ($course['description'] === '' || mb_strlen($course['description']) > 500) {
        $errors[] = 'Description is required (maximum 500 characters).';
    }
    if (!in_array($course['level'], LEVELS, true)) {
        $errors[] = 'Please choose a level.';
    }
    $link = $course['link'];
    if ($link !== '' && (mb_strlen($link) > 255 || !preg_match('#^https?://#i', $link)
            || !filter_var($link, FILTER_VALIDATE_URL))) {
        $errors[] = 'Link must be a valid http:// or https:// address.';
    }
    return $errors;
}

// Validate and save the uploaded image. Returns the new file name, or null.
function uploadImage(array &$errors): ?string
{
    $file = $_FILES['file'] ?? null;
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }

    // Do not upload if other fields already have errors
    if ($errors) {
        return null;
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }
    return $name;
}

// Remove an image file from uploads/
function deleteImage(?string $name): void
{
    if (!empty($name)) {
        $path = __DIR__ . '/uploads/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

// Image shown on a course card; uses a placeholder if there is no file
function imageUrl(?string $name): string
{
    if (!empty($name) && is_file(__DIR__ . '/uploads/' . basename($name))) {
        return 'uploads/' . rawurlencode(basename($name));
    }
    return 'images/no-image.svg';
}
