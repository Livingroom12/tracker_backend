<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Screenshorts;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
use App\Models\User;

class ScreenshortsController extends Controller
{
    public function allScreenshorts()
    {
        $baseUrl = URL::to('/'); // Gets the base URL like http://yourdomain.com
    
        $allScreenshots = Screenshorts::all()->map(function ($screenshot) use ($baseUrl) {
            return [
                'id' => $screenshot->id,
                'user_id' => $screenshot->user_id,
                'image_url' => $baseUrl . '/uploads/screenshots/' . $screenshot->image, // Full image URL with base
                'created_at' => $screenshot->created_at,
            ];
        });
    
        return response()->json([
            'message' => 'All screenshots fetched successfully',
            'result' => $allScreenshots
        ]);
    }
  
    
    
     public function storeScreenshot(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::findOrFail($request->user_id);
        $username = $user->name ?? 'default';
        $date = Carbon::now()->format('d-m-Y');

        $image = $request->file('image');
        $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();

        // Store image in: public/uploads/screenshots/username/date
        $relativePath = "uploads/screenshots/{$username}/{$date}";
        $destinationPath = ($relativePath);

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $image->move($destinationPath, $filename);

        // Store only path relative to /uploads/screenshots
        $screenshot = Screenshorts::create([
            'user_id' => $request->user_id,
            'image' => "{$username}/{$date}/{$filename}", // FIXED: removed extra "screenshots/" prefix
        ]);

        $imageUrl = url("uploads/screenshots/{$screenshot->image}");

        return response()->json([
            'message' => 'Screenshot uploaded successfully!',
            'data' => [
                'id' => $screenshot->id,
                'user_id' => $screenshot->user_id,
                'image' => $imageUrl,
                'created_at' => $screenshot->created_at,
                'updated_at' => $screenshot->updated_at,
            ]
        ], 201);
    }
}
