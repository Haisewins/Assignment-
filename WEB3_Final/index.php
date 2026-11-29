<?php
    session_start();
        require_once __DIR__ . '/php/auth.php';



?>
<!doctype html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EduSource Jamaica - Home</title>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.9/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="css/style.css">

        
    </head>
    <body>
        <div class="container-fluid">
            <header>
                <?php include('php/nav.php'); ?>       
                <?php include('php/loginModal.php'); ?>       
                <?php include('php/logoutModal.php'); ?>       
                <?php include('php/registrationModal.php'); ?>       
            </header>
            
            <div class="row">
                <div class="col col-md col-lg m-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-text">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestias quo distinctio labore est doloribus deleniti quisquam, ipsum quidem veritatis expedita ipsam, ex tenetur natus porro quas laudantium, vel possimus similique!
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col col-md col-lg m-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-text">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestias quo distinctio labore est doloribus deleniti quisquam, ipsum quidem veritatis expedita ipsam, ex tenetur natus porro quas laudantium, vel possimus similique!
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <footer>
                <?php include('php/footer.php'); ?>
            </footer>


        
        </div>
    </body>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.1.0/jquery.js" integrity="sha512-/e6XIPFXdoFySofhQkmU+T4VAoB2utp+qBF0TNqhnrjzy0Fqzf8bMaHUSK2HKumH0M4uUJmIoZixMQ4tzGZTkQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.9/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="js/js.js"></script>
</html>