<?php
$pageTitle = 'About Us';
include __DIR__ . '/includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Power Bismillah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <h1>About Power Bismillah</h1>
            <p>We are an innovative advertising and digital solutions agency delivering creative strategy, design, and development. We combine data-driven marketing with beautiful design to build products and campaigns that perform.</p>
        </div>
    </section>

<!-- Mission Section -->
<section class="mission-section">
    <div class="container">
        <div class="mission-content">
            <div class="mission-text">
                <div class="mission-icon">🎯</div>
                <h2>Our Mission</h2>
                <p>To enable brands to communicate their stories effectively and grow through meaningful digital experiences. We believe in the power of creativity combined with data to drive real business results for our clients.</p>
            </div>
            <div class="mission-visual">
                <img src="assets/images/mission.jpg" alt="Our Mission" onerror="this.src='https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'; this.alt='Our Mission'">
            </div>
        </div>
    </div>
</section>
    <!-- Team Section -->
<section class="team-section">
    <div class="container">
        <div class="team-container">
            <div class="team-image">
                <img src="assets/images/Team1.jpg" alt="Power Bismillah Team" onerror="this.src='https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; this.alt='Our Creative Team'">
            </div>
            <div class="team-content">
                <h2>Our Team</h2>
                <p>Our team is composed of passionate designers, innovative developers, and strategic marketers who work together to create exceptional digital experiences. We're united by our commitment to excellence and our passion for transforming brands through creative technology.</p>
                <p>Each team member brings unique expertise and perspective, allowing us to approach challenges from multiple angles and deliver comprehensive solutions that drive measurable results.</p>
                
                <div class="team-stats">
                    <div class="stat-item">
                        <div class="stat-number">15+</div>
                        <div class="stat-label">Team Members</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Projects Completed</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Client Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="values-container">
                <div class="values-header">
                    <h2>Our Values</h2>
                    <p>The principles that guide everything we do at Power Bismillah</p>
                </div>
                
                <div class="values-grid">
                    <div class="value-item">
                        <div class="value-icon">💡</div>
                        <h3>Innovation</h3>
                        <p>We constantly push boundaries and explore new technologies to deliver cutting-edge solutions that set our clients apart.</p>
                    </div>
                    
                    <div class="value-item">
                        <div class="value-icon">🤝</div>
                        <h3>Collaboration</h3>
                        <p>We believe in the power of teamwork and work closely with our clients as partners in their success journey.</p>
                    </div>
                    
                    <div class="value-item">
                        <div class="value-icon">🎯</div>
                        <h3>Excellence</h3>
                        <p>We're committed to delivering exceptional quality in every project, paying attention to every detail that matters.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your Digital Presence?</h2>
                <p>Let's work together to create meaningful digital experiences that drive growth for your brand.</p>
                <a href="contacts.php" class="cta-button">Get Started Today</a>
            </div>
        </div>
    </section>

    <script>
        // Add scroll animations
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Animate value items
            const valueItems = document.querySelectorAll('.value-item');
            valueItems.forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
                item.style.transition = 'all 0.6s ease';
                observer.observe(item);
            });

            // Animate team section
            const teamImage = document.querySelector('.team-image');
            const teamContent = document.querySelector('.team-content');
            
            if (teamImage) {
                teamImage.style.opacity = '0';
                teamImage.style.transform = 'translateX(-50px) rotate(-2deg)';
                teamImage.style.transition = 'all 0.8s ease';
                observer.observe(teamImage);
            }
            
            if (teamContent) {
                teamContent.style.opacity = '0';
                teamContent.style.transform = 'translateX(50px)';
                teamContent.style.transition = 'all 0.8s ease 0.2s';
                observer.observe(teamContent);
            }
        });
    </script>
</body>
</html>

<?php include __DIR__ . '/includes/footer.php'; ?>