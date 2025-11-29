<?php
unlink('sitemap.xml');
include 'panel/db-ayar.php';
$zaman = time() - 3600;
$sonuc = touch('sitemap.xml',$zaman);
$belge = fopen('sitemap.xml','w+');
$icerik = '<?xml version="1.0" encoding="UTF-8"?>
<urlset
      xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">';
$query = $db->query("SELECT * FROM urun WHERE stok > 0", PDO::FETCH_ASSOC);
if($query->rowCount()){
    foreach($query as $row){
        $icerik .= '<url>
                      <loc>'.$site.'urun/'.$row['sef'].'</loc>
                      <lastmod>2021-03-23T21:10:59+00:00</lastmod>
                      <priority>0.64</priority>
                    </url>';
    }
}
$query = $db->query("SELECT * FROM sayfa", PDO::FETCH_ASSOC);
if($query->rowCount()){
    foreach($query as $row){
        $icerik .= '<url>
                      <loc>'.$site.'sayfa/'.$row['sef'].'</loc>
                      <lastmod>2021-03-23T21:10:59+00:00</lastmod>
                      <priority>0.64</priority>
                    </url>';
    }
}
$query = $db->query("SELECT * FROM kategori", PDO::FETCH_ASSOC);
if($query->rowCount()){
    foreach($query as $row){
        $icerik .= '<url>
                      <loc>'.$site.'kategori/'.$row['sef'].'</loc>
                      <lastmod>2021-03-23T21:10:59+00:00</lastmod>
                      <priority>0.64</priority>
                    </url>';
    }
}
$icerik .= '</urlset>';
fwrite($belge, $icerik);
fclose($belge);
?>