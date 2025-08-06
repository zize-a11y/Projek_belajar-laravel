<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Maintenance Mode</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: url('/images/bg.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            text-align: center;
            padding: 20px;
        }

        .content {
            max-width: 600px;
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 0.5em;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 2em;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #ccc;
            border-top: 6px solid #00d1b2;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1em auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        footer {
            font-size: 0.9rem;
            color: #e2e8f0;
            margin-top: 2em;
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="content">
            <div class="spinner"></div>
            <h1>Website Sedang Maintenance</h1>
            <p>Kami sedang melakukan pemeliharaan sistem. Silakan kembali lagi nanti.</p>
            <footer>&copy; {{ date('Y') }} Aurellia </footer>
        </div>
    </div>
</body>
</html>
