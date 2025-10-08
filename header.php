<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Power Bismillah - Innovative Advertising & Digital Solutions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="logo">
                <img src="assets/images/logo.png" alt="Power Bismillah Logo">
            </div>
            
            <nav class="main-nav">
                <a href="index.php" class="active">Home</a>
                <a href="about.php">About</a>
                <a href="services.php">Services</a>
                <a href="career.php">Career</a>
                <a href="clients.php">Clients</a>
                <a href="contacts.php">Contact</a>
            </nav>
            
            <button class="nav-toggle">☰</button>
        </div>
    </header>

    <script>
        // Mobile navigation toggle
        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.main-nav').classList.toggle('active');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.main-nav a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelector('.main-nav').classList.remove('active');
            });
        });

        // Add active class to current page
        const currentPage = window.location.pathname.split('/').pop();
        document.querySelectorAll('.main-nav a').forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            }
        });
    </script>