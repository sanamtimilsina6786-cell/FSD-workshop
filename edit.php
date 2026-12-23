<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, description, level, link, image FROM learning_courses WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$errors = [];
$course = $record;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = readCourseForm();
    $errors = validateCourse($course);
    $image  = uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE learning_courses
                 SET title = :title, description = :description, level = :level,
                     link = :link, image = COALESCE(:image, image)
                 WHERE id = :id'
            );
            $stmt->execute([
                'title'       => $course['title'],
                'description' => $course['description'],
                'level'       => $course['level'],
                'link'        => $course['link'] ?: null,
                'image'       => $image, // NULL keeps the current image
                'id'          => $id,
            ]);
            if ($image !== null) {
                deleteImage($record['image']);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            deleteImage($image);
            error_log($ex->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Edit Course';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>
<section>
  <h2>Edit Course</h2>
  <?php require __DIR__ . '/form.php'; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
