<aside class="admin-sidebar">
    <div class="sidebar-header">
        <h3>Admin Panel</h3>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.portfolio.index') }}" class="{{ request()->routeIs('admin.portfolio.*') ? 'active' : '' }}">
                Portfolio
            </a>
        </li>
        <li>
            <a href="{{ route('admin.souvenir.index') }}" class="{{ request()->routeIs('admin.souvenir.*') ? 'active' : '' }}">
                Katalog Suvenir
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</aside>
