<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Formulir</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center; 
            align-items: center;    
            background-image: url('../images/Bec_2.jpg'); 
            background-size: cover;
            background-position: center;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9); 
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        p {
            font-size: 16px;
            color: #34495e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Berhasil Diterima!</h1>
        <p><strong>Nama:</strong> {{ $data['nama'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>
    </div>
</body>
</html>
