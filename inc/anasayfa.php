<div class="modal fade" id="hikaye-popup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="width: fit-content;">
    <div class="modal-content">
      <div id="saniye" style="width: 0px;height: 10px;background: #f12870;float: left;"></div>
      <div class="modal-body" style="padding: 0px">
        <div class="row">
          <div class="col-md-12" id="icerik"></div>
        </div>
      </div>
    </div>
  </div>
</div>



<div class="container-fluid bg-3 pt-15 pb-15">
  <div class="row">
    <div class="container">





      <?php
      $query = $db->query("SELECT * FROM hikaye ORDER BY id DESC", PDO::FETCH_ASSOC);
      if($query->rowCount()){
      ?>
      <div class="row">
        <div class="col-md-12">
          <div id="hikaye" class="owl-carousel">
            <?php
                  foreach($query as $row){
                    echo '<div class="item"><a href="javascript:void(0)" data-buyuk-img="'.$row['buyuk_img'].'" data-link="'.$row['link'].'"><img style="width: 70px;" src="upload/'.$row['kucuk_img'].'"><span style="font-weight: 600; font-size: 11px;">'.$row['baslik'].'</span></a></div>';
                  }
              ?>
          </div>
        </div>
      </div>
      <?php } ?>






         <?php
      $query = $db->query("SELECT * FROM hikaye ORDER BY id DESC", PDO::FETCH_ASSOC);
      if($query->rowCount()){
      ?>
      <div class="row">
        <div class="col-md-12">
          <div id="hikaye" class="owl-carousel">
            <?php
                  foreach($query as $row){
                    echo '<div class="item"><a href="javascript:void(0)" data-buyuk-img="'.$row['buyuk_img'].'" data-link="'.$row['link'].'"><img style="width: 70px;" src="upload/'.$row['kucuk_img'].'"><span style="font-weight: 600; font-size: 11px;">'.$row['baslik'].'</span></a></div>';
                  }
              ?>
          </div>
        </div>
      </div>
      <?php } ?>






      <div class="row mt-20">





        <div class="col-md-6">
          <div >
            <?php
              $query = $db->query("SELECT * FROM slider ORDER BY sira ASC", PDO::FETCH_ASSOC);
              if($query->rowCount()){
                foreach($query as $row){
            ?>
              <div class="item"><a href="<?php echo $row['link']; ?>"><img style="border-radius:10px 10px 10px 10px;" src="upload/<?php echo $row['img']; ?>" class="img-responsive">


</a></div><br>




            <?php } } ?>

          </div>
        </div>





        <div class="col-md-6">
        
        

     <?php
          $query = $db->query("SELECT * FROM kampanya WHERE alt_ust = 0 ORDER BY sira ASC", PDO::FETCH_ASSOC);
          if($query->rowCount()){
            foreach($query as $row){
              echo '<div class=""><a href="'.$row['link'].'"><img style="border-radius: 10px;" class="img-responsive" alt="" src="upload/'.$row['img'].'"></a></div><br>';
            }
          }
        ?>





 




        </div>
      </div>









      <?php
        $query = $db->query("SELECT * FROM kampanya WHERE alt_ust = 1 ORDER BY sira ASC", PDO::FETCH_ASSOC);
        if($query->rowCount()){
          echo '<div class="row mt-20 mb-20 kampanyalar">
                  ';
          foreach($query as $row){
            echo '<div class="col-md-4 col-xs-3 mb-20"><a href="'.$row['link'].'"><img style="border-radius:10px 10px 10px 10px;" class="img-responsive no-border" alt="" src="upload/'.$row['img'].'">

</a></div>

            ';
          }
          echo '</div>';
        }
      ?>









   
    </div>
  </div>
</div>

<div class="container-fluid bg-5">
  <div class="row">
    <div class="container">


      <?php
      $query = $db->query("SELECT * FROM vitrin ORDER BY sira ASC", PDO::FETCH_ASSOC);
      if($query->rowCount()){
        foreach($query as $row1){
      ?>
      <div class="row mb-20">
        <div class="col-md-12">
          <div class="vitrin_baslik"><span class="bg-4"><?php echo $row1['baslik']; ?></span></div>
        </div>
        <?php if(!empty($row1['img'])){ ?>
        <div class="col-md-3 kampanyalar">
          <a href="<?php echo $row1['link']; ?>"><img src="upload/<?php echo $row1['img']; ?>" class="img-responsive"></a>
        </div>
        <?php } ?>
        <div class="col-md-<?php if(!empty($row1['img'])){ echo '9'; }else{ echo '12'; } ?>">
          <div class="vitrin<?php if(!empty($row1['img'])){ echo '2'; }else{ echo '1'; } ?> owl-carousel">
            <?php 
              $query = $db->query("SELECT
              urun.id,
              urun.baslik,
              urun.sef,
              urun.eski_fiyat,
              urun.fiyat,
              urun_img.img
              FROM
              vitrin_urun
              INNER JOIN urun ON vitrin_urun.urun_id = urun.id
              INNER JOIN urun_img ON urun.id = urun_img.urun_id 
              WHERE
              vitrin_urun.vitrin_id = '{$row1['id']}'
              GROUP BY
              urun_img.urun_id
              ORDER BY
              vitrin_urun.sira ASC
                  ", PDO::FETCH_ASSOC);
              if($query->rowCount()){
                foreach($query as $row){
              ?>
              <div class="item">
                <div class="urun">
                  <div class="kontrol">
                    <span data-toggle="tooltip" data-placement="bottom" title="Sepete Ekle"><a href="urun/<?php echo $row['sef']; ?>" title="<?php echo $row['baslik']; ?>"><i class="las la-shopping-cart"></i></a></span>
                    <span data-toggle="tooltip" data-placement="bottom" title="Favorilerime Ekle" data-favori-ekle="<?php echo $row['id']; ?>"><i class="las la-heart"></i></span>
                  </div>
                  <a href="urun/<?php echo $row['sef']; ?>" title="<?php echo $row['baslik']; ?>"><img src="upload/<?php echo $row['img']; ?>" alt="<?php echo $row['baslik']; ?>" title="<?php echo $row['baslik']; ?>"></a>
                  <a href="urun/<?php echo $row['sef']; ?>" title="<?php echo $row['baslik']; ?>" class="link"><?php echo $row['baslik']; ?></a>
                  <div class="fiyat">
                    <?php if(!empty($row['eski_fiyat'])){ ?>
                      <div class="eski">
                        <span><?php echo fiyat($row['eski_fiyat']); ?> TL</span>
                        <span>%<?php echo ceil((($row['eski_fiyat'] - $row['fiyat']) / $row['eski_fiyat']) * 100);  ?></span>
                      </div>
                    <?php } ?>
                      <span class="guncel"><?php echo fiyat($row['fiyat']); ?> TL</span>
                  </div>
                </div>
              </div>
            <?php } } ?>
          </div>
        </div>
      </div>
      <?php
        }
      }
      ?>





    </div>
  </div>
</div>