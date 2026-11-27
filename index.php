<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | My Portfolio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <h2 class="logo">MyPortfolio.</h2>

        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="about.php">About</a>
            <a href="skills.php">Skills</a>
            <a href="projects.php">Projects</a>
            <a href="contact.php">Contact</a>
        </div>
    </nav>
</header>

<section class="hero">

    <div class="hero-container">

        <div class="hero-content">

            <p class="welcome">WELCOME TO MY PORTFOLIO</p>

            <h1>
                Hallo, Saya <span>Dhea Amanda</span>
            </h1>

            <h3>Pelajar Rekayasa Perangkat Lunak</h3>

            <p>
                Saya sedang belajar membuat website dan
                mengembangkan kemampuan dalam bidang
                teknologi dan pemrograman.
            </p>

            <a href="about.php" class="btn">
                Kenali Saya
            </a>

        </div>

        <div class="hero-image">
            <img src="img/manda.jpeg" alt="Foto Profil">
        </div>

    </div>

</section>
<footer>
    <p>© 2026 MyPortfolio. All Rights Reserved.</p>
</footer>

</body>
</html>