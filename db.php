<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "ollama_chatbot";

    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die("Database connection failed: . $conn->connect_error");
    }
?> 