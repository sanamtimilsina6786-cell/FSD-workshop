<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, image FROM learning_courses WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM learning_courses WHERE id = :id');
        $del->execute(['id' => $id]);
        deleteImage($record['image']);
        header('Location: index.php');
        exit;
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete Course';
require __DIR__ . '/header.php';
?>
<section>
  <h2>Delete Course</h2>
  <?php if ($error): ?>
    <p class="errors"><?= e($error) ?></p>
  <?php endif; ?>
  <p>Are you sure you want to delete <strong><?= e($record['title']) ?></strong>?</p>
  <form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
  </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
