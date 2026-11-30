<?php

namespace App\Services;

use Illuminate\Http\Request;

class LoginCaptchaService
{
    private const SESSION_HASH_KEY = 'login_captcha_hash';

    private const SESSION_EXPIRES_KEY = 'login_captcha_expires_at';

    /**
     * Unambiguous uppercase alphanumeric alphabet (excludes 0/O, 1/I/L).
     */
    private const ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    private const CODE_LENGTH = 5;

    private const TTL_SECONDS = 600; // 10 minutes

    /**
     * Generate a fresh CAPTCHA code, persist its HMAC in session, and return its SVG image markup.
     */
    public function generateSvg(Request $request): string
    {
        $code = $this->generateCode();

        $request->session()->put([
            self::SESSION_HASH_KEY => $this->sign($code),
            self::SESSION_EXPIRES_KEY => now()->timestamp + self::TTL_SECONDS,
        ]);

        return $this->renderSvg($code);
    }

    /**
     * Verify user CAPTCHA input (case-insensitive) and immediately invalidate the stored challenge (single-use).
     */
    public function verifyAndConsume(Request $request, ?string $input): bool
    {
        $expectedHash = $request->session()->pull(self::SESSION_HASH_KEY);
        $expiresAt = (int) $request->session()->pull(self::SESSION_EXPIRES_KEY, 0);

        if (! is_string($expectedHash) || $expectedHash === '' || $expiresAt < now()->timestamp) {
            return false;
        }

        $normalized = strtoupper(preg_replace('/\s+/', '', (string) $input));
        if ($normalized === '' || strlen($normalized) !== self::CODE_LENGTH) {
            return false;
        }

        return hash_equals($expectedHash, $this->sign($normalized));
    }

    /**
     * Generate a cryptographically random CAPTCHA code.
     */
    protected function generateCode(): string
    {
        $alphabet = self::ALPHABET;
        $maxIndex = strlen($alphabet) - 1;
        $code = '';

        for ($i = 0; $i < self::CODE_LENGTH; $i++) {
            $code .= $alphabet[random_int(0, $maxIndex)];
        }

        return $code;
    }

    /**
     * Compute application-keyed HMAC for timing-safe verification without storing plaintext in session.
     */
    protected function sign(string $normalizedCode): string
    {
        return hash_hmac('sha256', $normalizedCode, (string) config('app.key'));
    }

    /**
     * Render a crisp, UINSSC-themed SVG challenge image with mild anti-OCR distortion.
     */
    protected function renderSvg(string $code): string
    {
        $width = 180;
        $height = 52;

        $palette = ['#03261A', '#065A3C', '#1C1917', '#78350F', '#115E59'];
        $lineColors = ['#065A3C', '#BA8A30', '#78716C'];

        $elements = [];

        // Subtle curved noise strokes
        for ($i = 0; $i < 4; $i++) {
            $x1 = random_int(4, 30);
            $y1 = random_int(8, $height - 8);
            $cx = random_int(55, 125);
            $cy = random_int(4, $height - 4);
            $x2 = random_int($width - 30, $width - 4);
            $y2 = random_int(8, $height - 8);
            $color = $lineColors[$i % count($lineColors)];
            $elements[] = sprintf(
                '<path d="M %d %d Q %d %d %d %d" fill="none" stroke="%s" stroke-width="1.25" stroke-opacity="0.22" stroke-linecap="round"/>',
                $x1,
                $y1,
                $cx,
                $cy,
                $x2,
                $y2,
                $color
            );
        }

        // Subtle background dots
        for ($i = 0; $i < 16; $i++) {
            $cx = random_int(6, $width - 6);
            $cy = random_int(6, $height - 6);
            $r = random_int(10, 16) / 10;
            $color = $lineColors[$i % count($lineColors)];
            $elements[] = sprintf(
                '<circle cx="%d" cy="%d" r="%.1f" fill="%s" fill-opacity="0.26"/>',
                $cx,
                $cy,
                $r,
                $color
            );
        }

        // Individual rotated characters with high contrast readability
        $startX = 24;
        $stepX = 32;
        $chars = str_split($code);

        foreach ($chars as $index => $char) {
            $x = $startX + ($index * $stepX) + random_int(-3, 3);
            $y = 35 + random_int(-4, 4);
            $angle = random_int(-13, 13);
            $fontSize = random_int(25, 28);
            $color = $palette[random_int(0, count($palette) - 1)];

            $elements[] = sprintf(
                '<text x="%d" y="%d" fill="%s" font-family="Consolas, \'Courier New\', ui-monospace, monospace" font-size="%d" font-weight="800" text-anchor="middle" transform="rotate(%d %d %d)">%s</text>',
                $x,
                $y,
                $color,
                $fontSize,
                $angle,
                $x,
                $y,
                htmlspecialchars($char, ENT_XML1, 'UTF-8')
            );
        }

        $body = implode("\n    ", $elements);

        return <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 {$width} {$height}" role="img" aria-label="Kode keamanan CAPTCHA">
    <rect width="{$width}" height="{$height}" rx="10" fill="#F4F1EA"/>
    {$body}
</svg>
SVG;
    }
}
