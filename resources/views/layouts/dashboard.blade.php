<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0d1b2a, #1b263b);
            padding: 20px;
        }

        .sidebar .nav-link {
            color: #ffffff !important;
            padding: 10px 12px;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff;
        }

        /* TOPBAR */
        .topbar {
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid #eee;
        }

        /* MAIN */
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }

        /* 🔔 NOTIFICATIONS */
        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 20px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background: red;
            color: white;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 50%;
        }

        .notification-dropdown {
            position: absolute;
            right: 0;
            top: 45px;
            width: 300px;
            background: white;
            border: 1px solid #eee;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: none;
            z-index: 999;
        }

        .notification-item {
            padding: 10px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 14px;
        }

        .notification-item.unread {
            background: #f8f9ff;
            font-weight: 600;
        }

        .notification-item:hover {
            background: #f1f1f1;
        }
    </style>
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar d-flex flex-column">

        <h4 class="text-white fw-bold mb-4">ABECS</h4>

        <ul class="nav flex-column gap-2 flex-grow-1">

            <li>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    📊 Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    👤 Profil
                </a>
            </li>

            <li>
                <a href="{{ route('formations') }}" class="nav-link">🎓 Formations</a>
            </li>

            <li>
                <a href="{{ route('jeux') }}" class="nav-link">🎮 Quiz</a>
            </li>

            <li>
                <a href="{{ route('activities') }}" class="nav-link">📅 Événements</a>
            </li>

            <li>
                <a href="{{ route('opportunities.index') }}" class="nav-link">
                    🚀 Opportunités
                </a>
            </li>

        </ul>

        <div class="mt-auto">
            <hr class="text-white">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light w-100">
                    🔓 Déconnexion
                </button>
            </form>
        </div>

    </div>

    <!-- MAIN -->
    <div class="main-content flex-grow-1">

        <!-- TOPBAR -->
        <div class="topbar d-flex justify-content-between align-items-center px-4 position-relative">

            <button class="btn btn-dark d-md-none">☰</button>

            <h5 class="m-0 fw-bold">Dashboard</h5>

            <div class="d-flex align-items-center gap-4 position-relative">

                <!-- 🔔 NOTIFICATIONS -->
                <div class="notification-bell" onclick="toggleNotifications()">
                    🔔

                    @if($unreadCount > 0)
                        <span class="notification-badge">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </div>

                <!-- DROPDOWN NOTIFICATIONS -->
                <div id="notificationDropdown" class="notification-dropdown">

                    <div class="p-2 fw-bold border-bottom">
                        Notifications
                    </div>

                    @forelse($notifications as $notif)
                        <div class="notification-item {{ $notif->read_at ? '' : 'unread' }}">
                            <div>{{ $notif->title }}</div>
                            <small class="text-muted">
                                {{ $notif->created_at->diffForHumans() }}
                            </small>
                        </div>
                    @empty
                        <div class="p-3 text-center text-muted">
                            Aucune notification
                        </div>
                    @endforelse

                </div>

                <!-- USER -->
                <span class="fw-semibold">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm">Déconnexion</button>
                </form>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="p-4">
            @yield('content')
        </div>

    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function toggleNotifications() {
    const dropdown = document.getElementById('notificationDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function(e) {
    const bell = document.querySelector('.notification-bell');
    const dropdown = document.getElementById('notificationDropdown');

    if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});
</script>

</body>
</html>