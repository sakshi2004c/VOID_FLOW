<?php
require('stripe-php-master/init.php');

$pk = "YOUR_STRIPE_PUBLISHABLE_KEY";
$sk = "YOUR_STRIPE_SECRET_KEY";

\Stripe\Stripe::setApiKey($sk);
?>
