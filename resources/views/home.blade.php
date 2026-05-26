<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        p {
            font-size: 1.2em;
            color: #555;
            line-height: 1.6;
        }
        .access-box {
            background: #007bff;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: center;
        }
        .access-box a {
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            font-size: 1.3em;
        }
        .access-box a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $title }}</h1>
        <p>{{ $message }}</p>
        
        <div class="access-box">
            <p style="color: white;">{{ $accessMessage }}</p>
            <a href="{{ $accessUrl }}">Click Here to Access →</a>
        </div>
    </div>
</body>
</html>