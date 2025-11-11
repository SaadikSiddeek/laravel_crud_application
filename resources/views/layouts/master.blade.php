<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel 12 Crud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        /* Glassmorphic card styling */
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            /* transparent white */
            backdrop-filter: blur(10px);
            /* glass blur effect */
            border: 2px solid rgba(0, 123, 255, 0.4);
            /* soft blue border */
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        /* Hover effect to make it shiny */
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
        }

        .glass-card .card-header {
            background: rgba(255, 255, 255, 0.1);
            /* slightly transparent header */
            color: #000;
            /* black text for heading */
            font-weight: 600;
            font-size: 1.2rem;
            border-bottom: 2px solid rgba(0, 123, 255, 0.4);
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .glass-card .btn-success {
            font-size: 0.85rem;
            padding: 0.25rem 0.5rem;
        }

        .alert {
            display: block;
            margin-top: 10px;
        }

        /* Table header black text */
        .glass-card table thead th {
            color: #000;
        }
    </style>
</head>

<body style="background: linear-gradient(135deg, #c3ecff, #ffffff); min-height:100vh;">

    @yield('content')


</body>

</html>
