<header>
    <!-- header inner -->
    <div class="header">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                    <div class="full">
                        <div class="center-desk">
                            <div class="logo">
                                <a href="index.html"><img src="images/logo.png" alt="#" /></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                    <nav class="navigation navbar navbar-expand-md navbar-dark ">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarsExample04">
                            <ul class="navbar-nav mr-auto">
                                <li class="nav-item active">
                                    <a class="nav-link" href="index.html">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="about.html">About</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="room.html">Our room</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="gallery.html">Gallery</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="blog.html">Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="contact.html">Contact Us</a>
                                </li>



                                @if (Route::has('login'))
                                    <nav class="flex items-center justify-end gap-4">
                                        @auth
{{--                                            <a--}}
{{--                                                href="{{ url('/dashboard') }}"--}}
{{--                                                class="inline-block px-5 py-1.5 border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] rounded-sm text-sm leading-normal"--}}
{{--                                            >--}}
{{--                                                Dashboard--}}
{{--                                            </a>--}}
                                            <div class="relative" x-data="{ open: false }">
                                                <!-- Username trigger -->
                                                <button
                                                    @click="open = !open"
                                                    class="flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none"
                                                >
                                                    {{ Auth::user()->name }}
                                                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M19 9l-7 7-7-7"/>
                                                    </svg>
                                                </button>

                                                <!-- Dropdown -->
                                                <div
                                                    x-show="open"
                                                    @click.away="open = false"
                                                    x-transition
                                                    class="absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-md shadow-lg z-50"
                                                >
                                                    <a
                                                        href="{{ route('profile.edit') }}"
                                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                    >
                                                        Profile
                                                    </a>

                                                    <form method="POST" action="{{ route('logout') }}">
                                                        @csrf
                                                        <button
                                                            type="submit"
                                                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100"
                                                        >
                                                            Logout
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                        @else
                                            <li class="nav-item">
                                                <a class="btn btn-success" href="{{url('login')}}">Login</a>
                                            </li>

                                            @if (Route::has('register'))

                                            @endif
                                        @endauth
                                    </nav>
                                @endif



                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
