<?php
$site = 'https://cicek.genchost.com/';
//upload dosya yolu
$targetFolder = '/upload/';
try {
     $db = new PDO("mysql:host=localhost;dbname=genchost_cicek;charset=utf8", "genchost_cicek","saraylar32");
} catch ( PDOException $e ){
     print $e->getMessage();
}
error_reporting(0);
include 'compress.php';
?>