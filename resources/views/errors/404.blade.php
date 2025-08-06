<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>404 Not Found</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
            color: #343a40;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }

        .error-image {
            max-width: 300px;
            margin-bottom: 30px;
        }

        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #4e73df;
            margin: 0;
        }

        .error-text {
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .error-subtext {
            color: #858796;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .btn-home {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4e73df;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-home:hover {
            background-color: #2e59d9;
        }
    </style>
</head>
<body>

    <img src="{{ asset('images/404.svg') }}" alt="404" class="error-image">
    <div class="error-text">Page Not Found</div>
    <div class="error-subtext">It looks like you found a glitch in the matrix</div>
    <a href="{{ url('/') }}" class="btn-home">Back to Homepage</a>

</body>
</html>
