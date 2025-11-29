<?php
$_title         =  'Alışveriş Sonuç';
?>
<div class="container">
	<div class="row mt-10 mb-10">
		<div class="col-md-12">
			<ul class="adres_cubugu">
				<li><a href="index.php"><i class="las la-home"></i> Anasayfa</a> <span><i class="las la-angle-right"></i></span></li>
				<li><a href="">Alışveriş Sonuç</a></li>
			</ul>
		</div>
	</div>
	<div class="row mt-20 mb-20">
		<?php
            if($_POST){


              $siparis_key = $_POST['platform_order_id'];

              $query = $db->prepare("SELECT * FROM siparis where siparis_key=:siparis_key LIMIT 1");
              $gel = $query->execute(array(":siparis_key"=>$siparis_key));
              $gel = $query->fetch(PDO::FETCH_ASSOC);

              if($gel AND $_POST['status'] == 'success'){
                
                $islem = $db->prepare("UPDATE siparis SET kredi_karti_odendi = ? WHERE id = ?");
                $islem = $islem->execute(array(1,$gel['id']));

                echo '<center><img src="assets/images/basari.png" style="width:150px"><br><br>
                <div style="padding-bottom: 20px;font-size: 18px;color: #229f38;"><b>Siparişiniz başarı ile oluşturuldu.</b></div></li>
                <div style="padding-bottom: 20px;font-size: 18px;"><b>Sipariş özetiniz email adresinize gönderilmiştir.</b></div></center>';

              }else{
                echo '<center><img src="assets/images/hata.png" style="width:150px"><br><br><span style="font-size:25px;color:red;font-weight:bold">Bir hata oluştu.</span></center>';
              }


            }else{
              echo '<center><img src="assets/images/hata.png" style="width:150px"><br><br><span style="font-size:25px;color:red;font-weight:bold">Bir hata oluştu.</span></center>';
            }
        ?>
	</div>
</div>