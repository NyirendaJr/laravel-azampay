<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use TheLabDev\AzamPay\Events\AzamPayCallbackReceived;

Route::post(config('azampay.webhook.path'), function (Request $request) {
    $header = config('azampay.webhook.signature_header');
    $secret = config('azampay.webhook.secret');

    if ($header && $secret) {
        $sig = $request->header($header);
        // TODO: implement signature verification according to AzamPay docs, then:
        // if (! valid_signature($sig, $request->getContent(), $secret)) abort(401);
    }

    AzamPayCallbackReceived::dispatch($request->all());

    return response()->json(['ok' => true]);
})->name('azampay.webhook');
