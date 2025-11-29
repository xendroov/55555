<?php
$_title         =  'Sipariş Takibi';
?>
<div class="container">
	<div class="row mt-10 mb-10">
		<div class="col-md-12">
			<ul class="adres_cubugu">
				<li><a href="index.php"><i class="las la-home"></i> Anasayfa</a> <span><i class="las la-angle-right"></i></span></li>
				<li><a href="siparis-takibi">Sipariş Takibi</a></li>
			</ul>
		</div>
	</div>
	<div class="row mt-20 mb-20">
		<div class="col-md-5">
			<div class="bg2 border p20">
				<?php
					if($_POST){
						$query = $db->prepare("SELECT * FROM siparis where id=:id LIMIT 1");
		                $s = $query->execute(array(":id"=>$_POST['no']));
		                $s = $query->fetch(PDO::FETCH_ASSOC);

		                if($s){
		                   echo '<div class="basari">Sipariş Durumunuz: '.$siparis_durum[$s['durum']].'</div>';
		                }else{
		                    echo '<div class="hata">Sipariş bulunamadı.</div>';
		                }
					}
				?>
				<h2>Sipariş Numaranızı Yazın</h2>
				<form action="" method="post">
					<div class="row mt-20">
						<div class="col-md-12">
							<input type="number" name="no" class="form-control" placeholder="Sipariş Numaranız" required="">
						</div>
					</div>
			       	<div class="row mt-10">
						<div class="col-md-12"><button type="submit" class="btn btn-success" style="width: 100%;font-size: 20px">Kontrol Et</button></div>
			       	</div>
				</form>
			</div>
		</div>
	</div>
</div>