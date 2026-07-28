<?php
header('Content-Type: application/json');

// SUDAH DIGANTI KE FOLDER UPLOADS SESUAI SCREENSHOT
$folder = 'uploads/'; 
$files_data = [];

if (is_dir($folder)) {
    if ($dh = opendir($folder)) {
        while (($file = readdir($dh)) !== false) {
            if ($file != "." && $file != ".." && preg_match('/\.(jpg|jpeg|png)$/i', $file)) {
                
                // URL tembak dari Ngrok ke folder uploads
                $url_download = "https://spidery-lesa-eery.ngrok-free.dev/api_presensi/" . $folder . $file;
                
                $files_data[] = [
                    "nama_file" => $file,
                    "url_download" => $url_download
                ];
            }
        }
        closedir($dh);
    }
}

echo json_encode(["status" => "success", "data" => $files_data]);
?>