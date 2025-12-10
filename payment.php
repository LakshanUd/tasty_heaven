<?php
session_start();

include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>
    alert('You have to sign in first!!!');
    window.location.href = 'signin.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>

    <title>Payment - Tasty Heaven</title>
    <link rel="stylesheet" href="styles/payment.css">
    <link rel="icon" type="image/png" href="images/head logo.png">
</head>
<body>

    <!-- Banner -->
<div id ="conDiv1">
	    <h1 id="contactH1">Payment</h1>
	    <h2 id="contactSlogan">Trusted payment gateways for all your purchases</h2>
</div>

    <!-- Payment Section -->
    <section class="payment-section">
        <h2>Payment Details</h2>
        <p>Enter your payment information to start your 7-day trial.</p>

        <form id="payment-form" action="submitPayment.php" method="POST">
            <!-- Personal Information -->
            <div class="form-group">
                <label for="full-name">Full Name<span class="required">*</span></label>
                <input type="text" id="full-name" name="full_name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address<span class="required">*</span></label>
                <input type="email" id="email" name="email" required>
            </div>

            <!-- Card Information -->
            <div class="form-group">
                <label for="card-number">Card Number<span class="required">*</span></label>
                <input type="text" id="card-number" name="card_number" maxlength="19" required>
            </div>

            <div class="form-group small-group">
                <div>
                    <label for="expiry-date">Expiry Date<span class="required">*</span></label>
                    <input type="text" id="expiry-date" name="expiry_date" placeholder="MM/YY" maxlength="5" required>
                </div>
                <div>
                    <label for="cvv">CVV<span class="required">*</span></label>
                    <input type="text" id="cvv" name="cvv" maxlength="4" required>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="submit-button">Start Subscription</button>
        </form>
    </section>

    <!-- Include JavaScript -->
    <script src="js/payment.js"></script>

    <!-- Include footer -->
    <?php include 'footer.php'; ?>
</body>
</html>
