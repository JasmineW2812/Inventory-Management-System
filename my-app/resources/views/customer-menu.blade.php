<header class="customer-header">

</header>

<div class="w-100 sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark custom-navbar w-100">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto fw-bold">
                    <li class="nav-item me-4">
                        <a class="nav-link" href="{{ route('customer.home') }}">Home</a>
                    </li>
                    <li class="nav-item me-4">
                        <a class="nav-link" href="{{ route('customer-games') }}">Games</a>
                    </li>
                    <li class="nav-item me-4">
                        <a class="nav-link" href="{{ route('customer-console') }}">Console</a>
                    </li>
                    <li class="nav-item me-4">
                        <a class="nav-link" href="{{ route('customer-accessories') }}">Accessories</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
