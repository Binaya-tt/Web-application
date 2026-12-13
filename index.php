
<?php

require_once 'functions.php';
require_once 'functions.php';

// Course details
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and how to create websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=500",
        "alt" => "Web development code on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Cyber Security",
        "description" => "Learn about online safety and protecting data.",
        "image" => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=500",
        "alt" => "Cyber security technology",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Game Development",
        "description" => "Learn how to design and create simple games.",
        "image" => "https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=500",
        "alt" => "Video game screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]

];

// Beginner courses
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Course summaries
$courseSummaries = getCourseSummaries($featuredCourses);

// Total study time
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Corner</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>Study Corner</h1>
        <p>Your place to learn and explore</p>
    </header>

    <!-- Navigation -->
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>

    <!-- Main Content -->
    <main id="home">

        <div class="content">

            <!-- Welcome Section -->
            <section class="welcome">

                <div class="welcome-text">
                    <h2>Welcome to Study Corner</h2>

                    <p>
                        Welcome to Study Corner! This website provides
                        students with useful study materials, online
                        courses and learning resources.
                    </p>
                </div>

                <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=900"
                     alt="Student studying at a desk">

            </section>

            <!-- Courses Section -->
            <section id="courses" class="full">

                <h2>Our Courses</h2>

                <div class="courses">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article>

                            <img src="<?= htmlspecialchars($course['image']) ?>"
                                 alt="<?= htmlspecialchars($course['alt']) ?>">

                            <h3><?= htmlspecialchars($course['title']) ?></h3>

                            <p><?= htmlspecialchars($course['description']) ?></p>

                            <p>
                                <strong>Level:</strong>
                                <?= htmlspecialchars($course['category']['Level']) ?>
                            </p>

                            <p>
                                <strong>Length:</strong>
                                <?= htmlspecialchars($course['category']['Length']) ?>
                            </p>

                            <a href="https://www.w3schools.com/">
                                Learn More
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- Beginner Courses -->
            <section class="full">

                <h2>Beginner Courses</h2>

                <div class="courses">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article>

                            <img src="<?= htmlspecialchars($course['image']) ?>"
                                 alt="<?= htmlspecialchars($course['alt']) ?>">

                            <h3><?= htmlspecialchars($course['title']) ?></h3>

                            <p><?= htmlspecialchars($course['description']) ?></p>

                            <p>
                                <strong>Level:</strong>
                                <?= htmlspecialchars($course['category']['Level']) ?>
                            </p>

                            <p>
                                <strong>Length:</strong>
                                <?= htmlspecialchars($course['category']['Length']) ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- Course at a Glance -->
            <section class="full">

                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>

                <p class="total-time">
                    Total study time: <?= $totalWeeks ?> weeks
                </p>

            </section>

            <!-- Resources Section -->
            <section id="resources">

                <h2>Study Resources</h2>

                <p>Useful websites for students:</p>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com/">W3Schools</a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/">Khan Academy</a>
                    </li>

                    <li>
                        <a href="https://www.wikipedia.org/">Wikipedia</a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/">Coursera</a>
                    </li>
                </ul>

            </section>

            <!-- About Section -->
            <section id="about">

                <h2>About Us</h2>

                <p>
                    Study Corner is a simple learning platform made
                    to help students find useful educational materials
                    and improve their knowledge.
                </p>

                <p>
                    Our aim is to make learning easy and interesting
                    for every student.
                </p>

            </section>

            <!-- Media Section -->
            <section id="media" class="full">

                <h2>Learning Media</h2>

                <div class="media-content">

                    <figure>

                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=900"
                             alt="Students learning in a classroom">

                        <figcaption>
                            Students learning together in a classroom.
                        </figcaption>

                    </figure>

                    <div class="media-details">

                        <h3>W3Schools HTML Tutorial Video</h3>

                        <p>Watch this video to learn HTML.</p>

                        <div class="video-container">

                            <iframe
                                src="https://www.youtube-nocookie.com/embed/BzYMFd-lQL4"
                                title="HTML Tutorial"
                                allowfullscreen>
                            </iframe>

                        </div>

                        <h3>Educational Audio</h3>

                        <p>Listen to this English learning lesson.</p>

                        <audio controls>

                            <source src="https://downloads.bbc.co.uk/learningenglish/features/6min/170803_6min_english_talk_download.mp3"
                                    type="audio/mpeg">

                            Your browser does not support audio.

                        </audio>

                    </div>

                </div>

            </section>

        </div>

        <!-- Study Tips -->
        <aside>

            <h2>Study Tips</h2>

            <ul>
                <li>Study every day.</li>
                <li>Read books regularly.</li>
                <li>Take short breaks.</li>
                <li>Practice what you learn.</li>
                <li>Make a daily timetable.</li>
            </ul>

            <h3>Notice</h3>

            <p>
                Keep learning and achieve your goals!
            </p>

        </aside>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Study Corner | All Rights Reserved</p>
    </footer>

</body>
</html>
