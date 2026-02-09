<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | IPHS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styleabout.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="images/logo.jpg" alt="IPHS Logo"> IPHS Campus
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"><ion-icon name="storefront-outline"></ion-icon> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="application.php"><ion-icon name="laptop-outline"></ion-icon> Apply</a></li>
                <li class="nav-item"><a class="nav-link" href="news.php"><ion-icon name="newspaper-outline"></ion-icon> News</a></li>
                <li class="nav-item"><a class="nav-link active" href="about.php"><ion-icon name="business-outline"></ion-icon> About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php"><ion-icon name="chatbubbles-outline"></ion-icon> Contact Us</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero text-center text-white">
    <h1>Welcome to IPHS Campus</h1>
    <p>Empowering Education, Inspiring Innovation</p>
</div>

<!-- About Us Section -->
<div class="container py-5">
    <div class="card about-card p-4 shadow-lg">
        <h2 class="text-primary mb-3">About Us</h2>
        <p><strong>IPHS Campus</strong> is committed to producing highly skilled professionals in <span class="highlight">Construction, IT, and Management</span>. With a decade of global experience, we bridge the skills gap through practical education and recognized qualifications.</p>

        <h4 class="text-success mt-4"><ion-icon name="business-outline"></ion-icon> Our Background</h4>
        <p>Established to meet growing industry demands, <strong>IPHS</strong> equips students with practical, job-ready skills for competitive careers.</p>

        <h4 class="text-danger mt-4"><ion-icon name="eye-outline"></ion-icon> Founder’s Vision</h4>
        <p>Founded by a Chartered Professional Engineer, our goal is to offer <strong>globally accredited diplomas</strong> and degrees, empowering students to succeed internationally.</p>

        <h4 class="text-warning mt-4"><ion-icon name="ribbon-outline"></ion-icon> Accreditation</h4>
        <p>IPHS is actively pursuing approvals from <strong>TVEC</strong> and collaborations with <strong>City & Guilds</strong> for enhanced recognition.</p>

        <h4 class="text-info mt-4"><ion-icon name="planet-outline"></ion-icon> Our Unique Approach</h4>
        <p>We deliver specialized training relevant to the <strong>international job market</strong>, especially in the Middle East, making our graduates highly employable.</p>

        <h4 class="text-secondary mt-4"><ion-icon name="trophy-outline"></ion-icon> Commitment to Excellence</h4>
        <ul>
            <li>✔️ Globally recognized courses</li>
            <li>✔️ Partnerships with leading institutions</li>
            <li>✔️ Industry-relevant learning</li>
            <li>✔️ Career-driven training</li>
        </ul>

        <h4 class="text-dark mt-4"><ion-icon name="megaphone-outline"></ion-icon> Join IPHS Today</h4>
        <p>Whether you're a student or working professional, <strong>IPHS</strong> is your gateway to a brighter future. Enroll now and start your journey!</p>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
