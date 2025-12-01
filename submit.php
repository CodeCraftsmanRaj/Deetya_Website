<!DOCTYPE html>
<html>
<head>
    <title>Form Submitted - Deetya/593/E</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e0f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        
        .container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            text-align: center;
            border-top: 5px solid #00acc1;
        }
        
        h1 {
            color: #006064;
            margin-bottom: 10px;
        }
        
        .success-icon {
            font-size: 50px;
            color: #26a69a;
            margin-bottom: 20px;
        }
        
        .details {
            text-align: left;
            margin-top: 20px;
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }
        
        .details p {
            margin: 10px 0;
            color: #555;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        
        strong {
            color: #333;
            width: 120px;
            display: inline-block;
        }
        
        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 25px;
            background-color: #00acc1;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background-color: #00838f;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h1>Registration Successful!</h1>
        <p>Thank you for submitting your details.</p>
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Retrieve form data safely
            $fullname = htmlspecialchars($_POST['firstname'] . " " . $_POST['lastname']);
            $email = htmlspecialchars($_POST['email']);
            $course = isset($_POST['course']) ? htmlspecialchars($_POST['course']) : 'Not Selected';
            $gender = isset($_POST['gender']) ? htmlspecialchars($_POST['gender']) : 'Not Specified';
            
            // Display Data
            echo "<div class='details'>";
            echo "<p><strong>Name:</strong> $fullname</p>";
            echo "<p><strong>Email:</strong> $email</p>";
            echo "<p><strong>Gender:</strong> " . ucfirst($gender) . "</p>";
            echo "<p><strong>Course:</strong> " . strtoupper($course) . "</p>";
            echo "</div>";
        } else {
            echo "<p style='color:red;'>No data received. Please submit the form first.</p>";
        }
        ?>
        
        <a href="Program_01.html" class="btn">Go Back</a>
    </div>
</body>
</html>