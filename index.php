<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body class="page-body">
    <header class="header">
        <h1 class="header__title">Transport et Logistique</h1>
        <nav class="nav">
            <ul class="nav__list">
                <li class="nav__item"><a class="nav__link" href="index.php">Home</a></li>
                <li class="nav__item"><a class="nav__link" href="views/about.php">About</a></li>
                <li class="nav__item"><a class="nav__link" href="views/contact.php">Contact</a></li>
                <li class="nav__item"><a class="nav__link" href="views/services.php">Services</a></li>
                <li class="nav__item"><a class="nav__link" href="views/log_in.php">Log In</a></li>
            </ul>
        </nav>
    </header>
    <main class="main-content">
        <section class="hero-section">
            <p class="hero-section__subtitle">Fastest Delivery</p>
            <p class="hero-section__title">Providing Highest Quality Services 24 Houres a day</p>       
            <p class="hero-section__description">We are a company that provides transportation and logistics services.</p>
            <img class="hero-section__image" src="imgs/pexels-cottonbro-7541348.jpg" alt="a yellow truck">
        </section>
        <section class="mission-section">
            <p class="section-title">Our Mission</p>
            <p class="mission-section__description">We provide seamless, tech-driven transport solutions for a moving world.</p>
            <div class="mission-card"><p class="mission-card__text"><span class="mission-card__title">Integrated Network</span>Connecting global hubs through a single, intelligent interface designed for scale.</p></div>
            <div class="mission-card"><p class="mission-card__text"><span class="mission-card__title">Ironclad Reliability</span>Redundant systems and expert oversight ensure your cargo never stops moving.</p></div>
            <div class="mission-card"><p class="mission-card__text"><span class="mission-card__title">Precision Intelligence</span>AI-driven predictive analytics anticipating delays before they even occur.</p></div>
        </section>
        <section class="services-section">
            <p class="section-title">Our Services</p>
            
            <div class="service-card">
                <p class="service-card__text"><span class="service-card__title">Fleet Management</span>Autonomous scheduling, maintenance prediction, and capacity optimization across thousands of units.<span class="service-card__link">Explore Fleet</span></p>
            </div>
            <div class="service-card">
                <p class="service-card__text"><span class="service-card__title">Real-time Tracking</span>Live telemetry and GPS visualization for every single asset in transit.<span class="service-card__link">Active Monitoring</span></p>
            </div>
            <div class="service-card">
                <p class="service-card__text"><span class="service-card__title">Order Optimization</span>Algorithmic load balancing to reduce waste and maximize throughput.</p>
            </div>
        </section>
        <section class="contact-section">
            <p class="section-title">Contact Us</p>
            <input class="contact-form__input" type="text" name="message" id="message" placeholder="Message">
            <input class="contact-form__submit" type="submit" value="Send" placeholder="Send">
        </section>
    </main>
    <footer class="footer">
        <p class="footer__text">Copyright &copy; 2026 Transport et Logistique</p>
    </footer>

</body>
</html>