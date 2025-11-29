<?php
$_title         =  'Banka Hesaplarımız';
?>
<div class="container">
	<div class="row mt-10 mb-10">
		<div class="col-md-12">
			<ul class="adres_cubugu">
				<li><a href="index.php"><i class="las la-home"></i> Anasayfa</a> <span><i class="las la-angle-right"></i></span></li>
				<li><a href="banka-hesaplarimiz">Banka Hesaplarımız</a></li>
			</ul>
		</div>
	</div>
	<div class="row mt-20 mb-20">
		<?php
	      $query = $db->query("SELECT * FROM banka_hesaplari", PDO::FETCH_ASSOC);
	      if($query->rowCount()){
	        foreach($query as $row){
	        	echo '
				<div class="col-md-4">
					<div class="bg2 border p20">
						<div><img src="upload/'.$row['img'].'" class="img-responsive"></div>
						<div><b>'.$row['baslik'].'</b></div>
						<div><b>'.$row['aciklama'].'</b></div>
					</div>
				</div>';
			}
		  }else{
		  	echo '<div class="col-md-12"><div class="border bg2"><center><h3>Hesap bilgileri bulunmuyor.</h3></center></div></div>';
		  }
		?>
	</div>
</div>