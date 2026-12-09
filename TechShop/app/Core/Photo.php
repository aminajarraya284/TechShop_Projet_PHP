<?php
class Photo {
 public static function supprimer(string $photo): void {
  if (preg_match('~^uploads/[a-f0-9]{32}\.(jpg|png|webp)$~D',$photo)) {
   $fichier=__DIR__.'/../../public/'.$photo;
   if (is_file($fichier) && !unlink($fichier)) error_log('Nettoyage de photo impossible.');
  }
 }
 public static function recevoir(string $actuelle): string {
  $f=$_FILES['photo'] ?? null;
  if (!$f || $f['error']===UPLOAD_ERR_NO_FILE) return $actuelle;
  if ($f['error']!==UPLOAD_ERR_OK || $f['size']>2*1024*1024) throw new RuntimeException('Photo : taille maximale 2 Mo.');
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
  if (!isset($types[$mime]) || !getimagesize($f['tmp_name'])) throw new RuntimeException('Choisissez une photo JPG, PNG ou WebP valide.');
  $relatif='uploads/'.bin2hex(random_bytes(16)).'.'.$types[$mime];
  if (!move_uploaded_file($f['tmp_name'],__DIR__.'/../../public/'.$relatif)) throw new RuntimeException('Impossible d’enregistrer la photo.');
  return $relatif;
 }
}
