<?php

/*
|--------------------------------------------------------------------------
| Trusted Proxies
|--------------------------------------------------------------------------
|
| Which reverse proxies may tell the app the visitor's real IP and scheme via
| X-Forwarded-* headers. Laravel's TrustProxies middleware reads
| config('trustedproxy.proxies') on every request, so this must be set here
| (and not with env() elsewhere) to keep working under `config:cache`.
|
|   - unset / empty : trust no proxy; ip() is the TCP peer (safe default).
|   - "*"           : trust the directly connected proxy only (REMOTE_ADDR).
|                     Needed on Railway, whose edge IPs are not published.
|                     Must stay the bare STRING "*": ["*"] trusts nothing.
|   - "a,b/24,..."  : trust exactly these IPs / CIDR ranges.
|
| Do not use "**": it trusts every hop, so a forged leftmost
| X-Forwarded-For entry would win. See DEPLOYMENT.md.
|
*/

$raw = trim((string) env('TRUSTED_PROXIES', ''));

return [
    'proxies' => in_array($raw, ['*', '**'], true)
        ? $raw
        : array_values(array_filter(array_map('trim', explode(',', $raw)))),
];
