<?php

use App\Http\Controllers\PaymentRequests\GeneratePaymentRequestXmlController;
use Illuminate\Support\Facades\Route;

Route::post('/payment-requests/xml', GeneratePaymentRequestXmlController::class);
