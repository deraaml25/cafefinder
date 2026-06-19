<nav style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(0, 0, 0, 0.05); padding: 1rem 0; position: sticky; top: 0; z-index: 100;">
    <div class="container">
        <div class="d-flex align-center justify-between">
            <a href="{{ route('home') }}" class="d-flex align-center gap-2" style="text-decoration: none;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-mug-hot" style="font-size: 1.125rem; color: var(--white);"></i>
                </div>
                <span style="font-weight: 700; font-size: 1.25rem; color: var(--gray-800);">CafeFinder</span>
            </a>

            <div class="d-flex align-center gap-3">
                <a href="{{ route('cafes.index') }}" style="font-weight: 500; color: var(--gray-600); transition: color 0.2s;" onmouseover="this.style.color='#4A342A'" onmouseout="this.style.color='#57534E'">
                    Jelajahi
                </a>
                
                <a href="{{ auth()->check() ? route('favorites.index') : route('login') }}" style="font-weight: 500; color: var(--gray-600); transition: color 0.2s;" onmouseover="this.style.color='#4A342A'" onmouseout="this.style.color='#57534E'">
                    Favorit
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" style="font-weight: 500; color: var(--gray-600); transition: color 0.2s;" onmouseover="this.style.color='#4A342A'" onmouseout="this.style.color='#57534E'">
                            Dashboard
                        </a>
                    @endif

                    <div class="d-flex align-center gap-2" style="margin-left: 1rem; padding-left: 1.5rem; border-left: 1px solid var(--gray-200);">
                        <a href="{{ route('favorites.index') }}" style="color: var(--gray-600); transition: color 0.2s; padding: 0.5rem; margin-right: 0.5rem;" onmouseover="this.style.color='#4A342A'" onmouseout="this.style.color='#57534E'" title="Bookmarks">
                            <i class="far fa-bookmark" style="font-size: 1.1rem;"></i>
                        </a>
                        <div style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--white); font-weight: 600; font-size: 0.875rem;" title="{{ auth()->user()->name }}">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm" title="Log Out">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="d-flex align-center gap-2" style="margin-left: 1rem; padding-left: 1.5rem; border-left: 1px solid var(--gray-200);">
                        <a href="{{ route('login') }}" style="color: var(--gray-600); transition: color 0.2s; padding: 0.5rem; margin-right: 0.5rem;" onmouseover="this.style.color='#4A342A'" onmouseout="this.style.color='#57534E'">
                            <i class="far fa-bookmark" style="font-size: 1.1rem;"></i>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>