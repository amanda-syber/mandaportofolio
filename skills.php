<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills | My Portfolio</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<header>
    <nav class="navbar">
        <h2 class="logo">MyPortfolio.</h2>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="skills.php" class="active">Skills</a>
            <a href="projects.php">Projects</a>
            <a href="contact.php">Contact</a>
        </div>
    </nav>
</header>

<section class="page-section">

    <p class="welcome">MY ABILITIES</p>
    <h1>My <span>Skills</span></h1>

    <p class="skill-subtitle">
        Berikut beberapa kemampuan yang sedang saya pelajari.
        Klik salah satu skill untuk melihat deskripsinya.
    </p>

    <div class="card-container">

        <details class="card skill-card">
            <summary>
                <span>HTML</span>
                <span class="arrow">＋</span>
            </summary>
            <div class="skill-description">
                <h3>HyperText Markup Language</h3>
                <p>
                    HTML merupakan bahasa markup yang digunakan
                    untuk membuat struktur sebuah halaman website,
                    seperti judul, paragraf, gambar, tabel, dan link.
                </p>
            </div>
        </details>

        <details class="card skill-card">
            <summary>
                <span>CSS</span>
                <span class="arrow">＋</span>
            </summary>
            <div class="skill-description">
                <h3>Cascading Style Sheets</h3>
                <p>
                    CSS digunakan untuk mengatur tampilan website,
                    mulai dari warna, ukuran tulisan, layout,
                    background, hingga animasi.
                </p>
            </div>
        </details>

        <details class="card skill-card">
            <summary>
                <span>PHP</span>
                <span class="arrow">＋</span>
            </summary>
            <div class="skill-description">
                <h3>Hypertext Preprocessor</h3>
                <p>
                    PHP merupakan bahasa pemrograman server-side
                    yang digunakan untuk membuat website dinamis,
                    mengolah data, dan menjalankan fitur CRUD.
                </p>
            </div>
        </details>

        <details class="card skill-card">
            <summary>
                <span>MySQL</span>
                <span class="arrow">＋</span>
            </summary>
            <div class="skill-description">
                <h3>Database Management</h3>
                <p>
                    MySQL digunakan untuk menyimpan, mengelola,
                    dan mengambil data dari database website.
                </p>
            </div>
        </details>

    </div>
</section>

<footer>
    <p>© 2026 MyPortfolio. All Rights Reserved.</p>
</footer>

</body>
</html>