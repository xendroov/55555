<?php
if(!$_POST){
    die('<meta http-equiv="refresh" content="0;URL=index.php">');
}

$_title         =  $_POST['ara'];

?>
<div class="container">
	<div class="row mt-10 mb-20">
		<div class="col-md-12">
			<ul class="adres_cubugu">
				<li><a href="index.php"><i class="las la-home"></i> Anasayfa</a> <span><i class="las la-angle-right"></i></span></li>
				<li><a href=""><?php echo $_POST['ara']; ?></a></li>
			</ul>
		</div>
	</div>

	<div class="col-md-12 urunler_dis">
		<div class="row">
		  <?php
	      $query = $db->query("SELECT
urun.baslik,
urun.id,
urun.sef,
urun.eski_fiyat,
urun.fiyat,
urun_img.img
FROM
urun
INNER JOIN urun_img ON urun.id = urun_img.urun_id
WHERE
urun.baslik LIKE '%{$_POST['ara']}%'
GROUP BY
urun_img.urun_id

							", PDO::FETCH_ASSOC);
	      if($query->rowCount()){
	        foreach( $query as $row ){
	      ?>
          <div class="col-md-3 col-xs-6">
            <div class="urun mb-15">
                <div class="kontrol">
                  <span data-toggle="tooltip" data-placement="bottom" title="Sepete Ekle"><a href="urun/<?php echo $row['sef']; ?>" title="<?php echo $row['baslik']; ?>"><i class="las la-shopping-cart"></i></a></span>
                  <span data-toggle="tooltip" data-placement="bottom" title="Favorilerime Ekle" data-favori-ekle="<?php echo $row['id']; ?>"><i class="las la-heart"></i></span>
                </div>
                <a href="urun/<?php echo $row['sef']; ?>" title="<?php echo $row['baslik']; ?>"><img src="upload/<?php echo $row['img']; ?>" alt="<?php echo $row['baslik']; ?>" title="<?php echo $row['baslik']; ?>"></a>
                <a href="urun/<?php echo $row['sef']; ?>" class="link"><?php echo $row['baslik']; ?></a>
                <div class="fiyat">
                  <?php if(!empty($row['eski_fiyat'])){ ?>
                    <div class="eski">
                      <span><?php echo fiyat($row['eski_fiyat']); ?> TL</span>
                      <span>%<?php echo ceil((($row['eski_fiyat'] - $row['fiyat']) / $row['eski_fiyat']) * 100);  ?></span>
                    </div>
                  <?php } ?>
                      <span class="guncel"><?php echo fiyat($row['fiyat']); ?> TL</span>
                </div>
              </div>
          </div>
          <?php } }else{ echo '<center><h3>Ürün bulunamadı...</h3></center>'; } ?>
		</div>
	</div>
</div>
<style type="text/css">
.urunler_dis .col-md-3:nth-child(4n+1){clear: left;}
</style>