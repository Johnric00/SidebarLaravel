<!-- Sidebar (Bootstrap Offcanvas) -->
<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="sidebarLabel">Navigation</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body sidebar">
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="{{ route('dashboard') }}" class="nav-link text-white">🏠 Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('users.index') }}" class="nav-link text-white">👤 Users</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('settings') }}" class="nav-link text-white">⚙️ Settings</a>
            </li>
        </ul>
    </div>
</div>
