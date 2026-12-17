<?php
function save_upload(string $field, string $type): ?string {
    $rules = [
        'foto'=>['folder'=>'foto','max'=>2*1024*1024,'mime'=>['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp']],
        'berkas'=>['folder'=>'berkas','max'=>5*1024*1024,'mime'=>['application/pdf'=>'pdf']],
        'berita'=>['folder'=>'berita','max'=>3*1024*1024,'mime'=>['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp']]
    ];
    if (!isset($rules[$type])) throw new RuntimeException('Jenis upload tidak valid.');
    if (!isset($_FILES[$field]) || $_FILES[$field]['error']===UPLOAD_ERR_NO_FILE) return null;
    $f=$_FILES[$field];
    if ($f['error']!==UPLOAD_ERR_OK || $f['size']<=0 || $f['size']>$rules[$type]['max'])
        throw new RuntimeException('Upload gagal atau ukuran file melebihi batas.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($rules[$type]['mime'][$mime])) throw new RuntimeException('Format file tidak diizinkan.');
    $dir=__DIR__.'/../uploads/'.$rules[$type]['folder'];
    if (!is_dir($dir) && !mkdir($dir,0755,true) && !is_dir($dir)) throw new RuntimeException('Folder upload tidak tersedia.');
    $name=bin2hex(random_bytes(16)).'.'.$rules[$type]['mime'][$mime];
    if (!move_uploaded_file($f['tmp_name'],$dir.'/'.$name)) throw new RuntimeException('Gagal menyimpan file.');
    return $name;
}
function delete_upload(?string $name,string $type): void {
    $folders=['foto'=>'foto','berkas'=>'berkas','berita'=>'berita'];
    if (!$name || !isset($folders[$type]) || basename($name)!==$name) return;
    $p=__DIR__.'/../uploads/'.$folders[$type].'/'.$name;
    if (is_file($p)) unlink($p);
}
