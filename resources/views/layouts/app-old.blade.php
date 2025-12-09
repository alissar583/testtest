<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'My Laravel App')</title>

</head>


<body class="flex min-h-screen">

    <!-- Sidebar -->

    <!-- Main content -->
    <div class="flex-1 flex flex-col">
        <!-- Header -->

        <!-- Page Content -->
        <main class="p-6 flex-1 bg-gray-100">
            @yield('content')
        </main>

        <!-- Footer -->
    </div>



    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.0.0/firebase-app.js";
        import {
            getMessaging,
            getToken,
            onMessage
        } from "https://www.gstatic.com/firebasejs/10.0.0/firebase-messaging.js";


        // Replace with your Firebase project configuration
        const firebaseConfig = {
            apiKey: "AIzaSyAFABzmvpwHZT02Ny7VfyL7jbGDDX5i_q8",
            authDomain: "test2-40d32.firebaseapp.com",
            projectId: "test2-40d32",
            storageBucket: "test2-40d32.firebasestorage.app",
            messagingSenderId: "253924187867",
            appId: "1:253924187867:web:09d43f32b1ef3de19df6fe"
        };

        // Initialize Firebase
        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        // Request notification permission and retrieve FCM token
        Notification.requestPermission().then(permission => {
            if (permission === 'granted') {
                getToken(messaging, {
                    vapidKey: "BKIPJgkuN4g2_fevvKM9CzLF0Mz64pDaaKVVOuOEuerKXHXF69eCQ-XOXmIOnYyc8bqAoXZbHvLcX1gc6RzVDpk"
                }).then(currentToken => {
                    if (currentToken) {
                        console.log("FCM Token:", currentToken);
                        // document.getElementById("token").innerText = currentToken;
                        // console.log("im callen");

                    } else {
                        console.log("No registration token available.");
                        // document.getElementById("token").innerText = "No registration token available.";
                    }
                }).catch(err => {
                    console.error("Error retrieving FCM token:", err);
                    // document.getElementById("token").innerText = "Error retrieving FCM token.";
                });
            } else {
                console.log("Notification permission denied.");
                // document.getElementById("token").innerText = "Notification permission denied.";
            }
        });
        // Handle incoming messages when the app is in the foreground
        onMessage(messaging, (payload) => {
            console.log("Foreground message received:", payload);

            const title = payload.data?.title || payload.notification?.title;
            const options = {
                body: payload.data?.body || payload.notification?.body,
                icon: "/firebase-logo.png",
                data: payload.data
            };

            // Show notification in foreground
            if (Notification.permission === "granted") {
                new Notification(title, options);
            }
        });

        navigator.serviceWorker.register('/firebase-messaging-sw.js')
    </script>
</body>

</html>