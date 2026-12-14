<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'CourseLevel = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM courses' . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare('SELECT * FROM courses' . $whereSql . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// All courses, for the sections that search and pages should not change
$stmt = $pdo->prepare('SELECT * FROM courses ORDER BY CourseID DESC');
$stmt->execute();
$allCourses = $stmt->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);

require __DIR__ . '/header.php';
?>

    <main>

        <section>
            <h2>Welcome to StudyHub</h2>
            <p>StudyHub is a simple website where students can find
            learning materials related to cyber security, networking
            and programming.</p>
        </section>

        <hr>

        <div class="container">

            <div>

                <section id="courses">

                    <h2>Featured Courses</h2>

                    <form method="get" action="index.php" class="search-form">
                        <input type="search" name="q" placeholder="Search" value="<?= e($search) ?>">
                        <select name="filter">
                            <option value="">All</option>
                            <?php foreach (LEVELS as $level): ?>
                                <option <?= $filter === $level ? 'selected' : '' ?>><?= $level ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Search</button>
                        <a href="index.php">Reset</a>
                    </form>

                    <?php if (!$rows): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <div class="cards">

                        <?php foreach ($rows as $course): ?>

                            <article>

                                <figure>
                                    <?php if (!empty($course["CourseImage"])): ?>
                                        <img src="uploads/<?= rawurlencode($course["CourseImage"]) ?>"
                                             alt="<?= e($course["CourseTitle"]) ?>">
                                    <?php endif; ?>

                                    <figcaption>
                                        <?= e($course["CourseTitle"]) ?>
                                    </figcaption>
                                </figure>

                                <p><?= e($course["CourseDescription"]) ?></p>

                                <p>Level: <?= e($course["CourseLevel"]) ?></p>

                                <p>Duration: <?= formatDuration((int) $course["CourseWeeks"]) ?></p>

                                <p>
                                    <a href="edit.php?id=<?= (int) $course["CourseID"] ?>">Edit</a>
                                    <a href="delete.php?id=<?= (int) $course["CourseID"] ?>">Delete</a>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <p class="pages">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php $query = http_build_query(array_filter(['q' => $search, 'filter' => $filter, 'page' => $i], 'strlen')); ?>
                            <a href="index.php?<?= e($query) ?>#courses"><?= $i ?></a>
                        <?php endfor; ?>
                    </p>

                </section>

                <hr>

                <section id="beginner">

                    <h2>Beginner Courses</h2>

                    <p>Courses for students who are just getting started.</p>

                    <div class="cards">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article>

                                <figure>
                                    <?php if (!empty($course["CourseImage"])): ?>
                                        <img src="uploads/<?= rawurlencode($course["CourseImage"]) ?>"
                                             alt="<?= e($course["CourseTitle"]) ?>">
                                    <?php endif; ?>

                                    <figcaption>
                                        <?= e($course["CourseTitle"]) ?>
                                    </figcaption>
                                </figure>

                                <p><?= e($course["CourseDescription"]) ?></p>

                                <p>Level: <?= e($course["CourseLevel"]) ?></p>

                                <p>Duration: <?= formatDuration((int) $course["CourseWeeks"]) ?></p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <hr>

                <section>

                    <h2>Courses at a Glance</h2>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li><?= e($summary) ?></li>

                        <?php endforeach; ?>

                    </ul>

                    <p>
                        <strong>
                            Total study time: <?= formatDuration($totalWeeks) ?>
                        </strong>
                    </p>

                </section>

                <hr>

                <section id="multimedia">

                    <h2>Multimedia Resources</h2>

                    <h3>Learning Video</h3>

                    <video controls>
                        <source src="media/learning.mp4" type="video/mp4">
                        Your browser does not support video.
                    </video>

                    <h3>Learning Audio</h3>

                    <audio controls>
                        <source src="media/learning.mp3" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>

                </section>

            </div>

            <aside id="resources">

                <h2>Learning Resources</h2>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com/" target="_blank">
                            W3Schools
                        </a>
                    </li>

                    <li>
                        <a href="https://tryhackme.com/" target="_blank">
                            TryHackMe
                        </a>
                    </li>

                    <li>
                        <a href="https://www.python.org/" target="_blank">
                            Python
                        </a>
                    </li>

                    <li>
                        <a href="https://www.php.net/" target="_blank">
                            PHP
                        </a>
                    </li>
                </ul>

                <hr>

                <h3>Study Tips</h3>

                <ul>
                    <li>Practise every day.</li>
                    <li>Take notes while learning.</li>
                    <li>Try practical exercises.</li>
                    <li>Take regular breaks.</li>
                </ul>

                <hr>

                <h3>About StudyHub</h3>

                <p>A student learning platform created as part of the
                Full Stack Web Development workshop.</p>

            </aside>

        </div>

    </main>

<?php require __DIR__ . '/footer.php'; ?>
