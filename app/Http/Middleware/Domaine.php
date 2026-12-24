<?php

namespace App\Http\Middleware;

class Domaine
{
    public function handle($request, \Closure $next)
    {
        if ($request->isMethodSafe() && in_array($request->getHost(), ['olevoyages.ma','mail.olevoyages.ma','www.olevoyages.ma'])
            && (!$request->isSecure() || $request->getHost() !== 'www.olevoyages.ma')) {
            if ($request->is('tour/*')) {
                $response = $next($request);
                if ($response->isRedirect()) return $response;
            }
            return redirect(\App\Catalogue::SITE.$request->getRequestUri(),301);
        }
        return $next($request);
    }
}
