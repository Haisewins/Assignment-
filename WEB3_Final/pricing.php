<?php
    session_start();
    require_once __DIR__ . '/php/auth.php';

?>
<!doctype html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EduSource Jamaica - Pricing</title>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">        
    </head>
    <body>
        <div class="container-fluid">
            <header>
                <?php include('php/nav.php'); ?>       
                <?php include('php/loginModal.php'); ?>       
                <?php include('php/logoutModal.php'); ?>       
                <?php include('php/registrationModal.php'); ?>       
                       
            </header>
            <div>
                <center>
                    <h1>Choose Your Plan</h1> <br>
                    <h4>Cancel your plan at any time.</h4>
                </center>
            </div>
            <div class="row align-items-start">
                <div class="col-lg col-sm">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title"><h2>Basic</h2><br><h2>$7,500.00</h2></div>
                            <br>
                            <div>
                                Basic gives you access to EduSource Jamaica's core library of notes and tutorials. 
                                It suits individual students, parents and teachers who need quality resources without a big commitment. 
                                Browse all six categories, search for exactly what you need, and download your resources to use anytime.
                            </div>
                            <br><br>
                            <div>
                                Includes:
                                <ul>
                                    <li>Access to notes across 3 categories.</li>
                                    <li>Up to <b>10</b> downloads per month.</li>
                                    <li>Search and category filters.</li>
                                    <li>A personal account to manage your details.</li>
                                </ul>
                            </div>
                            <br><br>
                            <div>
                                <b>Best for:</b> Students and parents who want reliable study material.
                            </div>
                        </div>
                        <div class="card-footer">
                            <form action="" method="post">
                                <center><button type="submit" name="basicTier" id="basicTier" class="btn btn-primary">Subscribe</button></center>
                                <?php
                                    
                                    if(isset($_POST['basicTier']))
                                    {
                                        
                                        unset($_SESSION['Tier']);
                                        unset($_SESSION['value']);
                                        unset($_SESSION['description']);                                        

                                        $value = "7,500";
                                        $_SESSION['Tier'] = "Basic";
                                        $_SESSION['value'] = $value;
                                        $_SESSION['description'] = "<div>
                                Basic gives you access to EduSource Jamaica's core library of notes and tutorials. 
                                It suits individual students, parents and teachers who need quality resources without a big commitment. 
                                Browse all six categories, search for exactly what you need, and download your resources to use anytime.
                            </div>
                            <br><br>
                            <div>
                                Includes:
                                <ul>
                                    <li>Access to notes across 3 categories.</li>
                                    <li>Up to <b>10</b> downloads per month.</li>
                                    <li>Search and category filters.</li>
                                    <li>A personal account to manage your details.</li>
                                </ul>
                            </div>
                            <br><br>
                            <div>
                                <b>Best for:</b> Students and parents who want reliable study material.
                            </div><br>";

                                        ?>
                                            <script>
                                                document.addEventListener("DOMContentLoaded", function() 
                                                {
                                                    var myModal = new bootstrap.Modal(document.getElementById('purchaseModal'));
                                                    myModal.show();
                                                });
                                            </script>
                                        <?php
                                    }
                                ?>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg col-sm">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title fw-bolder"><h2>Pro</h2><br><h2>$12,000.00</h2></div>
                            <br>
                            <div>
                                Pro unlocks the complete EduSource Jamaica library, including premium tutorials and worksheets that Basic doesn't cover. 
                                It's built for teachers, tutors and dedicated students who use resources every week. 
                                Download as much as you need and get new materials as soon as they're published.
                            </div>
                            <br><br>
                            <div>
                                Includes:
                                <ul>
                                    <li>Everything in Basic.</li>
                                    <li>Full access to every resource in all 6 categories.</li>
                                    <li>Up to <b>25</b> downloads per month.</li>
                                    <li>Early access to newly added resources.</li>
                                    <li>Priority response from customer service.</li>
                                </ul>
                            </div>
                            <br><br>
                            <div>
                                <b>Best for:</b> Teachers, tutors and students preparing for exams.
                            </div>
                        </div>
                        <div class="card-footer">
                            <form action="" method="post">
                                <center><button type="submit" name="proTier" id="proTier" class="btn btn-primary">Subscribe</button></center>
                                <?php
                                    
                                    if(isset($_POST['proTier']))
                                    {
                                        unset($_SESSION['Tier']);
                                        unset($_SESSION['value']);
                                        unset($_SESSION['description']);

                                        $value = "12,000";
                                        $_SESSION['Tier'] = "Pro";
                                        $_SESSION['value'] = $value;
                                        $_SESSION['description'] = "<div>
                                Pro unlocks the complete EduSource Jamaica library, including premium tutorials and worksheets that Basic doesn't cover. 
                                It's built for teachers, tutors and dedicated students who use resources every week. 
                                Download as much as you need and get new materials as soon as they're published.
                            </div>
                            <br><br>
                            <div>
                                Includes:
                                <ul>
                                    <li>Everything in Basic.</li>
                                    <li>Full access to every resource in all 6 categories.</li>
                                    <li>Up to <b>25</b> downloads per month.</li>
                                    <li>Early access to newly added resources.</li>
                                    <li>Priority response from customer service.</li>
                                </ul>
                            </div>
                            <br><br>
                            <div>
                                <b>Best for:</b> Teachers, tutors and students preparing for exams.
                            </div><br>";

                                        ?>
                                            <script>
                                                document.addEventListener("DOMContentLoaded", function() 
                                                {
                                                    var myModal = new bootstrap.Modal(document.getElementById('purchaseModal'));
                                                    myModal.show();
                                                });
                                            </script>
                                        <?php
                                    }
                                ?>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg col-sm">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title fw-bolder"><h2>School License</h2><br><h2>$25,000.00</h2></div>
                            <br>
                            <div>
                                The School License gives an entire school access to EduSource Jamaica under a single subscription. 
                                Principals and department heads can bring their teaching staff on board together, 
                                with one payment and one point of contact. It's an affordable way to give every classroom the same quality materials.
                            </div>
                            <br><br>
                            <div>
                                Includes:
                                <ul>
                                    <li>Everything in Pro.</li>
                                    <li>Accounts for up to <b>100</b> teachers/students.</li>
                                    <li>Unlimited downloads per month.</li>
                                    <li>One invoice and payment for the whole school.</li>
                                    <li>Dedicated support for your school administrator.</li>
                                </ul>
                            </div>
                            <br><br>
                            <div>
                                <b>Best for:</b> Primary and secondary schools, and training institutions.
                            </div>
                        </div>
                        <div class="card-footer">
                            <form action="" method="post">
                                <center><button type="submit" name="schLicenseTier" id="schLicenseTier" class="btn btn-primary">Subscribe</button></center>
                                <?php
                                    
                                    if(isset($_POST['schLicenseTier']))
                                    {
                                        
                                            unset($_SESSION['Tier']);
                                            unset($_SESSION['value']);
                                            unset($_SESSION['description']);

                                            $value = "25,000";
                                            $_SESSION['Tier'] = "School License";
                                            $_SESSION['value'] = $value;
                                            $_SESSION['description'] = "<div>
                                The School License gives an entire school access to EduSource Jamaica under a single subscription. 
                                Principals and department heads can bring their teaching staff on board together, 
                                with one payment and one point of contact. It's an affordable way to give every classroom the same quality materials.
                            </div>
                            <br><br>
                            <div>
                                Includes:
                                <ul>
                                    <li>Everything in Pro.</li>
                                    <li>Accounts for up to <b>100</b> teachers/students.</li>
                                    <li>Unlimited downloads per month.</li>
                                    <li>One invoice and payment for the whole school.</li>
                                    <li>Dedicated support for your school administrator.</li>
                                </ul>
                            </div>
                            <br><br>
                            <div>
                                <b>Best for:</b> Primary and secondary schools, and training institutions.
                            </div><br>";

                                            ?>
                                            <script>
                                                document.addEventListener("DOMContentLoaded", function() 
                                                {
                                                    var myModal = new bootstrap.Modal(document.getElementById('purchaseModal'));
                                                    myModal.show();
                                                });
                                            </script>
                                        <?php
                                        
                                    }
                                ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <footer>
                <?php include('php/footer.php'); ?>
                <?php include('php/purchaseModal.php'); ?>
                <?php include('php/checkoutModal.php'); ?>
            </footer>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>
</html>