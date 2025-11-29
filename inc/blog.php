<?php



$_title         =  'Blog';


?>
<div class="container">
	<div class="row mt-10 mb-10">
		<div class="col-md-12">
			<ul class="adres_cubugu">
				<li><a href="index.php"><i class="las la-home"></i> Anasayfa</a> <span><i class="las la-angle-right"></i></span></li>
				<li><a href="blog">Blog</a></li>
			</ul>
		</div>
	</div>
	<div class="row mt-20 mb-20">
		<?php
          $query = $db->query("SELECT * FROM blog", PDO::FETCH_ASSOC);
          if($query->rowCount()){
              foreach($query as $row){
          ?>
          <div class="col-md-3 mb-15 col-xs-6">
          	<div class="bg3 p10 border">
            <a href="blog/<?php echo $row['sef']; ?>" title="<?php echo $row['baslik']; ?>" class="">
              <img src="upload/<?php echo $row['img']; ?>" alt="<?php echo $row['baslik']; ?>" class="img-responsive">
              <b style="float: left;width: 100%;margin-top: 15px"><?php echo $row['baslik']; ?></b>
            </a>
          	</div>
          </div>
         <?php 
         	}
         }
         ?>
	</div>
</div>