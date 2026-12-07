<?php
session_start();

$data = json_decode(file_get_contents('php://input'), true);
if(!isset($data['filename']) || !isset($data['data'])){
    http_response_code(400);
    exit();
}

$filename = basename($data['filename']);
// Validate filename format
if(!preg_match('/^invoice_TS\d+\.pdf$/', $filename)){
    http_response_code(400);
    exit();
}

// Strip the data URI prefix
$pdf_data = $data['data'];
$pdf_data = preg_replace('/^data:application\/pdf;base64,/', '', $pdf_data);
$pdf_data = base64_decode($pdf_data);

file_put_contents(__DIR__ . '/invoices/' . $filename, $pdf_data);
http_response_code(200);
