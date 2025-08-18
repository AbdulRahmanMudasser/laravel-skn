<aside class="sidebar fixed overflow-hidden transition-all duration-300 ease-in-out z-50 "
    style="background: linear-gradient(195deg, #0F172A 0%, #1E293B 100%); height: auto; width: 244px; border-top-right-radius: 1.7rem; border-bottom-right-radius: 1.7rem; border-top-left-radius: 0; border-bottom-left-radius: 0;">


    <div class="flex flex-col h-full">
        <!-- Logo -->
      <div class="p-6 flex items-center justify-center min-w-max border-b border-slate-700/50 relative">
    <img src="{{ asset('img/skn.png') }}" alt="SKN Logo" class="w-20 h-20 rounded-lg shadow-lg object-cover" />

    <button class="sidebar-toggle text-slate-400 hover:text-white md:hidden absolute right-6 top-1/2 -translate-y-1/2">
        <span class="material-icons">menu</span>
    </button>
</div>



        <!-- Sidebar Items -->
        <div class="flex-1 flex flex-col gap-1 px-4 py-6 overflow-y-auto custom-scroll">
            <!-- Main Menu -->
            <a href="{{ route('user.dashboard') }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200 active-item">
                {{-- <span id="rotating-icon" class="material-icons text-white transition-colors hover:text-blue-300">dashboard</span> --}}
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">dashboard</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Dashboard</span>

            </a>

            <a href="{{ route('with-draw-history') }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">history</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Withdraw History</span>

            </a>

            <a href="#"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">leaderboard</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Leader Board</span>

            </a>

            <a href="{{ route('tree.view', ['id' => Auth::user()->id]) }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">account_tree</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">My Tree</span>

            </a>

            <a href="{{ route('reward-list') }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">card_giftcard</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Reward List</span>

            </a>

            <a href="{{ route('courses') }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">school</span>


                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Courses</span>

            </a>

            <a href="{{ route('product-list') }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">inventory_2</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Product List</span>

            </a>

            <a href="{{ route('product-request') }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">shopping_cart</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Product Requests</span>

            </a>

            <!-- Divider with animated gradient -->
            <div class="relative my-3 h-px min-w-max overflow-hidden">
                <div
                    class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-blue-500/30 to-transparent animate-move-gradient">
                </div>
            </div>

            <!-- Secondary Menu -->
            <a href="{{ route('user.create') }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">person_add</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Create Account</span>

            </a>

            <a href="{{ route('user.buy.pin.code') }}"
                class="sidebar-item group flex items-center min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white text-2xl transition-colors hover:text-blue-300">pin</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">Buy Pin Code</span>

            </a>

            <a href="{{ route('user.pins') }}"
                class="sidebar-item group flex items-center  min-w-max px-4 py-3 rounded-xl hover:bg-slate-700/50 transition-all duration-200">
                <span id="rotating-icon"
                    class="material-icons text-white transition-colors text-2xl hover:text-blue-300">visibility</span>

                <span class="label ml-4 text-slate-300 group-hover:text-white font-medium">View Pin Code</span>

            </a>

        </div>

        <!-- User Profile & Logout -->
        <div class="p-4 border-t border-slate-700/50">
            <div class="flex items-center space-x-3 group cursor-pointer">
                <a href="{{ route('profile.edit') }}">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0F172A&color=fff"
                            class="w-10 h-10 rounded-full border-2 border-blue-500/30 group-hover:border-blue-500 transition-all duration-300"
                            alt="User">
                        <span
                            class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-slate-800"></span>
                    </div>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex-1 min-w-0">
                    <div>

                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>

                    </div>
                </a>
                <a href="{{ route('logout') }}" class="text-slate-400 hover:text-red-400 transition-colors "
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <span class="material-icons">logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>
    </div>

    <style>
        .sidebar {
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
        }

        .sidebar-item {
            position: relative;
            overflow: hidden;
        }

        .sidebar-item::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(to bottom, #3B82F6, #8B5CF6) !important;
            border-radius: 0 4px 4px 0;
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.3s ease;
        }

        .sidebar-item:hover::before,
        .active-item::before {
            transform: scaleY(1);
        }

        .custom-scroll {
            scrollbar-width: thin;
            scrollbar-color: #1E293B #1E293B;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: #1E293B;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background-color: #3B82F6;
            border-radius: 3px;
        }

        @keyframes move-gradient {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .animate-move-gradient {
            animation: move-gradient 3s linear infinite;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar on mobile
            const toggleBtn = document.querySelector('.sidebar-toggle');
            const sidebar = document.querySelector('.sidebar');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                });
            }

            // Add ripple effect to sidebar items
            const sidebarItems = document.querySelectorAll('.sidebar-item');

            sidebarItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    // Remove active class from all items
                    sidebarItems.forEach(i => i.classList.remove('active-item'));

                    // Add active class to clicked item
                    this.classList.add('active-item');

                    // Create ripple effect
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const ripple = document.createElement('span');
                    ripple.className = 'ripple-effect';
                    ripple.style.left = `${x}px`;
                    ripple.style.top = `${y}px`;
                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 800);
                });
            });

            // Highlight current route
            const currentUrl = window.location.href;
            sidebarItems.forEach(item => {
                if (item.href === currentUrl) {
                    item.classList.add('active-item');
                }
            });
        });


        document.addEventListener('DOMContentLoaded', function() {
            const icon = document.getElementById('rotating-icon');
            let isAnimating = false;

            function rotateIcon() {
                if (isAnimating) return;
                isAnimating = true;

                // First half of animation - rotate 90deg with color change
                icon.style.transform = 'rotate(90deg)';
                icon.style.color = '#93c5fd'; // light blue
                icon.style.transition = 'all 0.6s cubic-bezier(0.68, -0.55, 0.27, 1.55)';

                // Second half - return to original with different timing
                setTimeout(() => {
                    icon.style.transform = 'rotate(0deg)';
                    icon.style.color = '#ffffff';
                    icon.style.transition = 'all 0.8s cubic-bezier(0.68, -0.55, 0.27, 1.55)';

                    setTimeout(() => {
                        isAnimating = false;
                    }, 200);
                }, 300);
            }

            // Initial animation after 1 second
            setTimeout(rotateIcon, 500);

            // Repeat every 5 seconds
            setInterval(rotateIcon, 2500);

            // Also animate on hover
            icon.addEventListener('mouseenter', function() {
                if (!isAnimating) {
                    rotateIcon();
                }
            });
        });
    </script>
</aside>
