<?php

require_once 'function.php';
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn how to create websites using HTML and CSS.",
        "image" => "web.jpg",
        "alt" => "Student learning web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Graphic Design",
        "description" => "Learn the basics of creative design and graphics.",
        "image" => "graphic.jpg",
        "alt" => "Graphic design workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Understand programming using Python.",
        "image" => "python.jpg",
        "alt" => "Python programming on a computer",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "UI and UX Design",
        "description" => "Discover how to design user-friendly websites.",
        "image" => "uiux.jpg",
        "alt" => "Website interface design",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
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

    <title>StudyHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="site-header">

        <nav>
            <a href="#" class="logo">Study<span>Hub</span></a>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>

    </header>

    <main>

        <div class="content">
            <section class="hero" id="home">

                <img
                    src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=700"
                    alt="Books and study materials"
                >

                <div class="hero-text">

                    <p>STUDENT LEARNING PLATFORM</p>

                    <h1>Welcome to StudyHub</h1>

                    <p>
                        Explore learning materials, improve your skills
                        and discover new educational resources.
                    </p>

                    <a href="#courses" class="button">Explore Courses</a>

                </div>

            </section>
            <section class="gallery-section" id="courses">

                <h2>Popular Courses</h2>

                <div class="gallery">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="card">

                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>"
                            >

                            <div class="card-body">

                                <p>
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    |
                                    <?= htmlspecialchars($course["category"]["Length"]) ?>
                                </p>

                                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                <p><?= htmlspecialchars($course["description"]) ?></p>

                                <a href="#">Learn More</a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>
            <section class="gallery-section">

                <h2>Beginner Courses</h2>

                <div class="gallery">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="card">

                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>"
                            >

                            <div class="card-body">

                                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                <p><?= htmlspecialchars($course["description"]) ?></p>

                                <p><?= formatDuration((int) $course["category"]["Length"]) ?></p>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>
            <section class="gallery-section">

                <h2>Course at a Glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>
                </ul>

                <p>
                    <strong>Total study time:</strong>
                    <?= formatDuration($totalWeeks) ?>
                </p>

            </section>
            <section class="gallery-section" id="resources">

                <h2>Learning Resources</h2>

                <article class="card">

                    <div class="card-body">
                        <h3>HTML Notes</h3>

                        <p>Learn the basics of HTML.</p>

                        <a href="https://www.w3schools.com/html/" class="card-link">
                            Read Notes
                        </a>
                    </div>

                </article>

                <article class="card">

                    <div class="card-body">
                        <h3>CSS Notes</h3>

                        <p>Learn how to style websites.</p>

                        <a href="https://www.w3schools.com/css/" class="card-link">
                            Read Notes
                        </a>
                    </div>

                </article>

            </section>

        </div>
        <aside>

            <h2>About StudyHub</h2>

            <figure>

                <img
                    src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?w=500"
                    alt="Students studying together"
                >

                <figcaption>Learning is a journey.</figcaption>

            </figure>

            <p>
                StudyHub helps students find useful educational
                materials and improve their knowledge.
            </p>

            <h3>Study Tips</h3>

            <ul>
                <li>Study every day.</li>
                <li>Take short breaks.</li>
                <li>Make useful notes.</li>
                <li>Practice regularly.</li>
            </ul>
            <div class="about-highlight">

                <div class="logo-icon">✦</div>

                <h3>StudyHub</h3>

                <p>Learn Better. Grow Smarter.</p>

            </div>

        </aside>

    </main>
    <footer id="contact">

        <p>StudyHub - Student Learning Platform</p>

        <p>Contact: studyhub@gmail.com</p>

    </footer>

</body>
</html>