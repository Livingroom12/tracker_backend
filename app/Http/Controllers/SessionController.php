<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserSession;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class SessionController extends Controller
{
   public function start(Request $request)
    {
        try {

            $log = UserSession::create([
                'user_id' => $request->user_id,
                'start_time' => now('Asia/Kolkata'), // Stores current timestamp
            ]);

            return response()->json([
                'message' => 'Tracking started',
                'data' => $log
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to start session',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    
    public function pause(Request $request)
    {
        try {
            $log = UserSession::where('user_id', $request->user_id)
                ->whereNull('end_time')
                ->latest()
                ->first();

            if ($log){
                $log->pause_time = now('Asia/Kolkata');
                $log->save();

                return response()->json(['message' => 'Paused', 'data' => $log]);
            }

            return response()->json(['message' => 'No active session found'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to pause session',
                'details' => $e->getMessage()
            ], 500);
        }
    }

   public function stop(Request $request)
    {
        try {
            $log = UserSession::where('user_id', $request->user_id)
                ->whereNull('end_time')
                ->latest()
                ->first();
    
            if ($log) {
                $endTime = now('Asia/Kolkata');
                $startTime = $log->start_time;
                $durationSeconds = $request->total_time ?? $endTime->diffInSeconds($startTime);
    
                // Format total_hour string
                $totalHourFormatted = $this->formatDuration($durationSeconds);
    
                // Save to DB
                $log->end_time = $endTime;
                $log->total_time = $durationSeconds;
                $log->total_hour = $totalHourFormatted;
                $log->save();
    
                return response()->json([
                    'message' => 'Tracking stopped',
                    'data' => $log
                ]);
            }
    
            return response()->json(['message' => 'No active session found'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to stop session',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    
    
    private function formatDuration($seconds)
{
    if ($seconds < 60) {
        return "{$seconds} seconds";
    }

    $minutes = floor($seconds / 60);
    $hours = floor($minutes / 60);
    $remainingMinutes = $minutes % 60;

    if ($hours > 0 && $remainingMinutes > 0) {
        return "{$hours}h {$remainingMinutes}m";
    } elseif ($hours > 0) {
        return "{$hours}h";
    } else {
        return "{$remainingMinutes} minutes";
    }
}

    
    
    public function getAllUserSessions(Request $request)
    {
       try {
            // Grab all sessions, ordered by start_time descending
            $sessions = UserSession::orderBy('start_time', 'desc')->get();

            return response()->json([
                'message' => 'All user sessions retrieved successfully',
                'data'    => $sessions,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to retrieve sessions',
                'details' => $e->getMessage(),
            ], 500);
        }
    
    }


}
