<?php
    $name=$_post['fullname'];
    $name=$_post['email'];
    $name=$_post['message'];

    $conn = new mysqli('localhost','root','','login_register');
    if($conn->connect_error){
        echo"$conn->connect_error";
        die("connection Failed:".$conn->connect_error); 
    }else{
        $stmt=$conn->prepare("insert into contact_form(fullname,email,message)values(?,?,?)");
        $stmt->bind_param("sss",$fullname,$email,$message);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
    ?>