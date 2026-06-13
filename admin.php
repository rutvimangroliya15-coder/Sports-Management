<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Login</title>
    <script type="text/javascript" src="js/validate.js"></script>
    <!-- <title>Admin Login</title> -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery -->
    <!-- <script src="validate.js"></script>  -->

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .form-title {
            text-align: center;
            font-size: 24px;
            color: #333;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .form-input {
            width: 100%;
            padding: 10px 14px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: #4a90e2;
            outline: none;
            box-shadow: 0 0 4px rgba(74, 144, 226, 0.3);
        }

        .error_span {
            color: red;
            font-size: 13px;
            margin-top: 4px;
            display: block;
        }

        .btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #357ABD;
        }
    </style>
</head>

<body>
    <form id="adminLoginForm" method="post" onsubmit=" adminLogin(event);">
        <div class="form-title">Admin Login</div>

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="text" class="form-input" id="email" name="email" placeholder="Enter your email">
            <span id="loginadminEmailError" class="error_span"></span>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-input" id="password" name="password" placeholder="Enter your password">
            <span id="loginadminpasslError" class="error_span"></span>
        </div>

        <button type="submit" class="btn login-btn">Login</button>
    </form>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</html>
