<aside class="sidebar bg-gradient-to-b from-gray-900 to-gray-800 text-white h-screen w-20 hover:w-64 transition-all duration-500 ease-in-out fixed shadow-2xl z-50 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Logo with animation -->
        <div class="p-5 flex items-center transition-all duration-500 min-w-max">
            <div class="text-white text-4xl font-bold bg-blue-600 p-2 rounded-lg transform hover:rotate-12 transition-transform duration-300">f.</div>
            <span class="label ml-3 text-xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-500">Fusion</span>
        </div>

        <!-- Sidebar Items -->
        <div class="flex-1 flex flex-col gap-2 px-3 mt-6 overflow-y-auto">
            <a href="#" class="sidebar-item active group flex items-center  hover:justify-start min-w-max">
                <span class="material-icons transform group-hover:scale-110 transition-transform">dashboard</span>
                <span class="label ml-4">Dashboard</span>
            </a>
            <a href="{{ route('admin.pin.requests') }}" class="sidebar-item group flex items-center hover:justify-start min-w-max">
                <span class="material-icons transform group-hover:scale-110 transition-transform">a</span>
                <span class="label ml-4">PIN Request</span>
            </a>

            <!-- Divider -->
            <div class="relative my-2 h-px bg-gray-700 min-w-max">
                <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-blue-500 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-700"></div>
            </div>


        </div>

        <!-- User Profile -->
        <div class="p-4 mt-auto relative group min-w-max">
            <div class="flex items-center justify-center hover:justify-start gap-3 cursor-pointer hover:bg-gray-700 p-2 rounded-lg transition-all duration-300">
                <div class="relative">
                    <img alt="User avatar" class="rounded-full w-10 h-10 border-2 border-blue-500 group-hover:border-purple-500 transition-all duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlB27...y" />
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-gray-900"></span>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="label font-medium whitespace-nowrap">John Doe</span>
                    <span class="label text-xs text-gray-400">Premium Member</span>
                </div>
            </div>

            <!-- Dropdown -->
            <div class="absolute bottom-full left-0 right-0 bg-gray-800 rounded-lg shadow-xl m-4 p-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                <a href="#" class="flex items-center gap-2 p-2 hover:bg-gray-700 rounded-md transition-colors">
                    <span class="material-icons text-sm">settings</span>
                    <span class="text-sm">Settings</span>
                </a>
                <a href="#" class="flex items-center gap-2 p-2 hover:bg-gray-700 rounded-md transition-colors">
                    <span class="material-icons text-sm">logout</span>
                    <span class="text-sm">Logout</span>
                </a>
            </div>
        </div>
    </div>
</aside>

<style>
    .sidebar-item {
        @apply relative overflow-hidden hover:bg-gray-700 transition-all duration-300;
    }

    .sidebar-item::before {
        content: '';
        @apply absolute left-0 top-0 h-full w-1 bg-blue-500 transform scale-y-0 origin-bottom transition-transform duration-300;
    }

    .sidebar-item:hover::before {
        @apply transform scale-y-100;
    }

    .sidebar-item.active {
        @apply bg-blue-900/30 border-l-4 border-blue-500;
    }

    .sidebar-item.active::before {
        @apply transform scale-y-100;
    }

    .sidebar .label {
        @apply whitespace-nowrap;
        opacity: 0;
        width: 0;
        transition: all 0.4s ease;
    }

    .sidebar:hover .label {
        opacity: 1;
        width: auto;
    }

    .material-icons {
        @apply transition-all duration-300 min-w-[24px] text-center;
    }

    /* Pulse animation for active item */
    .sidebar-item.active {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(59, 130, 246, 0);
        }
    }
</style>
