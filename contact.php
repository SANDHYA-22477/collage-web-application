<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programs</title>
    <link rel="stylesheet" type="text/css" href="home.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        /* Styles for the main container and form */
        main {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            position: relative;
        }

        img {
    width: 400px;
    height: auto; /* Assuming you want the image to cover the full height of the viewport */
    float: left;
    margin-right: 800px;
}

        

        .form-container {
            width: 400px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
        }

        .form-container label {
            display: block;
            margin-bottom: 10px;
        }

        .form-container input[type="text"],
        .form-container input[type="email"],
        .form-container textarea {
            width: calc(100% - 16px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .form-container button[type="submit"] {
            width: calc(100% - 16px);
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .message {
            margin-top: 20px;
        }

        .message p {
            padding: 10px;
            border-radius: 5px;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <?php include 'admin/database.php'; ?>
    
    <?php 
    $query = "SELECT * FROM contact_banner";
    $query_res = mysqli_query($conn, $query);

    if ($query_res) { // Corrected this line
        if (mysqli_num_rows($query_res) > 0) {
            while ($row = mysqli_fetch_assoc($query_res)) {
                $imageData = base64_encode($row['image']); // Corrected this line
                $imageFormat = 'jpeg';
            }
        }
    }
?>
    <style>
        body {
            background-image: url('data:image/<?php echo $imageFormat; ?>;base64,<?php echo $imageData; ?>'); /* Add the path to your background image */
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center center;
        }
        .container {
            background-color: rgb(255 255 255 / 44%); /* Transparent white background for the container */
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 500px
        }
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 4px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
 <main> 
    <div class="form-container">
        <h2>Contact Us</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" required>

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>
</main>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["fullname"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    // Email sending logic
    $to = "sandhyaharshitha777@gmail.com";
    $message_body = "Full Name: $name\n";
    $message_body .= "Email: $email\n";
    $message_body .= "Message:\n$message";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    $success = mail($to, "Contact Form Submission", $message_body, $headers);

    // Database insertion logic
    require_once "admin/database.php";

    $sql = "INSERT INTO contact_form (fullname, email, message) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "<div class='message success'>Thank you for your message. We'll get back to you soon.</div>";
        } else {
            echo "<div class='message error'>Sorry, something went wrong and we couldn't save your message.</div>";
        }

        $stmt->close();
    } else {
        echo "<div class='message error'>Sorry, something went wrong and we couldn't save your message.</div>";
    }

    $conn->close();
}
?>

</body>
</html>



    <?php include 'footer.php'; ?>
</body>
</html>
