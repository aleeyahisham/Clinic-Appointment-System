<?php 
include('../db_connect.php'); 

if (isset($_POST['register'])) {
    $adminID = $_POST['id'] ?? ''; 
    $full_name = $_POST['full_name'] ?? ''; 
    $email = $_POST['email'] ?? ''; 
    $phone = $_POST['phone'] ?? ''; 
    $gender = $_POST['gender'] ?? ''; 
    $password = $_POST['password'] ?? ''; 

    $errors = array();
    if (empty($adminID)) {
        $errors['register'] = "Enter Your ID";
    } elseif (empty($full_name)) {
        $errors['register'] = "Enter Your Full Name";
    } elseif (empty($email)) {
        $errors['register'] = "Enter Your Email";
    } elseif (empty($phone)) {
        $errors['register'] = "Enter Your Phone Number";
    } elseif (empty($gender)) {
        $errors['register'] = "Select Your Gender";
    } elseif (empty($password)) {
        $errors['register'] = "Enter Your Password";
    }

    if (count($errors) == 0) {
        $query = "INSERT INTO admin (adminID, full_name, email, phone, gender, password) 
                  VALUES (?, ?, ?, ?, ?, ?)"; 
        $stm = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stm, "ssssss", $adminID, $full_name, $email, $phone, $gender, $password); 
        $result = mysqli_stmt_execute($stm); 

        if ($result) {
            echo "<script>alert('Admin Registered Successfully'); 
            window.location.href = 'index.php';</script>"; 
            exit;
        } else {
            echo "<script>alert('Failed to Register');</script>"; 
        }
    }
}

$show_error = isset($errors['register']) ? "<div class='alert alert-danger'>{$errors['register']}</div>" : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Admin Registration Form</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .form-container {
            margin-top: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        h4 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }

        select.form-control {
            height: 40px;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            color: #ffffff;
            padding: 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .alert {
            padding: 10px;
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form id="signupForm" action="" method="POST">
                <h4>Admin Registration Form</h4>
                <?php echo $show_error; ?>
                <div class="form-group">
                    <input type="text" name="id" class="form-control" placeholder="Enter Your ID" value="<?php echo isset($adminID) ? htmlspecialchars($adminID) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="full_name" class="form-control" placeholder="Enter Your Full Name" value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Enter Your Email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="phone" class="form-control" placeholder="Enter Your Phone Number" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <select name="gender" class="form-control" required>
                        <option value="" disabled selected>Select Your Gender</option>
                        <option value="male" <?php echo isset($gender) && $gender === 'male' ? 'selected' : ''; ?>>Male</option>
                        <option value="female" <?php echo isset($gender) && $gender === 'female' ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Enter Your Password" required>
                </div>
                <button type="submit" name="register" class="btn btn-primary">Register</button>
            </form>
        </div>
    </div>
    <script src="../script.js"></script> 
</body>
</html>
