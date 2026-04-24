<?php
// Module 3: Fundamentals of RESTful API Design
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

// Standard REST Convention for a GET request
if ($method === 'GET') {
    echo json_encode([
        "status" => 200,
        "message" => "Welcome to the Fullstack Intro API",
        "details" => "This backend handles CRUD operations as defined in REST principles.",
        "principles_followed" => [
            "Client-Server Architecture",
            "Statelessness",
            "Uniform Interface"
        ]
    ]);
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
}
?>