Route::post('/fcm-token', function (Request $request) {
    $request->validate(['token' => 'required|string']);

    // dd($request->all());

    $user = Auth::user();
    Log::info($user);
    $user->fcm_token = $request->token;
    $user->save();

    // return redirect()->route('dashboard');
})->name('fcm.store');