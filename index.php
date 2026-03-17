<!DOCTYPE html>
<html>
<head>
    <title>Мой первый сервер</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            max-width: 800px;
            margin: 100px auto;
            padding: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 { font-size: 3em; margin-bottom: 20px; }
        .info {
            background: rgba(255,255,255,0.2);
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        .badge {
            background: #ffd700;
            color: #333;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>I-ve deployed nginx!!!!</h1>
    
    <div class="badge">server side</div>
    
    <div class="info">
        <p><strong>Ты зашел как:</strong> <?php echo $_SERVER['REMOTE_ADDR']; ?></p>
        <p><strong>Сейчас на сервере:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
        <p><strong>Версия PHP:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Ты используешь:</strong> <?php echo $_SERVER['HTTP_USER_AGENT']; ?></p>
    </div>

</body>
</html>