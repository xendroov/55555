<?php
$_title         =  'Favorilerim';
?>
<div class="container">
	<div class="row mt-10 mb-10">
		<div class="col-md-12">
			<ul class="adres_cubugu">
				<li><a href="index.php"><i class="las la-home"></i> Anasayfa</a> <span><i class="las la-angle-right"></i></span></li>
				<li><a href="favorilerim">Favorilerim</a></li>
			</ul>
		</div>
	</div>

	<div class="row mt-20 mb-20">
		<div class="col-md-8">
			<div class="bg2 border sepet_ust">
				<div class="row p10 bg3 hidden-xs">
					<div class="col-md-8">Ürün</div>
					<div class="col-md-3">Birim Fiyat</div>
					<div class="col-md-1">Sil</div>
				</div>

				<?php
					if(@count($_SESSION['favori']['key']) > 0){

						foreach ($_SESSION['favori']['key'] as $key) {

				          $urunquery = $db->prepare("SELECT * FROM urun where id=:id LIMIT 1");
				          $urun = $urunquery->execute(array(":id"=>$_SESSION['favori']['urun_id'][$key]));
				          $urun = $urunquery->fetch(PDO::FETCH_ASSOC);

				          $urunimg = $db->prepare("SELECT * FROM urun_img where urun_id=:urun_id LIMIT 1");
				          $uimg = $urunimg->execute(array(":urun_id"=>$_SESSION['favori']['urun_id'][$key]));
				          $uimg = $urunimg->fetch(PDO::FETCH_ASSOC);
				?>
				<div class="row border-t p10">
					<div class="col-md-8 col-xs-7">
						<div class="row border-n">
							<div class="col-md-3 col-xs-3">
								<a href="urun/<?php echo $urun['sef']; ?>"><img src="upload/<?php echo $uimg['img']; ?>" class="img-responsive"></a>
							</div>
							<div class="col-md-9 col-xs-9 pt-20">
								<a href="urun/<?php echo $urun['sef']; ?>"><?php echo $urun['baslik']; ?></a>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-xs-3 pt-20 col-xs-6"><b><?php echo fiyat($urun['fiyat']); ?> TL</b></div>
					<div class="col-md-1 col-xs-2 pt-20 col-xs-6"><i class="las la-trash pull-left" data-toggle="tooltip" data-favori-sil="<?php echo $urun['id']; ?>" data-placement="bottom" title="Sil"></i></div>
				</div>
				<?php
						}
					}else{
						echo '<div class="row border-t p10"><td colspan="3"><center><h3>Favorilerinizde ürün bulunmuyor...</h3></center></td></tr>';
					}
				?>
			</div>
		</div>
	</div>
</div>