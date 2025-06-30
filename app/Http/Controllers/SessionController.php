<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserSession;
use Illuminate\Support\Facades\Auth;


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


                $log->end_time = now('Asia/Kolkata');
                $log->total_time = $request->total_time;
                $log->save();

                return response()->json(['message' => 'Tracking stopped', 'data' => $log]);
            }

            return response()->json(['message' => 'No active session found'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to stop session',
                'details' => $e->getMessage()
            ], 500);
        }
    }


}
