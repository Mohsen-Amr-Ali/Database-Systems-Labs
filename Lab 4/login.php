<?php
    require 'db.php';
    session_start();

    header('Content-Type: application/json');

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
        //$password = md5(filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS));
        $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);

        $statement = $mysqli->prepare("SELECT * FROM users WHERE email=?");
        $statement->bind_param("s", $email);
        $statement->execute();

        $result = $statement->get_result();
        $user = $result->fetch_assoc();

        if (!$user){
            echo json_encode(["status" => "error", "message" => "Email doesn't exist"]);
        } else {
            if(!password_verify($password, $user['password'])){
                echo json_encode(["status" => "error", "message" => "Incorrect password"]);
            } else {
                $_SESSION['username'] = $user['name'];
                echo json_encode(["status" => "success", "message" => "Login successful", "redirect" => "home.php"]);
            }
        }
        exit;
    }
?>