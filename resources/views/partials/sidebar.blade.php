<aside class="w-64 bg-gray-800 text-white min-h-screen p-6">
    <h2 class="text-2xl font-bold mb-6">MyApp</h2>
    <nav>
        <x-nav-link href="{{ url('/') }}" :active="request()->is('/')">Dashboard</x-nav-link>
        <x-nav-link href="{{ url('/profile') }}" :active="request()->is('profile')">Profile</x-nav-link>
        <x-nav-link href="{{ url('/settings') }}" :active="request()->is('settings')">Settings</x-nav-link>
        <x-nav-link href="{{ url('/logout') }}">Logout</x-nav-link>
    </nav>
</aside>
