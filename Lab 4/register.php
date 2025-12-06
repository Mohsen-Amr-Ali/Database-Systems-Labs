<?php
    require 'db.php'; 
    session_start();

    header('Content-Type: application/json');

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
        $name = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
        //$password = md5(filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS));
        $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $statement = $mysqli->prepare("SELECT * FROM users WHERE email=?");
        $statement->bind_param("s", $email);
        $statement->execute();

        $result = $statement->get_result();

        if ($result->fetch_assoc()) {
            echo json_encode(["status" => "error", "message" => "Email already exists"]);
        } else {
            $statement = $mysqli->prepare("INSERT INTO users (email, name, password) VALUES (?, ?, ?)");
            $statement->bind_param("sss", $email, $name, $hash);
            $statement->execute();

            $_SESSION['username'] = $name;
            echo json_encode(["status" => "success", "message" => "Registration successful", "redirect" => "home.php"]);

            $statement->close();
            $mysqli->close();
        }
        exit;
    }
?>