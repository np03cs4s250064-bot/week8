<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 28px;
            font-weight: 600;
        }

        hr {
            border: none;
            border-top: 2px solid #e0e0e0;
            margin: 20px 0;
        }

        a {
            color: #5a6c7d;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        a:hover {
            color: #2c3e50;
        }

        button, .btn {
            background-color: #5a6c7d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        button:hover, .btn:hover {
            background-color: #2c3e50;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: #5a6c7d;
        }

        form {
            margin-top: 20px;
        }

        ul {
            list-style: none;
            margin-top: 20px;
        }

        ul li {
            background-color: #fafafa;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            border-left: 3px solid #5a6c7d;
        }

        ul li strong {
            color: #2c3e50;
            font-size: 16px;
        }

        ul li ul {
            margin-top: 10px;
            margin-left: 20px;
        }

        ul li ul li {
            background-color: transparent;
            padding: 5px 0;
            margin-bottom: 5px;
            border-left: none;
            border-radius: 0;
            color: #666;
            font-size: 14px;
        }

        ul li ul li:before {
            content: "• ";
            color: #5a6c7d;
            font-weight: bold;
            margin-right: 5px;
        }

        .actions {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
        }

        .actions a {
            margin-right: 15px;
        }

        .add-employee {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #5a6c7d;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
        }

        .add-employee:hover {
            background-color: #2c3e50;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Simple Employee CRUD</h2>
        <hr/>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html>

<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/week8/app/views/layout.blade.php ENDPATH**/ ?>