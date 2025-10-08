<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Power Bismillah - Contact Us</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="logo">
                <img src="assets/images/logo.png" alt="Power Bismillah Logo">
            </div>
            
            <nav class="main-nav">
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="services.php">Services</a>
                <a href="career.php">Career</a>
                <a href="clients.php">Clients</a>
                <a href="contact.php">Contact</a>
            </nav>
            
            <button class="nav-toggle">☰</button>
        </div>
    </header>

    <section class="page container contact-page">
        <h1>Contact Us</h1>

        <div class="alert success" style="display: none;" id="successAlert">
            Thank you! Your message has been sent.
        </div>

        <div class="alert error" style="display: none;" id="errorAlert">
            <ul id="errorList"></ul>
        </div>

        <form method="post" action="/contact.php" class="contact-form" id="contactForm">
            <label>Name<br>
                <input type="text" name="name" id="name" required>
            </label>

            <label>Email<br>
                <input type="email" name="email" id="email" required>
            </label>

            <label>Message<br>
                <textarea name="message" id="message" required></textarea>
            </label>

            <button type="submit" class="btn primary">Send Message</button>
        </form>

        <div class="contact-info">
            <div class="contact-card">
                <h3>Address</h3>
                <p>123 Business Avenue<br>City, State 12345</p>
            </div>
            <div class="contact-card">
                <h3>Phone</h3>
                <p>+1 (555) 123-4567</p>
            </div>
            <div class="contact-card">
                <h3>Email</h3>
                <p>info@powerbismillah.com</p>
            </div>
        </div>
    </section>

    <script>
        // Mobile navigation toggle
        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.main-nav').classList.toggle('active');
        });

        // Form validation and submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Hide previous alerts
            document.getElementById('successAlert').style.display = 'none';
            document.getElementById('errorAlert').style.display = 'none';
            
            // Get form values
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            
            // Validate form
            const errors = [];
            
            if (name === '') {
                errors.push('Name is required.');
            }
            
            if (email === '') {
                errors.push('Email is required.');
            } else if (!isValidEmail(email)) {
                errors.push('Please enter a valid email address.');
            }
            
            if (message === '') {
                errors.push('Message is required.');
            }
            
            // Show errors or success
            if (errors.length > 0) {
                const errorList = document.getElementById('errorList');
                errorList.innerHTML = '';
                
                errors.forEach(error => {
                    const li = document.createElement('li');
                    li.textContent = error;
                    errorList.appendChild(li);
                });
                
                document.getElementById('errorAlert').style.display = 'block';
            } else {
                // In a real implementation, you would send the form data to the server here
                // For this example, we'll just show a success message
                document.getElementById('successAlert').style.display = 'block';
                document.getElementById('contactForm').reset();
                
                // Scroll to top to show success message
                window.scrollTo({ top: 100, behavior: 'smooth' });
            }
        });
        
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
    </script>
</body>
</html>