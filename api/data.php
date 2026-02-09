<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$dataFile = __DIR__ . '/../data/rawatan.json';

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    $deleteId = $input['id'] ?? '';

    if ($deleteId === '') {
        http_response_code(400);
        echo json_encode(['error' => 'ID diperlukan untuk padam rekod.']);
        exit;
    }

    if (!file_exists($dataFile)) {
        http_response_code(404);
        echo json_encode(['error' => 'Tiada data ditemui.']);
        exit;
    }

    $data = json_decode(file_get_contents($dataFile), true) ?? [];
    $found = false;

    $data = array_values(array_filter($data, function ($record) use ($deleteId, &$found) {
        if ($record['id'] === $deleteId) {
            $found = true;
            return false;
        }
        return true;
    }));

    if (!$found) {
        http_response_code(404);
        echo json_encode(['error' => 'Rekod tidak ditemui.']);
        exit;
    }

    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode(['success' => true, 'message' => 'Rekod berjaya dipadam.']);
    exit;
}

// Handle GET request - return all data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!file_exists($dataFile)) {
        echo json_encode([]);
        exit;
    }

    $data = json_decode(file_get_contents($dataFile), true) ?? [];
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Kaedah tidak dibenarkan.']);
