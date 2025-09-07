<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
        'leads/insert',
        'leads/insert-custom',
        'leads/insert-custom-offers',
        'leads/insert-ajax-offers',
        'leads/customers-create-offers',
        'leads/insert-quote',
        'delete-variants',
        'leads/insert-ajax',
        'create-variant',
        'signrack-create-variant',
        'api/create-variant',
        'create-variant-improved',
        'create-variant-dealer',
        'save-quote',
        'save-quote-v2', 
        'save-quote-v3',
        'save-quote-offers',
        'submit-zoho-form',
        'submit-zoho-form-v2',
        'submit-zoho-form-v3',
        'submit-custom-crm-leads',
        'submit-zoho-form-leads',
        'submit-zoho-form-dealer',
        'submit-webforms',
        'submit-zoho-form-captcha',
        'submit-zoho-form-captcha-password',
        'zoho-submit',
        'zoho-entries',
        'capture-customer',
        'leads/insert-custom-leads',
        'api/save-quote',
        'leads/customers-create',
        'leads/dealer-create',
        'leads/customers-login'
    ];
}
 