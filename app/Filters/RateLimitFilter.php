<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtoupper($request->getMethod()) !== 'POST') {
            return null;
        }

        $max   = (int) ($arguments[0] ?? 8);
        $ttl   = (int) ($arguments[1] ?? 600);
        $ip    = $request->getIPAddress();
        $route = trim($request->getUri()->getPath(), '/');
        $key   = 'rl_' . md5($ip . '|' . $route);

        $cache = cache();
        $hits  = (int) $cache->get($key);

        if ($hits >= $max) {
            return redirect()->back()->withInput()->with('error', 'Too many attempts. Please wait a few minutes.');
        }

        $cache->save($key, $hits + 1, $ttl);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}
