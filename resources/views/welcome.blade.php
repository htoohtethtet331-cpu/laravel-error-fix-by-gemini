<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Blog - Learning Project</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
            text-align: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .feature-list {
            text-align: left;
            max-width: 400px;
            margin: 0 auto 30px auto;
        }

        .feature-list li {
            margin-bottom: 10px;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 4px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #0056b3;
        }

        .learning-note {
            margin-top: 30px;
            padding: 20px;
            background: #e3f2fd;
            border-radius: 6px;
            border-left: 4px solid #2196f3;
        }

        .learning-note h3 {
            margin-top: 0;
            color: #1976d2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Laravel Blog Learning Project</h1>
        <p class="subtitle">A minimal project for learning Laravel fundamentals</p>

        <h2>✨ Features Demonstrated</h2>
        <ul class="feature-list">
            <li>✅ Basic routing and controllers</li>
            <li>✅ Database queries with Eloquent</li>
            <li>✅ Search functionality</li>
            <li>✅ Pagination (10 items per page)</li>
            <li>✅ Clean Blade templating</li>
            <li>✅ Form handling</li>
            <li>✅ Database seeding</li>
        </ul>

        <a href="/users" class="btn">👥 View Users (Main Demo)</a>

        <div class="learning-note">
            <h3>🎓 Learning Focus</h3>
            <p>This minimal project demonstrates the core concepts of displaying data with pagination in Laravel. Perfect for beginners learning the framework fundamentals.</p>
            <p><strong>Check the <code>README_LEARNING.md</code> file for a complete learning guide!</strong></p>
        </div>
    </div>
</body>
</html>
