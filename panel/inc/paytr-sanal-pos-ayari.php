<?php
if($_POST){
		

    $islem = $db->prepare("UPDATE paytr_api SET merchant_id = ?, merchant_key = ?, merchant_salt = ?");
    $islem = $islem->execute(array($_POST['merchant_id'],$_POST['merchant_key'],$_POST['merchant_salt']));


    if($islem){
        echo b();
    }else{
        echo h();
    }

}

$duzenle = $db->query("SELECT * FROM paytr_api LIMIT 1")->fetch(PDO::FETCH_ASSOC);
?>
<div class="breadcrumb-header justify-content-between">
	<div class="my-auto">
		<div class="d-flex">
			<h4 class="content-title mb-0 my-auto">Paytr Sanal Pos Ayarı</h4><span class="text-muted mt-1 tx-13 ml-2 mb-0">/ Ekle - Düzenle</span>
		</div>
	</div>
</div>

<div class="alert alert-primary" role="alert" style="-khtml-user-select:none;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;-o-user-select:none;user-select:none;unselectable:on; background: linear-gradient(to right, #f76c2f 20%, #f66b2e 20%, #efa661 100%) !important; color: white;font-size: 20px;border-radius: 7px;font-weight: 700;">
<center>
<a style="color: white;" href="https://www.paytr.com/uye-isyeri-olun/ccd0cedda5d577b2cc76c5627cf34f8a10b926a96b3700f2d88c51329933ecb7?Storex" target="_blank">PayTR İle 2 Saatte Sanal Pos'unuz Hazır! Ön Başvuru Yap</a>
</center></div>

<div class="row">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Api Bilgileri</h4>
			</div>
			<div class="card-body">
				<form action="" method="post">
					<div class="form-group row">
						<label class="col-md-4 form-label">merchant_id	</label>
						<div class="col-md-8">
							<input type="text" class="form-control" name="merchant_id" value="<?php echo @$duzenle['merchant_id']; ?>" required="">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-md-4 form-label">merchant_key</label>
						<div class="col-md-8">
							<input type="text" class="form-control" name="merchant_key" value="<?php echo @$duzenle['merchant_key']; ?>" required="">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-md-4 form-label">merchant_salt</label>
						<div class="col-md-8">
							<input type="text" class="form-control" name="merchant_salt" value="<?php echo @$duzenle['merchant_salt']; ?>" required="">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-md-4 form-label"><b>Bildirim Url:</b></label>
						<div class="col-md-8"><?php echo $site; ?>paytr-bildirim.php</div>
					</div>

					<div class="form-group row">
						<div class="col-md-12"><center><button type="submit" class="btn btn-success">Değişiklikleri Kaydet</button></center></div>
					</div>

				</form>
			</div>
		</div>
	</div>
</div>
