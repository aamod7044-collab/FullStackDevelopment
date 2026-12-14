<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Cyber Security",
        "description" => "Learn about cyber threats and how to stay safe online.",
        "image" => "images/cyber.jpg",
        "alt" => "Cyber Security",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Networking",
        "description" => "Learn how computers connect and communicate.",
        "image" => "images/network.jpg",
        "alt" => "Computer Networking",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Learn programming and improve your coding skills.",
        "image" => "images/programming.jpg",
        "alt" => "Computer Programming",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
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

    <header id="home">
        <h1>StudyHub</h1>
        <p>A learning resource platform for cyber security students.</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner Courses</a>
        <a href="#resources">Resources</a>
        <a href="#multimedia">Multimedia</a>
        <a href="#contact">Contact</a>
    </nav>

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

                    <div class="cards">

                        <?php foreach ($featuredCourses as $course): ?>

                            <article>

                                <figure>
                                    <img src="<?= $course["image"] ?>"
                                         alt="<?= $course["alt"] ?>">

                                    <figcaption>
                                        <?= $course["title"] ?>
                                    </figcaption>
                                </figure>

                                <p><?= $course["description"] ?></p>

                                <p>
                                    Level: <?= $course["category"]["Level"] ?>
                                </p>

                                <p>
                                    Duration: <?= formatDuration((int) $course["category"]["Length"]) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <hr>

                <section id="beginner">

                    <h2>Beginner Courses</h2>

                    <p>Courses for students who are just getting started.</p>

                    <div class="cards">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article>

                                <figure>
                                    <img src="<?= $course["image"] ?>"
                                         alt="<?= $course["alt"] ?>">

                                    <figcaption>
                                        <?= $course["title"] ?>
                                    </figcaption>
                                </figure>

                                <p><?= $course["description"] ?></p>

                                <p>
                                    Level: <?= $course["category"]["Level"] ?>
                                </p>

                                <p>
                                    Duration: <?= formatDuration((int) $course["category"]["Length"]) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <hr>

                <section>

                    <h2>Courses at a Glance</h2>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li><?= $summary ?></li>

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

    <footer id="contact">

        <p>StudyHub | Student Learning Resource Platform</p>

        <p>Created by Aamod Timilsina</p>

        <p>Herald College Kathmandu</p>

        <p>
            Email:
            <a href="mailto:aamod7044@gmail.com">
                aamod7044@gmail.com
            </a>
        </p>

    </footer>

</body>

</html>