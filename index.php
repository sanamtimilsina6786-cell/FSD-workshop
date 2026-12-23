<?php
require __DIR__ . '/connect.php';
require_once 'functions.php';

$pageTitle = 'My Learning Website';

$search  = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$filter  = is_string($_GET['filter'] ?? null) ? trim($_GET['filter']) : '';
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.level = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM learning_courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = 'SELECT m.id, m.title, m.description, m.level, m.link, m.image'
     . $fromSql . $whereSql
     . ' ORDER BY m.id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

require_once 'header.php';
?>

      <section id="home" class="welcome">
        <h2>Welcome to My Learning Website</h2>
        <p>
          This website helps students find useful learning materials and
          tutorials.
        </p>
        <img src="images/study.svg" alt="A student studying" />
      </section>

<?php require 'courses.php'; ?>

      <!-- Resources and Sidebar -->
      <section id="resources" class="resource-layout">
        <div>
          <h2>Study Resources</h2>
          <article class="resource">
            <h3>HTML Tutorial</h3>
            <p>Read about HTML tags and elements.</p>
            <a href="https://www.w3schools.com/html/">Visit Tutorial</a>
          </article>

          <article class="resource">
            <h3>CSS Tutorial</h3>
            <p>Learn about colors, fonts and page layouts.</p>
            <a href="https://www.w3schools.com/css/">Visit Tutorial</a>
          </article>

          <article class="resource">
            <h3>Java Tutorial</h3>
            <p>Learn the basics of Java programming.</p>
            <a href="https://www.w3schools.com/java/">Visit Tutorial</a>
          </article>
        </div>

        <aside>
          <h3>Announcements</h3>
          <p>Complete your Week 1 workshop.</p>
          <p>Practice HTML and CSS regularly.</p>
          <h3>Useful Websites</h3>
          <ul>
            <li><a href="https://www.w3schools.com/">W3Schools</a></li>
            <li><a href="https://developer.mozilla.org/">MDN</a></li>
            <li><a href="https://github.com/">GitHub</a></li>
          </ul>
        </aside>
      </section>

      <!-- Video and Audio -->
      <section id="media">
        <h2>Learning Videos and Audio</h2>

        <div class="media-container">
          <div class="media-box">
            <h3>Video Lesson</h3>
            <video controls>
              <source src="media/lesson.mp4" type="video/mp4" />
              Your browser does not support video.
            </video>
            <p>HTML basics: tags, links and images.</p>
          </div>

          <div class="media-box">
            <h3>Audio Lesson</h3>
            <audio controls>
              <source src="media/lesson.mp3" type="audio/mpeg" />
              Your browser does not support audio.
            </audio>
            <p>HTML basics: tags, links and images.</p>
          </div>
        </div>
      </section>

      <!-- About -->
      <section id="about">
        <h2>About Us</h2>
        <p>
          My Learning Website is made to help students learn new things and
          improve their knowledge.
        </p>
      </section>

<?php require_once 'footer.php'; ?>
