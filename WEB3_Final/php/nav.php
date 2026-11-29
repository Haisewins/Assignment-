<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">EduSource Jamaica</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a href="cusService.php" class="nav-link">Customer Service</a></li>
                <li class="nav-item"><a href="aboutUs.php" class="nav-link">About Us</a></li>
                <li class="nav-item"><a href="pricing.php" class="nav-link">Pricing</a></li>
                <li class="nav-item"><a href="contactUs.php" class="nav-link">Contact Us</a></li>
                <li class="nav-item"><a href="faq.php" class="nav-link">F.A.Qs</a></li>
                <li class="nav-item"><a href="library.php" class="nav-link">F.A.Qs</a></li>
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <li class="nav-item"><span class="navbar-text px-2">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span></li>
                    <li class="nav-item"><a href="#" class="nav-link" onclick="document.getElementById('logoutForm').submit(); return false;">Log Out</a></li>
                <?php else: ?>
                    <li class="nav-item"><a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#loginModal">Log In</a></li>
                    <li class="nav-item"><a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#registrationModal">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<?php if (!empty($_SESSION['auth_flash'])): ?>
    <div class="alert alert-<?php echo htmlspecialchars($_SESSION['auth_flash']['type']); ?> alert-dismissible fade show mt-2" role="alert">
        <?php echo htmlspecialchars($_SESSION['auth_flash']['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['auth_flash']); ?>
<?php endif; ?>
