<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$course = ['title' => '', 'description' => '', 'level' => '', 'link' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = readCourseForm();
    $errors = validateCourse($course);
    $image  = uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO learning_courses (title, description, level, link, image)
                 VALUES (:title, :description, :level, :link, :image)'
            );
            $stmt->execute([
                'title'       => $course['title'],
                'description' => $course['description'],
                'level'       => $course['level'],
                'link'        => $course['link'] ?: null,
                'image'       => $image,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            deleteImage($image);
            error_log($ex->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Add Course';
$buttonText = 'Add';
require __DIR__ . '/header.php';
?>
<section>
  <h2>Add Course</h2>
  <?php require __DIR__ . '/form.php'; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
