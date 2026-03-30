<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogEchangeClientServeur
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        Log::channel('echangeClientServeur')
                ->info(
                        [
                            "Adresse IP Cliente"=>$request->getClientIp(),
                            "URL de la requête"=>$request->getRequestUri(),
                            "Method http"=>$request->getMethod(),
                            "Port"=>$request->getPort(),
                            "params"=>$request->except(['password', '_token']),
                        ]
                );
        return $next($request);
    }
}
