<?php
    session_start();
    require_once __DIR__ . '/php/auth.php';


?>
<!doctype html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EduSource Jamaica - Customer Service</title>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <div class="container-fluid">
            <header>
                <?php include('php/nav.php'); ?>       
                <?php include('php/loginModal.php'); ?>       
                <?php include('php/logoutModal.php'); ?>       
                <?php include('php/registrationModal.php'); ?>       
            </header>


            <footer>
                <?php include('php/footer.php'); ?>
            </footer>
        </div>
    </body>
</html>