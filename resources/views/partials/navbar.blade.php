<nav class="site-nav">
    <ul>
        <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a></li>
        <li><a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>About</a></li>
        <li><a href="{{ route('education') }}" @class(['active' => request()->routeIs('education')])>Education</a></li>
        <li><a href="{{ route('portfolio.projects') }}" @class(['active' => request()->routeIs('portfolio.*')])>Projects</a></li>
        <li><a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>Contact</a></li>

        @auth
            @if (Auth::user()->role === 'admin')
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
            @endif
            <li><a href="{{ route('profile.saya') }}" @class(['active' => request()->routeIs('profile.saya')])>Profil Saya</a></li>
        @endauth

        <li class="nav-auth">
            @auth
                <span>Halo, {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </li>
    </ul>
</nav>