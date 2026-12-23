<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$project = trim($_POST["project"] ?? "");
$message = trim($_POST["message"] ?? "");

if (!$name || !$email || !$project || !$message) {
    http_response_code(400);
    echo json_encode(["message" => "All fields are required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid email"]);
    exit;
}

if (
    strlen($name) > 100 ||
    strlen($email) > 254 ||
    strlen($project) > 150 ||
    strlen($message) > 5000
) {
    http_response_code(400);
    echo json_encode(["message" => "Message is too long"]);
    exit;
}

$file = __DIR__ . "/messages.json";

$messages = [];

if (file_exists($file)) {
    $messages = json_decode(file_get_contents($file), true) ?? [];
}

$newMessage = [
    "id" => bin2hex(random_bytes(8)),
    "name" => $name,
    "email" => $email,
    "project" => $project,
    "message" => $message,
    "date" => date("Y-m-d H:i:s"),
    "read" => false
];

$messages[] = $newMessage;

if (file_put_contents(
    $file,
    json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
) === false) {
    http_response_code(500);
    echo json_encode(["message" => "Could not save message"]);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "Message received successfully"
]);

?>