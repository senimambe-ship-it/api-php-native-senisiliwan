<?php
namespace Src\Controllers;use Src\Helpers\Response;
class UploadController extends BaseController {
    public function store() {
        // Cegah upload dari JSON, wajib multipart/form-data
        if (($_SERVER['CONTENT_TYPE'] ?? '') && 
            str_contains($_SERVER['CONTENT_TYPE'], 'application/json')) {
            return $this->error(415, 'Use multipart/form-data for upload');
        }
        // Pastikan file tersedia
        if (empty($_FILES['file'])) return $this->error(422, 'file is required');
        $f = $_FILES['file'];
        if ($f['error'] !== UPLOAD_ERR_OK) return $this->error(400, 'Upload error');
        if ($f['size']>2*1024*1024) return $this->error(422, 'Max 2MB');
        // Validasi MIME type
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($f['tmp_name']);
        $allowed = [
            'image/png'  => 'png',
            'image/jpeg' => 'jpg',
            'application/pdf' => 'pdf' ];
        if (!isset($allowed[$mime])) return $this->error(422, 'Invalid mime');
        // Nama file acak dan aman
        $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        $dest = __DIR__ . '/../../../uploads/' . $name;

        // Simpan file
        if (!move_uploaded_file($f['tmp_name'], $dest)) {
            return $this->error(500, 'Save failed');
        }
        // Sukses
        $this->ok(['path' => '/uploads/' . $name], 201);
    }
}