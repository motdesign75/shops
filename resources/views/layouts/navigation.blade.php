<nav class="bg-white shadow mb-6">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <div>
            <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-600">
                {{ config('app.name', 'GHG Gutscheine') }}
            </a>
        </div>
        <div>
            @auth
                <span class="mr-4">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
