Route::get('send-notification', function (Request $request) {

$messaging = Firebase::messaging();


$notification = Notification::create("title", "body");

$message = CloudMessage::fromArray([
'token' => $request->fcm_token,
'notification' => $notification,
'data' =>[]
]);
$messaging->send($message);

return responce()->json([
'message' => true]);
});