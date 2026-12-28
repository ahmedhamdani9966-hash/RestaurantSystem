
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restaurant Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="/">
                Restaurant System
            </a>

            <div class="navbar-nav">

                <a class="nav-link" href="{{ route('categories.index') }}">
                    Categories
                </a>

               <a class="nav-link" href="{{ route('meals.index') }}">
                    Meals
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button class="btn btn-danger btn-sm mt-1">
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </nav>

    <main class="container mt-4">

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
