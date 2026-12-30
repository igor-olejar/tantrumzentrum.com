<?php

$ff = $_GET['ff'];

switch ($ff) {
    case md5('mp3'):
        $zipfile = '../../../tz_lozinka/Tantrum_Zentrum-I_Am_Lost_Utes_Hooters_(320Kbps_MP3).zip';
        break;
    case md5('wav'):
        $zipfile = '../../../tz_lozinka/Tantrum_Zentrum-I_Am_Lost_Utes_Hooters_(16bit_WAV).zip';
        break;
    case md5('flac'):
        $zipfile = '../../../tz_lozinka/Tantrum_Zentrum-I_Am_Lost_Utes_Hooters_(320Kbps_FLAC).zip';
        break;
    default:
        $zipfile = '';
}

if ($zipfile !== '' && file_exists($zipfile)) {
    $file_name = basename($zipfile);
        
    header("Content-Type: application/zip");
    header("Content-Disposition: attachment; filename=$file_name");
    header("Content-Length: " . filesize($zipfile));

    readfile($zipfile);
    exit;
}