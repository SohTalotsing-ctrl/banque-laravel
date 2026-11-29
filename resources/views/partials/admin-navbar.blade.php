
<!-- Barre de navigation de l'espace Manager -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">

    <a class="navbar-brand" href="{{ url('/admin/home') }}">
        <img src="{{ asset('images/logo.png') }}"
             width="30" height="30"
             class="d-inline-block align-top" alt="">
        MCB Bank
    </a>

    <button class="navbar-toggler" type="button"
            data-toggle="collapse"
            data-target="#navbarAdmin">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarAdmin">

        <ul class="navbar-nav mr-auto">

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/admin/home') }}">
                    Home
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/admin/accounts') }}">
                    Accounts
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/admin/accounts/create') }}">
                    Add New Account
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/admin/feedback') }}">
                    Feedback
                </a>
            </li>

        </ul>

        <div class="form-inline my-2 my-lg-0">
            <button type="button" class="btn btn-outline-success">
                Welcome Manager
            </button>

            <form method="POST" action="{{ route('logout') }}" class="d-inline ml-1">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fa fa-sign-out fa-fw"></i>
                </button>
            </div>
        </form>

    </div>
</nav>
<!-- Fin de la barre de navigation -->
