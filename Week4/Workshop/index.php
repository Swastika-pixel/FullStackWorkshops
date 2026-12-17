<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$stmt = $pdo->prepare(
    'SELECT c.CourseID, c.Title, c.Description, c.Image, c.Alt,
            c.LengthWeeks, l.LevelName
     FROM Courses c
     JOIN Levels l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();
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
            </ul>
		</nav>
	</header>

	<main>
<section id="courses">
    <h2>Courses</h2>

    <?php if (!$rows): ?>
        <p>No records found.</p>
    <?php endif; ?>

    <?php foreach ($rows as $row): ?>
        <article>
            <img src="<?= htmlspecialchars($row['Image']) ?>" alt="<?= htmlspecialchars($row['Alt']) ?>">
            <h3><?= htmlspecialchars($row['Title']) ?></h3>
            <p><?= htmlspecialchars($row['Description']) ?></p>
            <span><?= htmlspecialchars($row['LevelName']) ?> | <?= htmlspecialchars($row['LengthWeeks']) ?> weeks</span>
           <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
           <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
        </article>
    <?php endforeach; ?>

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
    <?php foreach ($rows as $row): ?>
        <?php if ($row['LevelName'] === 'Beginner'): ?>
            <article>
                <img src="<?= htmlspecialchars($row['Image']) ?>" alt="<?= htmlspecialchars($row['Alt']) ?>">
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
        <?php foreach ($rows as $row): ?>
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