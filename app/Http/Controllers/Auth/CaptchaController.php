<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\LoginCaptchaService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CaptchaController extends Controller
{
    public function __construct(
        protected LoginCaptchaService $captchaService
    ) {}

    /**
     * Generate and return a fresh SVG CAPTCHA image with strict no-cache headers.
     */
    public function image(Request $request): Response
    {
        $svg = $this->captchaService->generateSvg($request);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
