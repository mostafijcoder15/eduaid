<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as BaseVerifier;

class VerifyCsrfToken extends BaseVerifier
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        //
        'crm/lead_special_service_update/*',
        'crm/upload_doc/*',
        'crm/upload_docleadfile/*',
        '/api/test123/',
    ];
}
