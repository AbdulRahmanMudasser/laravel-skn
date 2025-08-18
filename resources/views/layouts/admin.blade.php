<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #E0E5EC;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .main-container {
            display: flex;
            height: auto;
            position: relative;
        }

        /* Sidebar styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 244px;
            background: linear-gradient(195deg, #0F172A 0%, #1E293B 100%);
            border-top-right-radius: 1.7rem;
            border-bottom-right-radius: 1.7rem;
            z-index: 100;
            transition: transform 0.3s ease;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            overflow-y: auto;
        }

        /* Mobile toggle button - now outside sidebar */
        .mobile-menu-button {
            position: fixed;
            left: 1rem;
            top: 1rem;
            z-index: 101;
            background: linear-gradient(195deg, #0F172A 0%, #1E293B 100%);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }

        /* Main content area */
        .dashboard-content {
            flex-grow: 1;
            margin-left: 240px;
            /* Same as sidebar width */
            padding: 1.5rem;
            background-color: #F0F3F6;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Mobile styles */
        @media (max-width: 1023px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .dashboard-content {
                margin-left: 0;
                width: 100%;
            }

            .mobile-menu-button {
                display: flex;
            }
        }

        /* Desktop styles */
        @media (min-width: 1024px) {
            .sidebar {
                transform: translateX(0) !important;
            }

            .mobile-menu-button {
                display: none;
            }
        }

        /* Overlay for mobile menu */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            /* background-color: rgba(0, 0, 0, 0.5); */
            z-index: 99;
            display: none;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Mobile-specific fixes */
        @media (max-width: 1023px) {

            html,
            body {
                height: auto !important;
                min-height: 100%;
                overflow-x: hidden;
            }

            .main-container {
                display: block;
                /* height: auto; */
            }

            .dashboard-content {
                /* min-height: auto; */
                /* height: auto; */
                padding-bottom: 380px;
                /* Space for mobile menu button */
                -webkit-overflow-scrolling: touch;
                /* Smooth scrolling on iOS */
            }

            /* Fix for iOS viewport height issue */
            @supports (-webkit-touch-callout: none) {
                .dashboard-content {
                    min-height: -webkit-fill-available;
                }
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <!-- Mobile menu button - now outside sidebar -->
        <button class="mobile-menu-button md:hidden" id="mobileMenuButton">
            <span class="material-icons">menu</span>
        </button>

        <!-- Sidebar Overlay (mobile only) -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        {{-- Sidebar --}}
        @include('partials._adminsidebar')

        {{-- Main Content --}}
        <main class="dashboard-content">
            @yield('content')
        </main>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    // Toggle sidebar on mobile
    if (mobileMenuButton) {
        mobileMenuButton.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('active');

            // Change icon based on state
            const icon = this.querySelector('.material-icons');
            icon.textContent = sidebar.classList.contains('open') ? 'close' : 'menu';
        });
    }

    // Close sidebar when clicking overlay
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            this.classList.remove('active');
            mobileMenuButton.querySelector('.material-icons').textContent = 'menu';
        });
    }

    // Handle sidebar link clicks properly
    const sidebarLinks = document.querySelectorAll('.sidebar-item');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (window.innerWidth < 1024) {
                // Only prevent default if it's not a link navigation
                if (!this.href) {
                    e.preventDefault();
                }

                // Close sidebar after a small delay to allow navigation
                setTimeout(() => {
                    sidebar.classList.remove('open');
                    if (sidebarOverlay) sidebarOverlay.classList.remove('active');
                    if (mobileMenuButton) mobileMenuButton.querySelector('.material-icons').textContent = 'menu';
                }, 300);
            }
        });
    });
});
    </script>
</body>

</html>
