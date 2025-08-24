
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="C:\xampp\desktop\htdocs\website\js\style.css">



    <style>
        body {
    font-family: Arial, sans-serif;
    /* margin: 2rem; */
    margin-top: 2.6rem;
    padding: 0;
    background: url('../images/banner-slide/top-banner.jpg');
    /*background: linear-gradient(to right, #4b6cb7, #182848);
    /* border: 3px solid gray; */
    shape-rendering: 20px;



    body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: #e3e3e3;
    /* background: linear-gradient(to right, #4b6cb7, #182848);*/
    background: url('C:/xampp/desktop/htdocs/webalizer/Banner-1.jpg');
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: gradient 15s ease infinite;
}

@keyframes gradient {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

main {
    flex: 1;
}


form {
    background-color: #fff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    /* align-items: center; */
    width: 400px;
    margin-bottom: 20px;
}

h2 {
    text-align: center;
    font-size: 24px;
    margin-bottom: 20px;
}

label {
    font-size: 18px;
    margin-bottom: 10px;
}


input[type="submit"]:hover {
    background-color: #3e8e41;
}

.toggle {
    margin-top: 20px;
    text-align: center;
    font-size: 16px;
    display: flex;
    justify-content: center;
}

.toggle a {
    color: blue;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s ease;
}
form label {
    display: block;
    margin-bottom: 10px;
}

form input[type="text"],
form input[type="email"],
form input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid gray;
    border-radius: 5px;
    font-size: 16px;
}

form input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: blue;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}

form input[type="submit"]:hover {
    background-color: darkblue;
}



/* For screens smaller than 576px */

@media (max-width: 575.98px) {
    /* Your CSS rules for extra small screens go here */
    .container {
        background-color: green;
    }
}


/* For screens between 576px and 767.98px */

@media (min-width: 576px) and (max-width: 767.98px) {
    /* Your CSS rules for small screens go here */
    .container {
        background-color: green;
    }
}
}
    </style>
</head>
<body>
    <div class="container">
        <?php
        if (isset($_POST["login"])) {
           $email = $_POST["email"];
           $password = $_POST["password"];
            require_once "database.php";
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            if ($user) {
                if (password_verify($password, $user["password"])) {
                    $_SESSION["user"] = "yes";
                    header("Location: loginsuccess.php"); 
                    die();
                }else{
                    echo "<div class='alert alert-danger'>Password does not match</div>";
                }
            }else{
                echo "<div class='alert alert-danger'>Email does not match</div>";
            }
        }
        ?>
      <form action="login.php" method="post">
        
        <div class="form-group">
            <input type="email" placeholder="Enter Email:" name="email" class="form-control">
        </div>
        <div class="form-group">
            <input type="password" placeholder="Enter Password:" name="password" class="form-control">
        </div>
        <div class="form-btn">
            <input type="submit" value="Login" name="login" class="btn btn-primary" >
        </div>
      </form>
     <div><p>Not registered yet <a href="registration.php">Register Here</a></p></div>
    </div>
</body>
</html>