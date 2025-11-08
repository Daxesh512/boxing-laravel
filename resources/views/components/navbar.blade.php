<div class="tm-header">
    <div class="container-fluid">
        <div class="tm-header-inner">
            <a href="{{ route('main') }}" class="navbar-brand">
            </a>

            <!-- navbar -->
            <nav class="navbar tm-main-nav">

                <button class="navbar-toggler hidden-md-up" type="button" data-toggle="collapse" data-target="#tmNavbar">
                    &#9776;
                </button>

                <div class="collapse navbar-toggleable-sm" id="tmNavbar">
                    <ul class="nav navbar-nav">
                        <li class="nav-item">
                            <a href="{{ route('main') }}" class="nav-link active">ALL FIGHTS</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('ufcwar')}}" class="nav-link">UFC</a>
                        </li>
                        <li class="nav-item">
                            <a href="blog.html" class="nav-link">MMA</a>
                        </li>
                        <li class="nav-item">
                            <a href="contact.html" class="nav-link">BOX</a>
                        </li>
                        @auth
                            <form action="{{route('logout')}}" method="post" class="nav-item">
                                @csrf
                                <button type="submit" class="nav-link" onclick="return confirm('Do you want to exit?')">Logout</button>
                            </form>
                        @else
                            <li class="nav-item">
                                <a href="{{ route('register') }}" class="nav-link">sign-up</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('login') }}" class="nav-link">login</a>
                            </li>
                        @endauth

                    </ul>
                </div>

            </nav>

        </div>
    </div>
</div>
