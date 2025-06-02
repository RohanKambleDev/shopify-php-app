<?php

use App\Lib\EnsureBilling;

return [

    /*
    |--------------------------------------------------------------------------
    | Shopify billing
    |--------------------------------------------------------------------------
    |
    | You may want to charge merchants for using your app. Setting required to true will cause the EnsureShopifySession
    | middleware to also ensure that the session is for a merchant that has an active one-time payment or subscription.
    | If no payment is found, it starts off the process and sends the merchant to a confirmation URL so that they can
    | approve the purchase.
    |
    | Learn more about billing in our documentation: https://shopify.dev/docs/apps/billing
    |
    */
    "billing" => [
        "required" => false,

        // Example set of values to create a charge for $5 one time
        "chargeName" => "My Shopify App One-Time Billing",
        "amount" => 5.0,
        "currencyCode" => "USD", // Currently only supports USD
        "interval" => EnsureBilling::INTERVAL_ONE_TIME,
    ],

    /*
    |--------------------------------------------------------------------------
    | Shopify App Client credentials - https://partners.shopify.com
    |--------------------------------------------------------------------------
    | Use these client credentials to access the Shopify API from your app.
    | They're also available on the API access page.
    */

    'shopify_api_key' => env('SHOPIFY_API_KEY', ''), // Shopify API Key
    'shopify_api_secret' => env('SHOPIFY_API_SECRET', ''), // Shopify API secret

    /*
    |--------------------------------------------------------------------------
    | Shopify Scopes - https://shopify.dev/docs/api/usage/access-scopes
    |--------------------------------------------------------------------------
    | All apps need to request access to specific store data during the app authorization process
    | Authorization is the process of giving permissions to apps. Users can authorize Shopify apps to access data in a store.
    | For example, an app might be authorized to access orders and product data in a store.
    */

    'scopes' => env('SCOPES', ''),

];