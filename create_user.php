<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    
    <style>
        body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background: #000;
}

.container {
    max-width: 400px; 
    margin: 0 auto;
    padding: 30px;
    box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
    background-color: #fff;
    border: 3px solid   #cd8c38;
    border-radius: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.welcome-heading {
    font-size: 30px;
    color: #000;
    margin-bottom: 20px;
    font-weight: bold;
    vertical-align: middle;
    text-align: center;
    font-family: Arial, sans-serif;
}


.form-btn{
    text-align: center;
}
.already-registered {
            text-align: center;
            margin-top: 20px;
        }

        .already-registered a {
            color: #008cba; 
        }
    </style>
        


    <div class="container">
        <h1 class="welcome-heading">Create Admin User </h1>
        <?php
        if (isset($_POST["submit"])) {
           $firstName = $_POST["firstName"];
           $lastName = $_POST["lastName"];
           $email = $_POST["email"];
           $contact = $_POST["contact"];
           $gender = $_POST["gender"];
           $password = $_POST["password"];
           $passwordRepeat = $_POST["repeat_password"];
           
           $passwordHash = password_hash($password, PASSWORD_DEFAULT);

           $errors = array();
           
           if (empty($firstName) OR empty($lastName) OR  empty($email) OR empty($contact) OR empty($password) OR empty($passwordRepeat) OR empty($gender)) {
            array_push($errors,"All fields are required");
           }
           if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            array_push($errors, "Email is not valid");
           }
           if (strlen($password)<8) {
            array_push($errors,"Password must be at least 8 charactes long");
           }
           if ($password!==$passwordRepeat) {
            array_push($errors,"Password does not match");
           }
           require_once "database.php";
           $sql = "SELECT * FROM admin_users WHERE email = '$email'";
           $result = mysqli_query($conn, $sql);
           $rowCount = mysqli_num_rows($result);
           if ($rowCount>0) {
            array_push($errors,"Email already exists!");
           }
           if (count($errors)>0) {
            foreach ($errors as  $error) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
           }else{
            
            $sql = "INSERT INTO admin_users (firstName,lastName,email, contact, password, gender) VALUES ( ?, ?, ?,?, ?, ? )";
            $stmt = mysqli_stmt_init($conn);
            $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
            if ($prepareStmt) {
                mysqli_stmt_bind_param($stmt,"ssssss",$firstName,$lastName,$email,$contact,$passwordHash,$gender);
                mysqli_stmt_execute($stmt);
                echo "<div class='alert alert-success'>You are registered successfully.</div>";
            }else{
                die("Something went wrong");
            }
           }
          

        }
        ?>

        <form action="create_user.php" method="post">
            <div class="form-group">
                <input type="text" class="form-control" name="firstName" placeholder="First Name:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="lastName" placeholder="Last Name:">
            </div>
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="contact" placeholder="contact:">
            </div>
            <div class="form-group">
                <select name="gender" id="gender" class="form-control">
                    
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password:">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="repeat_password" placeholder="Repeat Password:">
            </div>
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Submit" name="submit">
            </div>
        </form>
        <div>
        
      </div>
    </div>
</body>
</html>