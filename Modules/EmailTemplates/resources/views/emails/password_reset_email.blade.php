<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Your Password</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 600px;
      margin: 30px auto;
      background: #ffffff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .logo {
      text-align: center;
      margin-bottom: 20px;
    }
    .logo img {
      max-width: 150px;
    }
    .content {
      font-size: 16px;
      color: #333;
      text-align: center;
    }
    .btn {
      display: inline-block;
      padding: 12px 20px;
      font-size: 16px;
      color: #ffffff;
      background-color: #007bff;
      text-decoration: none;
      border-radius: 5px;
      margin: 20px 0;
    }
    .footer {
      font-size: 12px;
      color: #777;
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="logo">
      <img src="https://via.placeholder.com/150" alt="Company Logo">
    </div>

    <div class="content">
      <h2>Reset Your Password</h2>
      <p>Hello,</p>
      <p>You recently requested to reset your password. Click the button below to proceed.</p>
      <a href="{{reset_link}}" class="btn">Reset Password</a>
      <p>If you didn’t request a password reset, you can ignore this email.</p>
    </div>

    <div class="footer">
      <p>Need help? Contact our support team.</p>
      <p>&copy; 2025 Your Company. All rights reserved.</p>
    </div>
  </div>

</body>
</html>
