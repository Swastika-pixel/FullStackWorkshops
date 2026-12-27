<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses c JOIN Levels l ON c.LevelID = l.LevelID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.Title, c.Description, c.Image, c.UploadImage, c.Alt,
               c.LengthWeeks, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
$allCourses = $pdo->query('SELECT c.*, l.LevelName' . $fromSql . ' ORDER BY c.CourseID DESC')->fetchAll();
$levels = $pdo->query('SELECT LevelID, LevelName FROM Levels')->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="styles.css">
	<title>StudyPortal</title>
</head>
<body>
	<header id="home">
	    <div class="brand">
			<h1>Study portal</h1>
			<p>This is a learning-related content platform.</p>
		</div>
		<nav>
			<ul id="nav-list">
            	<?php $navItems= 
            	["Home","Courses","Media","Resources","Contact"];
            	foreach($navItems as $navItem):
            ?>

            	<li><a href="#<?=strtolower($navItem)?>"><?= $navItem ?></a></li>

              <?php endforeach; ?>
              <li><a href="add.php">Add Course</a></li>
              <?php if (isset($_SESSION['user_id'])): ?>
                  <li><a href="logout.php">Logout</a></li>
              <?php else: ?>
                  <li><a href="login.php">Login</a></li>
                  <li><a href="register.php">Register</a></li>
              <?php endif; ?>
            </ul>
		</nav>
	</header>

	<main>
<section id="courses">
    <h2>Courses</h2>
    <form method="get" action="index.php">
    <input type="search" name="q" placeholder="Search"
           value="<?= htmlspecialchars($search) ?>">
    <select name="filter">
        <option value="">All</option>
        <?php foreach ($levels as $level): ?>
            <option value="<?= (int) $level['LevelID'] ?>" <?= $filter == $level['LevelID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['LevelName']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
	</form>
    <?php if (!$rows): ?>
        <p>No records found.</p>
    <?php endif; ?>

    <?php foreach ($rows as $row): ?>
        <article>
            <?php if (!empty($row['UploadImage'])): ?>
					   <img src="uploads/<?= rawurlencode($row['UploadImage']) ?>" alt="<?= htmlspecialchars($row['Alt']) ?>">
					  <?php else: ?>
					    <img src="<?= htmlspecialchars($row['Image']) ?>" alt="<?= htmlspecialchars($row['Alt']) ?>">
						<?php endif; ?>
            <h3><?= htmlspecialchars($row['Title']) ?></h3>
            <p><?= htmlspecialchars($row['Description']) ?></p>
            <span><?= htmlspecialchars($row['LevelName']) ?> | <?= htmlspecialchars($row['LengthWeeks']) ?> weeks</span>
           <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
           <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
        </article>
	    <?php endforeach; ?>

	    <?php
	    for ($i = 1; $i <= $totalPages; $i++) {
	        $linkParams = ['page' => $i];
	        if ($search !== '') {
	            $linkParams['q'] = $search;
	        }
	        if ($filter !== '') {
	            $linkParams['filter'] = $filter;
	        }
	        $url = 'index.php?' . http_build_query($linkParams);
	        echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
	    }
	    ?>
    <div>
        <h2>Learn via web</h2>
        <ul>
            <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank">MDN website</a></li>
            <li><a href="https://www.w3schools.com/html/default.asp" target="_blank">W3Schools HTML Tutorial</a></li>
        </ul>
    </div>
</section>

<section id="beginner">
    <h2>Beginner Courses</h2>
    <?php foreach ($allCourses as $row): ?>
        <?php if ($row['LevelName'] === 'Beginner'): ?>
            <article>
                <?php if (!empty($row['UploadImage'])): ?>
							    <img src="uploads/<?= rawurlencode($row['UploadImage']) ?>" alt="<?= htmlspecialchars($row['Alt'])?>">
								<?php else: ?>
							    <img src="<?= htmlspecialchars($row['Image']) ?>" alt="<?= htmlspecialchars($row['Alt']) ?>">
								<?php endif; ?>
                <h3><?= htmlspecialchars($row['Title']) ?></h3>
                <p><?= htmlspecialchars($row['Description']) ?></p>
            </article>
        <?php endif; ?>
    <?php endforeach; ?>
</section>

<section id="glance">
    <h2>Course at a glance</h2>
    <?php $totalWeeks = 0; ?>
    <ul>
        <?php foreach ($allCourses as $row): ?>
            <li><?= htmlspecialchars($row['Title']) ?> (<?= htmlspecialchars($row['LengthWeeks']) ?> weeks)</li>
            <?php $totalWeeks += (int) $row['LengthWeeks']; ?>
        <?php endforeach; ?>
    </ul>
    <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
</section>

		<section id="media">
			<h2>Video and Audio Lessons</h2>

			<video width="400" controls>
				<source src="computer.mp4" type="video/mp4">
			</video>
			<audio controls>
				<source src="raspberrymusic.mp3" type="audio/mpeg">
			</audio>

		</section>
		<section>
			<figure>
			<img src="https://img.magnific.com/free-photo/learning-education-ideas-insight-intelligence-study-concept_53876-120116.jpg?semt=ais_hybrid&w=740&q=80" alt="Learning through the computer">
			<figcaption>Learning through web browser portals.</figcaption>
			</figure>
		</section>
	</main>

	<aside>
		<section id="resources">
			<h3>Study Tips</h3>
			<img src="https://thumbs.dreamstime.com/b/open-notebook-desk-pen-laptop-sits-wooden-next-to-providing-space-writing-sketching-382345813.jpg" alt="Notebook and pen on a study desk">
			<ul>
				<li>Use active recall</li>
				<li>Prioritize hard or high-yield topics</li>
				<li>Revisit material across multiple days </li>
			</ul>
			<h3>Deadlines</h3>
			<ul>
				<li>Workshop-1 Submission</li>
				<li>Week-7 Quiz</li>
			</ul>
		</section>
		<section>
			<h3>Go-To</h3>
			<ul>
				<li><a href="#courses">All Courses</a></li>
				<li><a href="#media">Video and Audio</a></li>
			</ul>
		</section>
	</aside>

	<footer id="contact">
		<div>
			<h4>Study Portal</h4>
			<p>Learn Smartly.. with Study Portal</p>
		</div>
		<div>
			<h4>Contact</h4>
			<p>Email: help@studyportal.edu.np</p>
			<p>Kathmandu, Nepal</p>
		</div>
		<div>
			<h4>Links</h4>
			<p><a href="#resources">Resources</a></p>
			<p><a href="#home">Back</a></p>

		</div>
	</footer>
</body>
</html>