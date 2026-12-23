<?php
// form.php - shared by add.php and edit.php
// needs $course, $errors and $buttonText
?>
<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="150" value="<?= e($course['title']) ?>" required />

  <label for="description">Description</label>
  <textarea id="description" name="description" maxlength="500" rows="4" required><?= e($course['description']) ?></textarea>

  <label for="level">Level</label>
  <select id="level" name="level" required>
    <option value="">Choose level</option>
    <?php foreach (LEVELS as $level): ?>
      <option value="<?= e($level) ?>" <?= $course['level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="link">Link (optional)</label>
  <input type="url" id="link" name="link" maxlength="255" value="<?= e($course['link'] ?? '') ?>" />

  <?php if (!empty($record['image'])): ?>
    <p>Current image</p>
    <img class="preview" src="<?= e(imageUrl($record['image'])) ?>" alt="Current course image" />
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp" />

  <button type="submit"><?= e($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>
