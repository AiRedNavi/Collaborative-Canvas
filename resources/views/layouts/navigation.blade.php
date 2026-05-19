<style>
    /* Kontainer Utama Navigasi */
    nav.bg-custom-dark {
        background-color: #18181b !important;
        border-bottom: 1px solid #27272a !important;
        width: 100%;
        display: block;
        box-sizing: border-box;
    }
    
    /* Pembungkus Konten Navigasi */
    .nav-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        height: 4rem; /* h-16 (64px) */
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-sizing: border-box;
    }

    /* Sisi Kiri (Logo & Link Navigasi) */
    .nav-left {
        display: flex;
        align-items: center;
        gap: 2rem; /* Jarak antara Logo dan Menu */
    }

    /* Gaya Teks Logo */
    .brand-text {
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #ffffff !important;
        text-decoration: none;
        display: flex;
        align-items: center;
    }

    /* Gaya Link Menu Navigasi */
    .nav-link-custom {
        color: #a1a1aa !important;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.95rem;
        transition: color 0.2s;
    }
    .nav-link-custom:hover {
        color: #ffffff !important;
    }

    /* Sisi Kanan (Menu Dropdown User) */
    .nav-right {
        display: flex;
        align-items: center;
    }

    /* Tombol Pemicu Dropdown */
    .btn-user-dropdown {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background-color: #27272a !important; 
        color: #ffffff !important; 
        border: 1px solid #3f3f46;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .btn-user-dropdown:hover {
        background-color: #3f3f46 !important;
    }
</style>

<nav x-data="{ open: false }" class="bg-custom-dark">
    <div class="nav-wrapper">
        
        <div class="nav-left">
            <a href="{{ route('dashboard') }}" class="brand-text">
                メモパッド💻Memopad
            </a>

            <a href="{{ route('dashboard') }}" class="nav-link-custom">
                Dashboard
            </a>
        </div>

        <div class="nav-right">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="btn-user-dropdown">
                        👤 {{ Auth::user()?->name ?? 'Tamu' }}
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')" style="background-color: #18181b !important; color: #e4e4e7 !important; border-bottom: 1px solid #27272a;">
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                                style="background-color: #18181b !important; color: #f87171 !important;"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

    </div>
</nav>