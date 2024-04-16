<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Notification</title>
    <style>
         body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #4b6cb7, #182848); /* Gradient background */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .message-container {
            max-width: 70%;
            margin: 20px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            background: linear-gradient(to right, #ffffff, #f2f5f8); /* Gradient background */
            text-align: center;
            border: 2px solid #e1e4e8;
        }

        .success-message {
            background: linear-gradient(to right, #dff0d8, #d0e9c6);
            border: 1px solid #badbcc;
            color: #3c763d;
        }

        .error-message {
            background: linear-gradient(to right, #f8d7da, #f5c6cb);
            border: 1px solid #f1b0b7;
            color: #721c24;
        }

        h2 {
            margin-top: 0;
            color: #333;
        }

        p {
            margin-bottom: 30px;
            font-size: 18px;
            color: #555;
        }

        a {
            display: inline-block;
            padding: 15px 30px;
            background: linear-gradient(to right, #007bff, #0056b3);
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
            font-size: 16px;
        }

        a:hover {
            background: linear-gradient(to right, #0056b3, #003366);
        }
    </style>
</head>

<body>

        <!DOCTYPE html>
        <html>
        <head>
            <title>Email Sent Successfully</title>
        </head>
        <body>
            <div class="message-container success-message">
                <h2>The form is updated, and the email is sent to application</h2>
                <a href="../viewAlltheForm.php">Back</a>
            </div>
        </body>
        </html>
        
</body>
</html>