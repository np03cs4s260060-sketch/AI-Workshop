<?php
    require_once 'functions.php';

    $featuredCourses = [
        [
            "title" => "Full Stack Web Development",
            "description" => "Master semantic HTML5, modern CSS layouts, PHP, and database integration.",
            "image" => "web.svg",
            "alt" => "Illustration representing Full Stack Web Development with HTML, CSS, and PHP",
            "category" => [
                "Code" => "5CS045",
                "Level" => "Beginner",
                "Length" => "6 weeks"
            ]
        ],
        [
            "title" => "Object-Oriented Programming",
            "description" => "Learn clean software architecture, classes, inheritance, and design patterns.",
            "image" => "oop.svg",
            "alt" => "Illustration representing Object-Oriented Programming classes and inheritance",
            "category" => [
                "Code" => "5CS021",
                "Level" => "Intermediate",
                "Length" => "7 weeks"
            ]
        ],
        [
            "title" => "Database Management",
            "description" => "Design normalized relational databases and write efficient SQL queries.",
            "image" => "db.svg",
            "alt" => "Illustration representing Database Management and SQL schemas",
            "category" => [
                "Code" => "5CS030",
                "Level" => "Beginner",
                "Length" => "6 weeks"
            ]
        ]
    ];

    $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
    $courseSummaries = getCourseSummaries($featuredCourses);
    $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduHub | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="brand">
            <h1>EduHub</h1>
            <p>Your Academic Resource &amp; Study Companion</p>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#beginner">Beginner Courses</a></li>
                <li><a href="#glance">At a Glance</a></li>
                <li><a href="#materials">Study Materials</a></li>
                <li><a href="#multimedia">Multimedia</a></li>
            </ul>
        </nav>
    </header>

    <div class="page-layout">
        <main class="main-content">

            <section id="courses" class="content-section">
                <h2>Featured Courses</h2>
                <p>Explore core modules designed to build practical full-stack and computer science skills.</p>
                
                <div class="card-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <div class="card-body">
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <ul>
                                    <li>Module Code: <?= $course["category"]["Code"] ?></li>
                                    <li>Level: <?= $course["category"]["Level"] ?></li>
                                    <li>Duration: <?= formatDuration((int) $course["category"]["Length"]) ?></li>
                                </ul>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="beginner" class="content-section">
                <h2>Beginner Courses</h2>
                <p>New to programming? Start with these beginner-friendly modules.</p>

                <div class="card-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <div class="card-body">
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <ul>
                                    <li>Module Code: <?= $course["category"]["Code"] ?></li>
                                    <li>Level: <?= $course["category"]["Level"] ?></li>
                                    <li>Duration: <?= formatDuration((int) $course["category"]["Length"]) ?></li>
                                </ul>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="glance" class="content-section">
                <h2>Course at a Glance</h2>
                <p>Quick overview of module durations across our curriculum:</p>

                <ul class="resource-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>

                <p style="margin-top: 1rem; font-weight: bold; color: #1e3a8a;">
                    Total study time: <?= formatDuration($totalWeeks) ?>
                </p>
            </section>

            <section id="materials" class="content-section">
                <h2>Study Materials &amp; Guides</h2>
                <p>Download lecture slides, revision checklists, and structured lab sheets before your weekly sessions.</p>

                <figure class="featured-figure">
                    <img src="workflow.svg" alt="Three-step weekly learning workflow diagram: Lecture Notes, Lab Practice, and Weekly Quiz">
                    <figcaption>Figure 1: Recommended three-step weekly study workflow for mastering full-stack modules.</figcaption>
                </figure>

                <ul class="resource-list">
                    <li><strong>Week 1 Cheat Sheet:</strong> Semantic HTML5 Tags &amp; Accessibility Basics (PDF)</li>
                    <li><strong>Week 2 Guide:</strong> PHP Arrays, Loops &amp; Built-in Functions (PDF)</li>
                    <li><strong>Lab Starter Pack:</strong> Sample Project Folder Structure &amp; Git Workflow</li>
                </ul>
            </section>

            <section id="multimedia" class="content-section">
                <h2>Multimedia Learning Hub</h2>
                <p>Watch quick concept walkthroughs or listen to study podcasts while commuting.</p>

                <div class="media-container">
                    <article class="media-box">
                        <h3>Video Lecture: Understanding the Web</h3>
                        <video controls width="100%">
                            <source src="lecture-intro.mp4" type="video/mp4">
                            Your browser does not support the HTML5 video tag.
                        </video>
                    </article>

                    <article class="media-box">
                        <h3>Audio Study Note: Exam Prep Tips</h3>
                        <p>Listen to a short audio summary on managing weekly coursework deadlines:</p>
                        <audio controls>
                            <source src="study-tips.mp3" type="audio/mpeg">
                            Your browser does not support the HTML5 audio element.
                        </audio>
                    </article>
                </div>
            </section>

        </main>

        <aside id="announcements" class="sidebar">
            <section class="sidebar-widget">
                <h3>Announcements</h3>
                <ul>
                    <li><strong>Workshop 2 Submission:</strong> Push PHP array updates to GitHub and Herald server.</li>
                    <li><strong>Lab Hours:</strong> Extra peer-tutoring available every Wednesday at 2:00 PM.</li>
                </ul>
            </section>

            <section class="sidebar-widget">
                <h3>Quick Academic Links</h3>
                <ul>
                    <li><a href="#courses">All Courses</a></li>
                    <li><a href="#beginner">Beginner Track</a></li>
                    <li><a href="#glance">Study Timeline</a></li>
                </ul>
            </section>
        </aside>
    </div>

    <footer class="site-footer">
        <p>&copy; 2026 EduHub Student Learning Resource Platform | 5CS045 Full Stack Web Development</p>
    </footer>

</body>
</html>