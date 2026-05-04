<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anti Hacking Result</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: #e0e0e0;
            padding: 40px;
            border-radius: 12px;
            border: 2px solid #000;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            max-width: 400px;
            width: 100%;
        }
        
        h1 {
            color: #000;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .subtitle {
            color: #444;
            font-size: 14px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .result-box {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 24px;
        }
        
        .result-label {
            color: #000;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        
        .result-value {
            color: #000;
            font-size: 18px;
            font-weight: 500;
            word-break: break-word;
        }
        
        .back-link {
            display: inline-block;
            text-decoration: none;
            color: #000;
            font-weight: 600;
            font-size: 14px;
            transition: color 0.2s;
        }
        
        .back-link:hover {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Anti Hacking Result</h1>
        <p class="subtitle">XSS Protected Output</p>
        
        <div class="result-box">
            <div class="result-label">Output</div>
            <div class="result-value"><?= esc($name) ?></div>
        </div>
        
        <a href="/" class="back-link">← Back to Form</a>
    </div>
</body>
</html>
