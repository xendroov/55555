<?php
$_title         =  'İletişim';
?>
<div class="container">
	<div class="row mt-10 mb-10">
		<div class="col-md-12">
			<ul class="adres_cubugu">
				<li><a href="index.php"><i class="las la-home"></i> Anasayfa</a> <span><i class="las la-angle-right"></i></span></li>
				<li><a href="iletisim">İletişim</a></li>
			</ul>
		</div>
	</div>

	<div class="col-md-12 mb-20"><div class="vitrin_baslik"><span class="bg2">İletişim</span></div></div>
	<div class="row mt-20 mb-20">
		<div class="col-md-4">
			<div class="bg2">
				<div class="destek">
	              <div><i class="las la-headset"></i></div>
	              <div>
	                <span>Çağrı Merkezi</span>
	                <a href="tel:<?php echo $cek['telefon']; ?>" title="İletişim: <?php echo $cek['telefon']; ?>" alt="<?php echo $cek['telefon']; ?>"><?php echo $cek['telefon']; ?></a>
	              </div>
	            </div>
	            <div class="adres-email">
	              <div><span>Adres: </span><span><?php echo $cek['adres']; ?></span></div>
	              <div><span>Email: </span><span><?php echo $cek['email']; ?></span></div>
	            </div>
	            <ul class="footer_sosyal mt-20">
	              <li><a href="https://api.whatsapp.com/send?phone=9<?php echo $cek['whatsapp']; ?>&amp;text=Merhaba, yardım almak istiyorum." title="whatsapp"><i class="lab la-whatsapp"></i></a></li>
	              <?php if(!empty($cek['facebook'])){ echo '<li><a href="'.$cek['facebook'].'" title="facebook"><i class="lab la-facebook"></i></a></li>'; } ?>
	              <?php if(!empty($cek['youtube'])){ echo '<li><a href="'.$cek['youtube'].'" title="youtube"><i class="lab la-youtube"></i></a></li>'; } ?>
	              <?php if(!empty($cek['twitter'])){ echo '<li><a href="'.$cek['twitter'].'" title="twitter"><i class="lab la-twitter"></i></a></li>'; } ?>
	              <?php if(!empty($cek['instagram'])){ echo '<li><a href="'.$cek['instagram'].'" title="instagram"><i class="lab la-instagram"></i></a></li>'; } ?>
	            </ul>
			</div>
		</div>
		<div class="col-md-8">
			<?php echo $cek['google_harita_kodu']; ?>
		</div>
	</div>
</div>