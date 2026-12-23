<?php
// courses.php - the "Our Courses" section
// needs $rows, $search, $filter, $page, $totalPages from index.php
?>
      <!-- Courses -->
      <section id="courses">
        <h2>Our Courses</h2>

        <form method="get" action="index.php#courses" class="search-form">
          <input type="search" name="q" placeholder="Search" value="<?= e($search) ?>" />
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach (LEVELS as $level): ?>
              <option value="<?= e($level) ?>" <?= $filter === $level ? 'selected' : '' ?>><?= e($level) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="course-container">
          <?php foreach ($rows as $row): ?>
          <article class="course">
            <img src="<?= e(imageUrl($row['image'])) ?>" alt="<?= e($row['title']) ?>" />
            <h3><?= e($row['title']) ?></h3>
            <p><?= e($row['description']) ?></p>
            <p><small><?= e($row['level']) ?></small></p>
            <?php if (!empty($row['link'])): ?>
              <p><a href="<?= e($row['link']) ?>">Learn <?= e($row['title']) ?></a></p>
            <?php endif; ?>
            <div class="card-actions">
              <a href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['id'] ?>">Delete</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <div class="pagination">
          <?php for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams) . '#courses';
              $class = $i === $page ? ' class="active"' : '';
              echo '<a href="' . e($url) . '"' . $class . '>' . $i . '</a> ';
          } ?>
        </div>
      </section>
