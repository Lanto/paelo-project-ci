<?php

namespace App\Http\Controllers;

use App\Models\TrainingCreditPurchase;
use Illuminate\Http\Request;
use Stripe\Webhook;

class APIController
{
    /**
     * stripe_webhook
     */
    public function stripe_webhook(Request $request)
    {
        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');

        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $event = null;

        try 
        {
            $event = Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } 
        catch(\UnexpectedValueException $e) 
        {
            return response()->json(['error' => 'Invalid payload'], 400);
        } 
        catch(\Stripe\Exception\SignatureVerificationException $e) 
        {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        switch ($event->type) 
        {
            case 'invoice.payment_succeeded':
                $invoice = $event->data->object;
                $training_credit_purchase = TrainingCreditPurchase::where('invoice_id', $invoice->id)->first();
                $training_credit_purchase->paid = 1;
                $training_credit_purchase->save();
                break;
            case 'invoice.payment_failed':
                $invoice = $event->data->object;
                $training_credit_purchase = TrainingCreditPurchase::where('invoice_id', $invoice->id)->first();
                $training_credit_purchase->paid = 0;
                $training_credit_purchase->save();
                break;
            default:
                break;
        }

        return response()->json(['status' => 'success']);
    }
}
