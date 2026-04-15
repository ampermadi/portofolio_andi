<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Portfolio</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        /* ================= HERO ================= */
        .hero{
            background:#f2f2f2;
            padding:80px 0;
        }

        .hero-img{
            width:200px;
            height:200px;
            border-radius:50%;
            background:#ccc;
        }

        /* ================= SKILLS ================= */
        .skills{
            background:#f6b5b5;
            padding:60px 0;
        }

        .skill-card{
            background:#e6ff00;
            padding:20px;
            height:100%;
            font-weight:bold;
        }

        /* ================= EXPERIENCE ================= */
        .experience{
            background:#c6e9c8;
            padding:60px 0;
        }

        /* ================= PROJECTS ================= */
        .projects{
            background:#b8a7ff;
            padding:60px 0;
        }

        .project-card{
            background:#cfcaf5;
            padding:20px;
        }

        /* ================= ABOUT ================= */
        .about{
            background:#c9f1f5;
            padding:60px 0;
        }

        .about-img{
            width:160px;
            height:160px;
            border-radius:50%;
            background:#bbb;
        }

        /* ================= FOOTER ================= */
        .footer{
            background:#000;
            color:white;
            padding:30px 0;
        }

        .project-card img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:6px;
        }

        .project-image{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:8px;
        }

        .project-card{
            background:#cfcaf5;
            padding:20px;
            border-radius:10px;
            height:100%;
        }

    </style>

</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">ANDI</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#skills">Skills</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#projects">Projects</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#experience">Experience</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<!-- ================= CONTENT ================= -->
@yield('content')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>