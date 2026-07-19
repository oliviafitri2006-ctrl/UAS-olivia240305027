<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}

date_default_timezone_set("Asia/Jakarta");

$nama = "Olivia Safitri";
$profesi = "Graphic Designer";
$email = "oliviafitri2006@gmail.com";
$wa = "087756973576";
$website = "https://oliviafitri2006-ctrl.github.io/Olivia-Printing-Fhoto-/";
$tahun = date("Y");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nama; ?> | <?php echo $profesi; ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#home">
            <?php echo $nama; ?>
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#education">Education</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#skills">Skills</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>

                </li>

                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a href="logout.php" class="btn btn-danger fw-bold">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<!-- ================= HERO ================= -->

<section id="home" class="hero d-flex align-items-center">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 text-white">

                <h5 class="mb-3">
                    Hello, I'm
                </h5>

                <h1 class="fw-bold">
                    <?php echo $nama; ?>
                </h1>

                <h2 class="mb-4">
                    <?php echo $profesi; ?>
                </h2>

                <p class="mb-4">
                    Informatics Education Student at
                    Hamzanwadi University and owner of
                    Olivia Printing Photo Shop.
                </p>

                <a href="#contact" class="btn btn-light btn-lg px-4 py-3">
                    Contact Me
                </a>

            </div>

            <div class="col-lg-6 text-center mt-5 mt-lg-0">

                <img src="olivia.jpeg"
                    class="profile-img img-fluid"
                    alt="Olivia Safitri">

            </div>

        </div>

    </div>

</section>

<!-- ================= ABOUT ================= -->

<section id="about" class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2>About Me</h2>

            <p class="lead">
                I am passionate about graphic design, branding, and digital printing.
                I enjoy creating attractive visual designs using CorelDRAW and always
                strive to create creative and professional work.
            </p>

        </div>

    </div>

</section>

<!-- ================= EDUCATION ================= -->

<section id="education" class="py-5 bg-dark text-white">

    <div class="container">

        <div class="text-center mb-5">

            <h2>Education</h2>

            <p>My Educational Background</p>

        </div>

        <div class="row g-4">

            <div class="col-md-6">

                <div class="edu-card h-100">

                    <h4>TK Islam Al Majidiah NW Kesik</h4>

                    <small>2010 - 2012</small>

                </div>

            </div>

            <div class="col-md-6">

                <div class="edu-card h-100">

                    <h4>MI NW Kesik</h4>

                    <small>2012 - 2018</small>

                </div>

            </div>

            <div class="col-md-6">

                <div class="edu-card h-100">

                    <h4>MTS Nurul Huda Batu Samban Lembar</h4>

                    <small>2018 - 2021</small>

                </div>

            </div>

            <div class="col-md-6">

                <div class="edu-card h-100">

                    <h4>SMKN 1 Sikur</h4>

                    <small>2021 - 2024</small>

                </div>

            </div>

            <div class="col-12">

                <div class="edu-card">

                    <h4>Universitas Hamzanwadi</h4>

                    <small>2024 - Present</small>

                    <p class="mt-2 mb-0">
                        Bachelor of Informatics Education
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= SKILLS ================= -->
<section id="skills" class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2>My Skills</h2>

            <p>Eksplor hasil karya saya dalam desain CorelDRAW, cetak foto, bingkai, banner, brosur, dan berbagai produk digital printing.</p>

            <a href="skill.php" class="btn btn-primary mt-3">
                Klik di sini untuk melihat skill saya
            </a>

        </div>

    </div>

</section>
<!-- ================= CONTACT ================= -->

<section id="contact" class="contact py-5">
   <div class="contact-item">
    <i class="fa-brands fa-whatsapp"></i>

    <div class="contact-text">
        <h4>WhatsApp</h4>
        <p>Hubungi saya melalui WhatsApp.</p>
        <a href="https://wa.me/6287756973576" target="_blank" class="btn-contact">
            Chat WhatsApp
        </a>
    </div>
</div>

<div class="contact-item">
    <i class="fa-solid fa-envelope"></i>

    <div class="contact-text">
        <h4>Email</h4>
        <p>Kirim email kepada saya.</p>
        <a href="mailto:oliviafitri2006@gmail.com" class="btn-contact">
            Kirim Email
        </a>
    </div>
</div>

<div class="contact-item">
    <i class="fa-solid fa-globe"></i>

    <div class="contact-text">
        <h4>Website</h4>
        <p>Kunjungi website saya.</p>
        <a href="https://oliviafitri2006-ctrl.github.io/Olivia-Printing-Fhoto-/" target="_blank" class="btn-contact">
            Kunjungi Website
        </a>
    </div>
</div>
</section>
<!-- ================= FOOTER ================= -->

<footer class="footer text-center">

    <div class="container">

        <h5><?php echo $nama; ?></h5>

        <p><?php echo $profesi; ?></p>

        <div class="social mb-3">

            <a href="<?php echo $website; ?>" target="_blank">
                <i class="fa-solid fa-globe"></i>
            </a>

            <a href="https://wa.me/62<?php echo substr($wa,1); ?>" target="_blank">
                <i class="fa-brands fa-whatsapp"></i>
            </a>

            <a href="mailto:<?php echo $email; ?>">
                <i class="fa-solid fa-envelope"></i>
            </a>

        </div>

        <p class="mb-0">
            © <?php echo $tahun; ?> <?php echo $nama; ?>. All Rights Reserved.
        </p>

    </div>

</footer>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>