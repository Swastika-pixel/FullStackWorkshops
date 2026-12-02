<?php require_once 'functions.php'; ?>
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
            </ul>
		</nav>
	</header>

	<main>
<section id="courses">
	<h2>Courses</h2>
	<?php
		$featuredCourses = [
		  [
		    "title" => "Full Stack Development",
		    "description" => "Full Stack Development is the basic introductory course to php, mysql and security.",
		    "image" => "https://media.istockphoto.com/id/1363276509/photo/teacher-giving-computer-science-lecture-to-diverse-multiethnic-group-of-female-and-male.jpg?s=1024x1024&w=is&k=20&c=H5Dhh4QacrUmdxW7ncdWsB-1Xh1FOx8ivshDh7Y3sJc=",
		    "alt" => "Teacher giving lecture about computer science.",
		    "category" => ["Level" => "Beginner", "Length" => "12 weeks"]
		  ],
		  [
		    "title" => "Concept Of Ai",
		    "description" => "Concept of AI is the basic introductory machine learning code built on mathematics concepts and python programming.",
		    "image" => "https://www.openaccessgovernment.org/wp-content/uploads/2025/06/iStock-2164746643-1068x610.jpg",
		    "alt" => "A diagram of AI concept",
		    "category" => ["Level" => "Beginner","Length" =>"10 weeks"]
		  ],
		  [
		    "title" => "Object Oriented Design and Programming",
		    "description" => "Designing modular, scalable, and maintainable software by modeling real-world entities through objects, classes, and core design principles.",
		    "image" => "https://cdn-proxy.slickplan.com/wp-content/uploads/2025/08/class-diagram-dependency-relationship.jpg",
		    "alt" => "A class diagram with boxes and arrows",
		    "category" => ["Level" => "Intermediate", "Length" => "12 weeks"]
		  ],
		  [
		    "title" => "Internet Software Architecture",
		    "description" => "Designing scalable, reliable, and distributed web systems using modern protocols, APIs, and cloud-native architecture patterns.",
		    "image" => "https://media.istockphoto.com/id/2149328154/vector/lan-network-3d-diagram.jpg?s=612x612&w=0&k=20&c=0sWs7plVl8iAwxR1eNJVwWEROHpmzkNcM3BuGg4nQOg=",
		    "alt" => "A network of connected servers",
		    "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
		  ],
		  [
		    "title" => "Computational Mathematics",
		    "description" => "Solving complex continuous mathematical problems through numerical algorithms, scientific computing, and error-controlled simulations.",
		    "image" => "https://cdn.graphpad.com/faq/210/images/210aaa.png",
		    "alt" => "A graph plotted on datas",
		    "category" => ["Level" => "Advanced","Length" =>"12 weeks"]
		  ]
		];
		
		$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
		$courseSummaries = getCourseSummaries($featuredCourses);
		$totalWeeks = getTotalWeeks($featuredCourses);
		?>

	<?php foreach ($featuredCourses as $course): ?>
			<article>
				<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
				<h3><?= $course["title"] ?></h3>
				<p><?= $course["description"] ?></p>
				<span><?= $course["category"]["Level"] ?> | <?= $course["category"]["Length"] ?></span>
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
	<?php foreach ($beginnerCourses as $course): ?>
		<article>
			<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
			<h3><?= $course["title"] ?></h3>
			<p><?= $course["description"] ?></p>
			<span><?= $course["category"]["Level"] ?> | <?= $course["category"]["Length"] ?></span>
		</article>
	<?php endforeach; ?>
</section>

<section id="glance">
	<h2>Course at a glance</h2>
	<ul>
		<?php foreach ($courseSummaries as $summary): ?>
			<li><?= $summary ?></li>
		<?php endforeach; ?>
	</ul>
		<?php echo "<p>Total study time: " . formatDuration($totalWeeks) . "</p>"; ?>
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