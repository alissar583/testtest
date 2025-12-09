    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/9.23.0/firebase-app.js";
        import {
            getMessaging,
            getToken,
            onMessage
        } from "https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging.js";


        // Replace with your Firebase project configuration
        const firebaseConfig = {
            apiKey: "AIzaSyCEUm6DwYy3a5vjYFMQ6_x73SaNg-B-20c",
            authDomain: "valuetask.firebaseapp.com",
            projectId: "valuetask",
            storageBucket: "valuetask.firebasestorage.app",
            messagingSenderId: "598263489141",
            appId: "1:598263489141:web:4e03c9fbf39810f98c0e3c",
            measurementId: "G-5FW8YZWMVE"
        };

        // Initialize Firebase
        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        // Request notification permission and retrieve FCM token
        Notification.requestPermission().then(permission => {
            if (permission === 'granted') {
                getToken(messaging, {
                    vapidKey: "BLMpMQ42y0L3_bUEieQYpS6b0OMjV7GPc4qVkDc7RTU4lw-CNbOVXwVrDTTESKjbfB6BXKBw0jB-9UiWZytnwSQ"
                }).then(currentToken => {
                    if (currentToken) {
                        console.log("FCM Token:", currentToken);
                        // document.getElementById("token").innerText = currentToken;
                        // console.log("im callen");

                        storeFcmToken(currentToken);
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

        function storeFcmToken(token) {
            fetch("{{ route('fcm.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        token: token
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    console.log("Token stored successfully:", data);
                })
                .catch(error => {
                    console.error("Error storing token:", error);
                });
        }
    </script>