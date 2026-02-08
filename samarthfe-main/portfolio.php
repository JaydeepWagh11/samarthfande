<?php
$page_title = "Portfolio | FabElec - Recent Projects & Work Showcase";
$page_description = "Explore our latest work showcasing our expertise in fabrication and electrical services.";
include 'includes/header.php';
?>

<!-- Portfolio Section -->
<section id="portfolio" class="portfolio-section">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Our Portfolio</span>
            <h2 class="section-heading">
                Recent <span class="text-gradient">Projects</span>
            </h2>
            <p class="section-subheading">
                Explore our latest work showcasing our expertise in fabrication and electrical services.
            </p>
        </div>

        <div class="portfolio-filter">
            <button class="filter-btn active" data-filter="all">All Projects</button>
           
            <button class="filter-btn" data-filter="commercial">Commercial</button>
        </div>

        <div class="portfolio-grid">
            <div class="portfolio-item" data-category="electrical">
                <div class="portfolio-image">
                   <img src="umrane.jpg" alt="Industrial Warehouse Wiring" />
                    <div class="portfolio-overlay">
                        <span class="portfolio-category">Electrical</span>
                        <h3>DTC Installation</h3>
                        <p>Complete electrical installation for 50,000 sq ft warehouse</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item" data-category="fabrication">
                <div class="portfolio-image">
                    <img src="mungase.jpg" alt="Custom Steel Staircase" />
                    <div class="portfolio-overlay">
                        <span class="portfolio-category">Electrical</span>
                        <h3>DTC Installation</h3>
                        <p>Beautiful spiral staircase with modern design</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item" data-category="electrical commercial">
                <div class="portfolio-image">
                    <img src="mungase2.jpg" alt="DTC Installation" />
                    <div class="portfolio-overlay">
                        <span class="portfolio-category">Electrical</span>
                        <h3>DTC Installation</h3>
                        <p>Complete electrical panel modernization for office building</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item" data-category="fabrication">
                <div class="portfolio-image">
                    <img src="umrane2.jpg" alt="DTC Installation" />
                    <div class="portfolio-overlay">
                        <span class="portfolio-category">Electrical</span>
                        <h3>DTC Installation</h3>
                        <p>Elegant entrance gates with automated opening system</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item" data-category="electrical">
                <div class="portfolio-image">
                    <img src="valwade.jpg" alt="DTC Installation" />
                    <div class="portfolio-overlay">
                        <span class="portfolio-category">Electrical</span>
                        <h3>DTC Installation</h3>
                        <p>Complete smart home automation system integration</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item" data-category="fabrication commercial">
                <div class="portfolio-image">
                    <img src="aghar.jpg" alt="DTC Installation" />
                    <div class="portfolio-overlay">
                        <span class="portfolio-category">Electrical</span>
                        <h3>DTC Installation</h3>
                        <p>Heavy-duty steel framework for industrial facility</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Stats Section -->
<section id="project-stats" class="project-stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-number">500+</div>
                <div class="stat-card-label">Projects Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-number">200+</div>
                <div class="stat-card-label">Electrical Installations</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-number">150+</div>
                <div class="stat-card-label">Fabrication Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-number">100%</div>
                <div class="stat-card-label">Client Satisfaction</div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

