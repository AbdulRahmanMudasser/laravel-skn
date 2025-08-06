<aside class="sidebar bg-gradient-to-b text-white w-64 fixed shadow-2xl z-50 mb-6 rounded-2xl"
    style="background-color: #0F172A ; height:600px">
    <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="p-5 flex items-center justify-center min-w-max">
            <div class="text-white text-4xl font-bold bg-blue-600 p-2 rounded-lg">SKN
            </div>

        </div>

        <!-- Sidebar Items -->
        <div class="flex-1 flex flex-col gap-2 px-3 mt-6">
            <a href="#" class="sidebar-item active group flex items-center min-w-max">
                <span class="material-icons">dashboard</span>
                <span class="label ml-4">Dashboard</span>
            </a>
            <a href="{{ route('with-draw-history') }}" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">history</span>
                <span class="label ml-4">Withdraw History</span>
            </a>
            <a href="#" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">leaderboard</span>
                <span class="label ml-4">Leader Board</span>
            </a>
            <a href="{{ route('tree.view', ['id' => Auth::user()->id]) }}" class="sidebar-item group flex items-center min-w-max">

                <span class="material-icons">account_tree</span>
                <span class="label ml-4">My Tree</span>
            </a>
            <a href="#" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">card_giftcard</span>
                <span class="label ml-4">Reward List</span>

            </a>
            <a href="#" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">school</span>
                <span class="label ml-4">Courses</span>
            </a>
            <a href="#" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">inventory_2</span>
                <span class="label ml-4">Product List</span>
            </a>
            <a href="#" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">shopping_cart</span>
                <span class="label ml-4">Product Requests</span>
            </a>

            <!-- Divider -->
            <div class="relative my-2 h-px bg-gray-700 min-w-max">
                <div
                    class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-blue-500 to-transparent">
                </div>
            </div>

            <a href="{{ route('user.create') }}" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">person_add</span>
                <span class="label ml-4">Create Account</span>
            </a>
            <a href="{{ route('user.buy.pin.code') }}" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">pin</span>
                <span class="label ml-4">Buy Pin Code</span>
            </a>
            <a href="{{ route('user.pins') }}" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">visibility</span>
                <span class="label ml-4">View Pin Code</span>
            </a>
            <a href="#" class="sidebar-item group flex items-center min-w-max">
                <span class="material-icons">lock</span>
                <span class="label ml-4">Change Password</span>
            </a>
        </div>

        <!-- User Profile -->
        {{-- <div class="p-4 mt-auto relative group min-w-max">
            <div
                class="flex items-center gap-3 cursor-pointer hover:bg-gray-700 p-2 rounded-lg transition-all duration-300">
                <div class="relative">
                    <img alt="User avatar"
                        class="rounded-full w-10 h-10 border-2 border-blue-500"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlB27...y" />
                    <span
                        class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-gray-900"></span>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="label font-medium whitespace-nowrap">John Doe</span>
                    <span class="label text-xs text-gray-400">Premium Member</span>
                </div>
            </div>

            <!-- Dropdown -->
            <div
                class="absolute bottom-full left-0 right-0 bg-gray-800 rounded-lg shadow-xl m-4 p-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                <a href="#" class="flex items-center gap-2 p-2 hover:bg-gray-700 rounded-md transition-colors">
                    <span class="material-icons text-sm">settings</span>
                    <span class="text-sm">Settings</span>
                </a>
                <a href="#" class="flex items-center gap-2 p-2 hover:bg-gray-700 rounded-md transition-colors">
                    <span class="material-icons text-sm">logout</span>
                    <span class="text-sm">Logout</span>
                </a>
            </div>
        </div> --}}
    </div>
</aside>
