<?php
if($_POST){
		

    $islem = $db->prepare("UPDATE email_ayar SET host = ?, email = ?, sifre = ?");
    $islem = $islem->execute(array($_POST['host'],$_POST['email'],$_POST['sifre']));


    if($islem){
        echo b();
    }else{
        echo h();
    }

}

$duzenle = $db->query("SELECT * FROM email_ayar LIMIT 1")->fetch(PDO::FETCH_ASSOC);
?>
<div class="breadcrumb-header justify-content-between">
	<div class="my-auto">
		<div class="d-flex">
			<h4 class="content-title mb-0 my-auto">E-mail Ayarı</h4><span class="text-muted mt-1 tx-13 ml-2 mb-0">/ Ekle - Düzenle</span>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-6">
		<div class="card">
			<div class="card-header pb-0">
				<div class="d-flex justify-content-between">
					<h4 class="card-title mg-b-0">Eklenen Veriler</h4>
				</div>
			</div>
			<div class="card-body">
				<form action="" method="post">
					<div class="form-group row">
						<label class="col-md-4 form-label">Email Host</label>
						<div class="col-md-8">
							<input type="text" class="form-control" name="host" value="<?php echo @$duzenle['host']; ?>" required="">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-md-4 form-label">Email Adres</label>
						<div class="col-md-8">
							<input type="text" class="form-control" name="email" value="<?php echo @$duzenle['email']; ?>" required="">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-md-4 form-label">Email Şifre</label>
						<div class="col-md-8">
							<input type="text" class="form-control" name="sifre" value="<?php echo @$duzenle['sifre']; ?>" required="">
						</div>
					</div>

					<div class="form-group row">
						<div class="col-md-12"><center><button type="submit" class="btn btn-success">Kaydet</button></center></div>
					</div>

				</form>
			</div>
		</div>
	</div>
</div>
