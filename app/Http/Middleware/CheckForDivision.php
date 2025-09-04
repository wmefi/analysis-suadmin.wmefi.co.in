<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Storage;

class CheckForDivision
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host =  $request->getHost();
        $division = explode(".", $host);

        if(count($division) != 4)
            return redirect()->route('greetings');
        else
        {
            $division = $division[0];

            $dynamicConfig = array_merge(config('database.connections.dynamic_mysql'), [
                'database' => "wmefico_".$division,
                'prefix' => $division."_",
            ]);


            $storageConfig = array_merge(config('filesystems.disks.division'), [
                'root' => Storage::path("public/")
            ]);

            config([
                'app.division' => $division,
                'database.connections.dynamic_mysql' => $dynamicConfig,
                'database.default' => 'dynamic_mysql',

                'filesystems.disks.division' => $storageConfig,
                'filesystems.default' => 'division'
            ]);
        }

        return $next($request);
    }
}
