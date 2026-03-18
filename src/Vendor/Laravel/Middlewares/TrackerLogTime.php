<?php

namespace PragmaRX\Tracker\Vendor\Laravel\Middlewares;

use Closure;
use Config;
use Illuminate\Support\Facades\DB;

class TrackerLogTime
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure                 $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $tracker_enabled = Config::get('tracker.enabled');
        $tracker_log_time_enabled = Config::get('tracker.log_time_enabled');
        if ($tracker_enabled && $tracker_log_time_enabled) {
           $start = microtime(true);
        }

        $response = $next($request);

        if ($tracker_enabled && $tracker_log_time_enabled) {
           $duration = microtime(true) - $start;
           $duration_format = round($duration * 1000, 2);
           $logId = app('tracker')->dataRepositoryManager->logRepository->getCurrentLogId();
           DB::table('tracker_log')->where('id',$logId)->update(['time' => $duration_format]);
        }

        return $response;
    }
}
