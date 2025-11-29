<?php
if(isset($_SESSION['kullanici']['login'])){
    die('<meta http-equiv="refresh" content="0;URL=index.php">');
}
$_title         =  'Kayıt Ol';
?>
<style type="text/css"> body {background: #fff;} </style>
<div class="container">
	<div class="row mt-20 mb-20">
		
<div class="col-md-4"> </div>

		<div class="col-md-4">
			<div class="p20">
				<?php
					if($_POST){
						if(!empty($_POST['ad']) AND !empty($_POST['soyad']) AND !empty($_POST['telefon']) AND !empty($_POST['email']) AND !empty($_POST['sifre'])){
							$query = $db->prepare("SELECT * FROM kullanici where email=:email LIMIT 1");
			                $kayit = $query->execute(array(":email"=>$_POST['email']));
			                $kayit = $query->fetch(PDO::FETCH_ASSOC);

			                if($kayit){
			                  echo '<div class="hata">Bu email adresi zaten kullanılıyor.</div>';
			                }else{
			                  $islem = $db->prepare("INSERT INTO kullanici SET ad = ?, soyad = ?, telefon = ?, email = ?, sifre = ?, kayit_tarihi = ?, aktif = ?, tc = ?, adres = ?");
			                  $islem = $islem->execute(array($_POST['ad'],$_POST['soyad'],$_POST['telefon'],$_POST['email'],$_POST['sifre'],$time,1,'',''));
			                  if($islem){
			                      echo '<div class="basari">Başarı ile kayıt oldunuz.Yönlendiriliyorsunuz.<meta http-equiv="refresh" content="2;URL=index.php"></div>';

			                      if($sms_izin['kullanici_kayit'] == 1){
										$mesaj = 'Merhaba '.$_POST['ad'].' başarı ile kayıt oldunuz.';
										sms($mesaj,$_POST['telefon']);
									}

			                      $_SESSION['kullanici']['login'] = 1;
			                      $_SESSION['kullanici']['id'] = $db->lastInsertId();
			                  }else{
			                      echo '<div class="hata">İşlem başarısız.</div>';
			                  }
			                }
						}else{
							echo '<div class="hata">Lütfen tüm alanları doldurun.</div>';
						}
					}
				?>
				
				<center><h2 style="font-weight: 100">Üye Ol &nbsp;&nbsp;&nbsp;<b><a href="giris-yap" style="color:gray;">Giriş Yap</a></b></h2></center><br>
				<form action="" method="post">
					<div class="row mt-20">
						<div class="col-md-6">
							<input type="text" name="ad" class="form-control" placeholder="Ad" required="">
						</div>
						<div class="col-md-6">
							<input type="text" name="soyad" class="form-control" placeholder="Soyad" required="">
						</div>
					</div>
					<div class="row mt-20">
						<div class="col-md-12">
							
							<input type="text" name="telefon" class="form-control" placeholder="Telefon" required="">
						</div>
					</div>
					<div class="row mt-20">
						<div class="col-md-12">
							
							<input type="email" name="email" class="form-control" placeholder="E-Posta Adresi" required="">
						</div>
					</div>
					<div class="row mt-20">
						<div class="col-md-12">
							
							<input type="password" name="sifre" class="form-control" placeholder="Şifre" required="">
						</div>
					</div>
					<div class=" mt-20">
						<div class="checkbox">
				          <label>
				            <input type="checkbox" value="1" required="">
				            <a href="sayfa/uyelik-sozlesmesi" target="_blank" style="color:green">Üyelik Sözleşmesi</a> okudum ve kabul ediyorum.
				          </label>
				        </div>
			       	</div>
			       	<div class=" mt-10">
						<div class="checkbox">
				          <label>
				            <input type="checkbox" value="1" required="">
				            <a href="sayfa/kullanim-kosullari" target="_blank">Kullanım Koşulları</a> okudum ve kabul ediyorum.
				          </label>
				        </div>
			       	</div>
			       	<div class=" mt-10">
						<div class="checkbox">
				          <label>
				            <input type="checkbox" value="1" required="">
				            <a href="sayfa/aydinlatma-ve-riza-metni" target="_blank">Aydınlatma ve Rıza Metni</a> kapsamında elektronik ileti almak istiyorum.
				          </label>
				        </div>
			       	</div>
			       	<div class=" mt-10">
						<div class="col-md-12">Oturum açarak kişisel verileriniz <a href="sayfa/aydinlatma-ve-riza-metni" target="_blank">Aydınlatma ve Rıza Metni</a>, kapsamında işlenmektedir. Üye Ol butonuna basarak <a href="sayfa/gizlilik-politikasi" target="_blank">Gizlilik ve Çerez Politikası</a>’nı okuduğunuzu ve kabul ettiğinizi onaylıyorsunuz.<br><br></div>
			       	</div>
			       	<div class="row mt-10">
						<div class="col-md-12"><button type="submit" class="btn btn-success btn-lg" style="width: 100%;font-size: 20px">ÜYE OL</button></div>
			       	</div>
				</form>
			</div>
		</div>
	</div>
</div>