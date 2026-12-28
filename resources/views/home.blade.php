
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restaurant Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

    {{-- Navbar --}}
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="/">
                Restaurant Menu
            </a>

            <div>
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="btn btn-success btn-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="btn btn-outline-light btn-sm">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-primary btn-sm">
                        Register
                    </a>
                @endauth
            </div>

        </div>
    </nav>

    {{-- Page Header --}}
    <div class="container mt-5">

        <div class="text-center mb-5">
            <h1>Our Restaurant Menu</h1>

            <p class="text-muted">
                Discover our delicious meals
            </p>
        </div>

        {{-- Meals Cards --}}
        <div class="row">

            @forelse($meals as $meal)

                <div class="col-md-4 mb-4">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $meal->name }}
                            </h5>

                            <p class="card-text">
                                Category:
                                {{ $meal->category->name }}
                            </p>

                            <h5 class="text-success">
                                {{ number_format($meal->price, 2) }} EGP
                            </h5>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-info text-center">
                        No meals are available at the moment.
                    </div>

                </div>

            @endforelse

        </div>

    </div>

</body>
</html>
