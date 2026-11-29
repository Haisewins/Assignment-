<div class="modal fade" id="checkoutModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Check Out - <?php echo $_SESSION['Tier']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">                    
                    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
                        <div class="card-body p-4">
                            <h4 class="mb-2">Card Payment</h4>
                            <p class="text-muted mb-4">
                                Enter your debit or credit card details.
                            </p>                         
                            <div class="mb-3">
                                <label class="form-label">Cardholder Name</label>
                                <input type="text" class="form-control" placeholder="Name on Card" name="nameOnCard" id="nameOnCard">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Card Number</label>
                                <input type="text" class="form-control" name="cardNumber" id="cardNumber" placeholder="1234 5678 9012 3456">
                                <small class="text-muted" id="cardType"> Visa / Mastercard / American Express </small>
                            </div>

                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="text" class="form-control" name="expiry" id="expiry" placeholder="MM/YY" >
                                </div>

                                <div class="col-6 mb-3">
                                    <label class="form-label">CVV</label>
                                    <input type="password" class="form-control" name="cvv" id="cvv" placeholder="CVV">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" name="checkout" id="checkout"><i class="fa-solid fa-cart-shopping"></i> - $<?php echo $_SESSION['value']; ?></button>
                        </div>
                    </div>
                    <?php 
                        if(isset($_POST['checkout']))
                        {
                            $NameOnCard = $_POST['nameOnCard'];
                            $CardNumber = $_POST['cardNumber'];
                            $Expiry = $_POST['expiry'];
                            $CVV = $_POST['cvv'];

                            if($NameOnCard == "")
                            {
                                
                            }
                            elseif($CardNumber == "" || strlen($CardNumber) != 16 && !is_numeric($CardNumber))
                            {

                            }
                            elseif(strlen($Expiry) != 5 && !is_numeric($Expiry))
                            {

                            }
                            elseif(!is_numeric($CVV) && !is_numeric($CVV))
                            {

                            }
                            else
                            {
                                
                            }
                            
                        }
                    ?>                    
                </form>
            </div>
            
        </div>
    </div>
</div>