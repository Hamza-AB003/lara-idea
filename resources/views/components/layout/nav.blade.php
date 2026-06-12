<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/">
                <img src="/build/images/logo.png" alt="Idea logo" width="100">
            </a>
        </div>
        <div class="flex gap-5 items-center">
            @guest
                <a href="/login">Sing in</a>
                <a href="/register" class="btn">Register</a>
            @endguest
            @auth
                <a href="{{ route('profile.edit') }} ">Edit profile</a>
             <form method="POST" action="/logout">
                @csrf
                <button data-test="logout-button">Log out</button>

             </form>
            @endauth

        </div>
    </div>
</nav>
