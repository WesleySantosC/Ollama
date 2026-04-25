<?php

$prompt = "Crie uma descrição para imobiliária moderna";

$ch = curl_init("http://localhost:11434/api/generate");

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode([
        "model" => "llama3",
        "prompt" => $prompt,
        "stream" => false
    ])
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

echo $data["response"];