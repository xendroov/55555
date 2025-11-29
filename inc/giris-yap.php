<?php

if(isset($_SESSION['kullanici']['login'])){

    die('<meta http-equiv="refresh" content="0;URL=index.php">');

}

$_title         =  'Giriş Yap';

?>
<style type="text/css"> body {background: #fff;} </style>

<div class="container">

	<div class="row mt-20 mb-20">


<div class="col-md-4"> </div>	

		<div class="col-md-4">

			<div class="  p20">

				<?php

					if($_POST){

						if(!empty($_POST['email']) AND !empty($_POST['sifre'])){

							$query = $db->prepare("SELECT * FROM kullanici where email=:email AND sifre=:sifre AND aktif=:aktif LIMIT 1");

			                $giris = $query->execute(array(":email"=>$_POST['email'],":sifre"=>$_POST['sifre'],":aktif"=>1));

			                $giris = $query->fetch(PDO::FETCH_ASSOC);



			                if($giris){

			                    echo '<div class="basari">Başarı ile giriş yaptınız.Yönlendiriliyorsunuz.<meta http-equiv="refresh" content="2;URL=index.php"></div>';

			                    $_SESSION['kullanici']['login'] = 1;

			                    $_SESSION['kullanici']['id'] = $giris['id'];

			                }else{

			                    echo '<div class="hata">Giriş bilgileriniz yanlış veya üyeliğiniz durdurulmuş olabilir.</div>';

			                }

						}

					}

				?>

				<center><h2 style="font-weight: 100">Giriş Yap &nbsp;&nbsp;&nbsp;<b><a href="kayit-ol" style="color:gray;">Üye Ol</a></b></h2></center><br>

				<form action="" method="post">

					<div class="row mt-20">

						<div class="col-md-12">

							<div>E-Posta Adresi</div>

							<input type="email" name="email" class="form-control" placeholder="" value="" required="">

						</div>

					</div>

					<div class="row mt-20">

						<div class="col-md-12">

							<div>Şifre</div>

							<input type="password" name="sifre" class="form-control" placeholder="" value="" required="">

						</div>

					</div>

			       	<div class="row mt-10">

						<div class="col-md-12"><a href="sifremi-unuttum" style="color:black">Şifremi Unuttum</a></div>

			       	</div>

			       	<div class="row mt-10">

						<div class="col-md-12"><button type="submit" class="btn btn-success btn-lg" style="width: 100%;font-size: 20px">GİRİŞ YAP</button></div>

			       	</div>

				</form>

			</div>

		</div>

	</div>

</div>