<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <style>
        /* Style for the background image */
        body {
            background-image: url('en.jpg'); /* Replace with your image URL */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: Arial, sans-serif;
        }

        /* Style for the form */
        .form-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: rgba(249, 249, 249, 0.9); /* Slightly transparent background */
        }

        /* Style for form elements */
        .form-container label {
            display: block;
            margin-bottom: 5px;
        }

        .form-container input[type="text"],
        .form-container input[type="email"],
        .form-container textarea,
        .form-container select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box; /* Ensure padding and border are included in width */
        }

        .form-container button[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Style for the message paragraph */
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

<div class="form-container">
    <h2>Admission Enquiry Form</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="name" required>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" required>

        <label for="address">Address:</label>
        <textarea id="address" name="address" required></textarea>

        <label for="course">Select Course:</label>
        <select id="course" name="course" required>
            <option value="">-- Please Select --</option>
            <option value="Computer Science">Computer Science</option>
            <option value="electric Engineering">Electric Engineering</option>
            <option value="civil Engineering">Civil Engineering</option>
            <option value="Macnical Engineering">Macnical Engineering</option>
            <option value="Master computer sience">Master Computer Science</option>
            <option value="Master Electrical Engineering">Master Electrical Engineering</option>
            <option value="Master civil Engineering">Master Civil Engineering</option>
            <option value="Master Machnical Engineering">Master Machnical Engineering</option>
            <!-- Add more options as needed -->
        </select>

        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $address = $_POST["address"];
        $course = $_POST["course"];

        // Define your email address and subject
        $to = "sandhyaharshitha777@gmail.com";
        $subject = "Admission Enquiry";

        // Compose the email message
        $message_body = "Name: $name\n";
        $message_body .= "Email: $email\n";
        $message_body .= "Phone: $phone\n";
        $message_body .= "Address: $address\n";
        $message_body .= "Course: $course\n";

        // Set additional headers
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";

        // Send the email
        $success = mail($to, $subject, $message_body, $headers);

        if ($success) {
            echo '<div class="message"><p class="success">Thank you for your message. We\'ll get back to you soon.</p></div>';
        } else {
            echo '<div class="message"><p class="error">Sorry, something went wrong and we couldn\'t send your message.</p></div>';
        }
    }
    ?>
</div>

</body>
</html>
