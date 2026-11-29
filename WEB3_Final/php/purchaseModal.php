<div class="modal fade" id="purchaseModal" tabindex="-1" role="dialog" aria-labelledby="purchaseModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><?php echo $_SESSION['Tier']; ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <?php echo $_SESSION['description']; ?>
                <form method="POST" action="">                    
                    <button type="submit" class="btn btn-primary w-100" name="totalPayment" id="totalPayment"><i class="fa-regular fa-credit-card"></i> $<?php echo $_SESSION['value']; ?></button>
                </form>
                <?php
                    if(isset($_POST['totalPayment']))
                        {
                            ?>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() 
                                    {
                                        var myModal = new bootstrap.Modal(document.getElementById('checkoutModal'));
                                        myModal.show();
                                    });
                                </script>
                            <?php
                        }
                ?>
            </div>
            
        </div>
    </div>
</div>