<!DOCTYPE html>
<html>

<head>
    <title>Inventory System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">

        <div class="container">

            <a class="navbar-brand"
                href="{{ route('products.index') }}">

                Inventory System

            </a>

            <div>

                @auth

                <a href="{{ route('categories.index') }}"
                    class="btn btn-outline-light me-2">

                    Categories

                </a>

                <a href="{{ route('products.index') }}"
                    class="btn btn-outline-light me-2">

                    Products

                </a>

                <a href="{{ route('stock.index') }}"
                    class="btn btn-outline-light me-2">

                    Stock

                </a>

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    class="d-inline">

                    @csrf

                    <button
                        type="submit"
                        class="btn btn-danger">

                        Logout

                    </button>

                </form>

                @endauth

            </div>

        </div>

    </nav>
    <div class="container mt-4">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auto hide alerts after 3 seconds -->
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.remove();
            });
        }, 3000);
    </script>

</body>

</html>