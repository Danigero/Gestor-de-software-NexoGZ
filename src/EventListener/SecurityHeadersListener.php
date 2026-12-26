<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class SecurityHeadersListener
{
    #[AsEventListener(event: KernelEvents::REQUEST, priority: 100)]
    public function generateCspNonce(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $event->getRequest()->attributes->set('csp_nonce', base64_encode(random_bytes(18)));
    }

    #[AsEventListener(event: KernelEvents::RESPONSE, priority: -256)]
    public function addSecurityHeaders(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $response = $event->getResponse();
        $nonce = $request->attributes->get('csp_nonce');

        if (!is_string($nonce)) {
            throw new \LogicException('The CSP nonce was not generated for the main request.');
        }

        $response->headers->set(
            'Content-Security-Policy',
            implode('; ', [
                "default-src 'self'",
                "base-uri 'self'",
                "connect-src 'self'",
                "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:",
                "form-action 'self'",
                "frame-ancestors 'none'",
                "frame-src 'none'",
                "img-src 'self' data:",
                "object-src 'none'",
                "script-src 'self' 'nonce-{$nonce}'",
                "style-src 'self' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "style-src-elem 'self' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "style-src-attr 'unsafe-inline'",
            ]),
        );
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->attributes->get('_route') === 'app_login') {
            $response->headers->set('X-Robots-Tag', 'index, follow');
        }

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }
    }
}
