<?php

$query = $db->prepare("SELECT * FROM blog where sef=:sef LIMIT 1");
$icsayfa = $query->execute(array(":sef"=>$_GET['sef']));
$icsayfa = $query->fetch(PDO::FETCH_ASSOC);

if(!$icsayfa){
  echo '<meta http-equiv="refresh" content="0;URL=index.php">';
}


$_title         =  $icsayfa['baslik'];
$_description   =  $icsayfa['kisa_aciklama'];


?>
<div class="container">
	<div class="row mt-10 mb-10">
		<div class="col-md-12">
			<ul class="adres_cubugu">
				<li><a href="index.php"><i class="las la-home"></i> Anasayfa</a> <span><i class="las la-angle-right"></i></span></li>
				<li><a href="blog/<?php echo $icsayfa['sef']; ?>"><?php echo $icsayfa['baslik']; ?></a></li>
			</ul>
		</div>
	</div>
	<div class="row mt-20 mb-20">
		<div class="col-md-12 pb-20">
			<div class="bg-1 p20 border" style="float: left;width: 100%">
				<h2><?php echo $icsayfa['baslik']; ?></h2>
				<img src="upload/<?php echo $icsayfa['img']; ?>" style="float: left;width: 25%;border: 1px solid #ddd;background: #fff;padding: 10px;">
				<div style="float: left;width: 100%;margin-top: 20px"><?php echo $icsayfa['aciklama']; ?></div>
			</div>
		</div>
	</div>
</div>