<?php
// backend/get_data.php

// Percorso assoluto a python3 (modifica se diverso sul tuo sistema)
$python = '/usr/bin/python3';

// Percorso assoluto allo script Python
$script = __DIR__ . '/logica_raccolta.py';

// Comando: chiediamo esplicitamente la modalità "countries"
$cmd = escapeshellcmd($python) . ' ' . escapeshellarg($script) . ' countries 2>&1';

// Esegui e cattura output e stderr
$output = shell_exec($cmd);

// Proviamo a decodificare JSON
$countries = json_decode($output, true);

if (!is_array($countries)) {
    // errore: logghiamo/forniamo fallback minimale per evitare warning nella view
    error_log("get_data.php: JSON decode failed. Output from Python: " . $output);
    $countries = [
        "IT" => "Italia",
        "FR" => "Francia"
    ];
}
