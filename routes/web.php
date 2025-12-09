<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\StripeWebhookController;
use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Laravel\Firebase\Facades\Firebase;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


Route::post('upload', function (Request $request) {
    $path = $request->file('document')->store('private/documents', 'local');

    auth()->user()->update([
        'document_path' => $path,
    ]);

    return back()->with('success', 'Document uploaded securely!');
});

Route::get('/user/document', function () {
    $user = User::where("name", 'eee')->first();

    if (!$user->document_path || !Storage::disk('local')->exists($user->document_path)) {
        abort(404, 'Document not found');
    }

    $file = Storage::disk('public')->get($user->document_path);
    $mime = Storage::disk('local')->mimeType($user->document_path);

    return response($file, 200);
})
    ->name('user.document');

Route::get("base", function () {
    $user = User::firstOrCreate([
        'name' => 'eee'
    ], [
        'email' => 'e@dw',
        'password' => '123',
        'document_path' => 'uploads/vLH3TIwDdTUYyhZMHM78rZ4iTlUnXYKebV6TG8B2.png'
    ]);
    // $url = Storage::url('uploads/vLH3TIwDdTUYyhZMHM78rZ4iTlUnXYKebV6TG8B2.png'); // Adjust the path as needed
    return view('files', ['user' => $user]);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/fcm-token', function (Request $request) {
    $request->validate(['token' => 'required|string']);

    // dd($request->all());

    $user = Auth::user();
    // Log::info($user);
    $user->fcm_token = $request->token;
    $user->save();

    // return redirect()->route('dashboard');
})->name('fcm.store');

// require __DIR__.'/auth.php';

// Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::post('register', function (Request $request) {
    // dd($request->All());
    $user = User::create([
        'name' => "adfa",
        'email' => $request->email,
        'password' => $request->password,
        'fcm_token' => $request->token
    ]);
    Auth::login($user);

    return redirect()->route("dashboard");
})->name('register');

Route::post('login', function (Request $request) {
    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['error' => 'Invalid credentials'], 401);
    }

    Auth::login($user);

    // $token = $user->createToken('mobile')->plainTextToken;

    return redirect()->route("dashboard");


    // return compact('user', 'token');
})->name("login");


Route::get('send-notification', function () {

    // auth()->user()->notify(new WelcomeNotification(auth()->user()));


    $messaging = Firebase::messaging();


    $notification = Notification::create("title", "body");

    $message = CloudMessage::fromArray([
        'token' => auth()->user()->fcm_token,
        'notification' => $notification,
        'data' => []
    ]);
    $messaging->send($message);


    return view('dashboard');
})->middleware('auth')->name('send.notificaiton');


Route::get('/stripe/checkout', [StripeController::class, 'checkout'])->name('stripe.checkout');
Route::get('/stripe/success', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/stripe/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->withoutMiddleware(VerifyCsrfToken::class);


Route::get('test', function () {
    return view('test');
});
