<?php
session_start();
include 'database.php';
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Username = $_POST['username'];
    $Password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username=? AND password=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $Username, $Password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['username'] = $Username;
        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="fonts/css/all.css">
    <title>Admin Login</title>
    <style>
        * {
            padding: 0;
            margin: 0;
        }
        .admin_header {
            position: relative;
        }
        .header-right {
            width: 100%;
            background: #F8F8F8;
            box-shadow: 1px 1px 18px grey;
        }
        .login-panel {
            margin: auto;
            width: 30%;
            border-radius: 5px;
            border: 1px solid #80808042;
            padding: 15px;
            background: #F5F5F5;
        }
        .login-panel h2 {
            width: 100%;
            text-align: center;
            margin-bottom: 5%;
        }
        .login-panel button, input {
            display: block;
            margin: 0 auto;
            margin-bottom: 3%;
        }
        .login-panel button {
            text-align: center;
            background: rgb(255, 51, 0);
            color: white;
            padding: 1% 2%;
            font-size: 110%;
            border-radius: 5px;
            border: 0px;
        }
        .login-panel input {
            border-radius: 5px;
            width: 60%;
            padding: 10px;
            background: white;
            border: 2px solid #ccc;
            box-shadow: 1px 1px 2px #ccc;
        }
        .message {
            text-align: center;
            color: red;
        }
    </style>
</head>
<body>
<div style="clear:both"></div>
<div class="container" style="margin-top:5%">
    <div class="row">
        <div class="col-md-12">
            <div class="login-panel">
                <h2>Admin</h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <input type="text" name="username" id="username" placeholder="Username" onclick="cleardata()" required>
                    <input type="password" name="password" id="password" placeholder="Password" onclick="cleardata()" required>
                    <button type="submit" name="submit">Login<i class='fas fa-angle-double-right arrow-right' aria-hidden='true'></i></button>
                    <?php if (isset($error)) { echo "<div class='message'>$error</div>"; } ?>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function cleardata(){
    document.getElementById("username").style.border = "2px solid #ccc";
    document.getElementById("password").style.border = "2px solid #ccc";
    document.querySelector(".message").innerHTML = "";
}
</script>
</body>
</html>
