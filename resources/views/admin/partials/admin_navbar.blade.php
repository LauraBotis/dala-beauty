<nav class="navbar admin-navbar sticky-top px-4 py-2">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        
        <!--LOGO-->
        <div class="admin-logo d-flex align-items-center">
            <img src="{{ asset('images/logo-dala4.png') }}" alt="DALA Logo" class="admin-logo-img">
        </div>

        <!--LogOut-->
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-light">
                Deconectare
            </button>
        </form>

    </div>
</nav>
