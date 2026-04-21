<?php
namespace App\Services;

use Stripe\Stripe;
use Stripe\PaymentIntent;

class StripeService {
public function createIntent($amount){
Stripe::setApiKey(config('services.stripe.secret'));
return PaymentIntent::create([
'amount'=>$amount*100,
'currency'=>'eur'
]);
}
}
