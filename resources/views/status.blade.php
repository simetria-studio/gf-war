<!DOCTYPE html>
<html lang="en">
<head>
    <title>GF War | Server Status</title>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .nav-buttons {
            text-align: center;
            margin-bottom: 30px;
        }
        .nav-buttons button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .nav-buttons button:hover {
            background-color: #45a049;
        }
        h3 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .status-info {
            background-color: #e8f5e8;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #4CAF50;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-buttons">
            <button onclick="window.location.href='{{ route('register') }}'">Registration</button>
            <button onclick="window.location.href='{{ route('gold') }}'">Add AP</button>
            <button onclick="window.location.href='{{ route('characters') }}'">Characters</button>
            <button onclick="window.location.href='{{ route('gm') }}'">Change Privilege</button>
            <button onclick="window.location.href='{{ route('change') }}'">Change Player Name</button>
        </div>

        <h3>Server Status</h3>

        <div class="status-info">
            <h4>Database Connections Status:</h4>
            <p><strong>gf_gs:</strong> Connected</p>
            <p><strong>gf_ls:</strong> Connected</p>
            <p><strong>gf_ms:</strong> Connected</p>
            <p><strong>Server:</strong> Online</p>
            <p><strong>Last Update:</strong> {{ now() }}</p>
        </div>
    </div>
</body>
</html>
