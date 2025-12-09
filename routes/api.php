<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Models\Post;
use App\Models\User;
use App\Notifications\PostApproved;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Laravel\Firebase\Facades\Firebase;

Route::get("/posts", [PostController::class, "index"]);
Route::post("/posts", [PostController::class, "store"]);
Route::put("/posts/{id}", [PostController::class, "update"]);

Route::group(["prefix" => "/users"], function () {
    Route::get("/", [UserController::class, "index"]);
    Route::post("/", [UserController::class, "create"]);
    Route::put("/{id}", [UserController::class, "update"]);
    Route::delete("/{id}", [UserController::class, "delete"]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('test', function (Request $request) {

    $user = User::find(1);
    $post = Post::find(1);
    $user->notify(new PostApproved($post));

    return $user->notifications;
});


Route::post('register', function (Request $request) {
    User::create([
        'name' => "adfa",
        'email' => "test1@test.com",
        'password' => 123456,
        'fcm_token' => $request->fcm_token
    ]);
});

Route::post('login', function (Request $request) {
    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['error' => 'Invalid credentials'], 401);
    }

    $token = $user->createToken('mobile')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token,
    ]);

    // return compact('user', 'token');
});

Route::get('send-notification', function (Request $request) {
    $messaging = Firebase::messaging();


    $notification = Notification::create("5555555555555555", "body");

    $message = CloudMessage::fromArray([
        'token' => $request->fcm_token,
        'notification' => $notification,
        'data' => []
    ]);
    $messaging->send($message);

    // $messaging->send($message);
    return response()->json([
        'message' => true
    ]);
});


// Route::post('upload', function (Request $request) {
//     // dd($request->all());
//     if ($request->hasFile('file')) {
//         $file = $request->file('file');
//         $filename = time() . $file->getClientOriginalName();

//         $path = Storage::disk('local')->put('uploads', $file);

//         // return Storage::disk('local')->delete('uploads/YexNMInyOftnWFUdfy5CpqIcMTRdht4K61iC9VB5.png');
//        return $url = Storage::disk('local')->get($path);

//         return response()->json(['url' => asset($url)], 200);
//     }

//     // return back(200);
// });
Route::post('upload', function (Request $request) {
   if ($request->hasFile('file')) {
        $file = $request->file('file');
        $path = Storage::disk('public')->put('uploads', $file);
        $file = Storage::disk('public')->get($path);
        $url = Storage::url($path);
        return response()->json([
            'path' => $path,
            // 'file' => $file,
            'url' => asset($url)
    
    ], 200);
    }
    // return back(200);
});
