<?php
namespace App\Services;

class PayPalService {
public function createOrder($amount){
return ['status'=>'created','amount'=>$amount];
}
}
