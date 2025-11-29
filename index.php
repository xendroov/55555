<?php
    foreach($_GET    as $k => $v) $_GET[$k]    = strip_tags($v);
    foreach($_POST   as $k => $v) $_POST[$k]   = strip_tags($v);

    include 'panel/fonksiyon.php';


    if(isset($_GET['sayfa'])) {
      $sayfa = cleanAZ($_GET['sayfa']);
      if($sayfa == 'cikis-yap'){
        unset($_SESSION['kullanici']['login']);
        unset($_SESSION['kullanici']['id']);
      }
      if($sayfa !='cikis-yap'){
        if (!is_file('inc/'.$sayfa.'.php')) {
              $sayfa = '404';
        }
      }else{
        $sayfa = 'anasayfa';
      }
    }else{
      $sayfa = 'anasayfa';
    }

    $cek = $db->query("SELECT * FROM ayar LIMIT 1")->fetch(PDO::FETCH_ASSOC);

    function meta_degistir($icerik) {
      global  $_title, $_description;
      $icerik = str_replace('[$_title]', $_title, $icerik);
      $icerik = str_replace('[$_description]', $_description, $icerik);
      return $icerik;
    }

    ob_start('meta_degistir');

    $_title         =  $cek['title'];
    $_description   =  $cek['description'];
?>
<!doctype html>
<html lang="tr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all">
    <title>[$_title]</title>
    <meta name="description" content="[$_description]" />
    <base href="<?php echo $site; ?>">
    <meta property="og:title" content="[$_title]">
    <meta property="og:description" content="[$_description]">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:type" content="website">
    <meta name="author" content="www.showyazilim.com">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="theme-color" content="#08C" />
    <link rel="shortcut icon" href="upload/<?php echo $cek['fav']; ?>" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo uniqid(); ?>">
    <link rel="stylesheet" href="assets/css/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/owl.theme.css">
    <link rel="stylesheet" href="assets/css/line-awesome.min.css">
    <script src="assets/js/jquery-1.12.4.min.js"></script>
    <style type="text/css">
      .bg-2, body.theme-default .hc-offcanvas-nav .nav-container, body.theme-default .hc-offcanvas-nav .nav-wrapper, body.theme-default .hc-offcanvas-nav ul {
          background-image: linear-gradient(to left, #0E498F, #0E498F) !important;
      }
    </style>
  </head>
  <body class="theme-default">

    <?php if(!empty($cek['site_ust_img'])){ ?><div><a href="<?php echo $cek['ust_img_link']; ?>" class=""><img src="upload/<?php echo $cek['site_ust_img']; ?>" style="width: 100%;"></a></div><?php } ?>
    
    <div class="container-fluid bg-1" >
      <div class="row border-b hidden-xs" style="padding: 5px 15px; background-color: #f5f5f5;">
        <div class="container pt-5 pb-5">
          <div class="row" >
            <div class="col-md-6">

            </div>
            <div class="col-md-6" >
              <ul class="menu1 pull-right" >
<li><a href="iletisim" title="İletişim" style="color: #000; font-size: 14px; font-weight: 300; line-height: 15px;"> Yardım</a></li>
<li><a href="favorilerim" title="" style="color: #000; font-size: 14px; font-weight: 300; line-height: 15px;"> Favorilerim</a></li>
<li><a href="banka-hesaplarimiz" title="" style="color: #000; font-size: 14px; font-weight: 300; line-height: 15px;"> Banka Bilgileri</a></li>

              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="row" style="margin: 24px;">
        <div class="container" >
          <div class="row">
            <div class="col-md-12 ara-logo-menu" style="margin-top: 7px;">


            <div class="logo">
                <a href="./" title="<?php echo $cek['title']; ?>"><img  src="upload/<?php echo $cek['logo']; ?>" alt="<?php echo $cek['title']; ?>" title="<?php echo $cek['title']; ?>"></a>
              </div>


              <div class="ara" style="display: flex;justify-content: flex-end;">
                <form action="ara" method="post">
                  <input style=" border-radius: 5px;background-color:white;font-size: 16px;font-weight: 300;border: 2px solid #dddddd45;" type="text" class="form-control" name="ara" placeholder="Ürün ara" required="" autocomplete="none">
                  <button type="submit" style="color: white; font-weight: 700; font-size: 21px; background: #51b549; border-radius: 5px;"> <b style="font-size:19px;font-weight: 100;">&nbsp;Ara&nbsp;</b>
                  </button>

<br>
<?php
$query = $db->query("SELECT * FROM etiket ORDER BY sira ASC", PDO::FETCH_ASSOC);
if($query->rowCount()){
?>
<b style="font-size:12px;font-weight:100;color:gray;">&nbsp;Etiketler:</b> 
<?php foreach($query as $row){ ?>
<a style="font-size:12px;font-weight:100;color:gray;" href="<?php echo $row['link']; ?>" title="<?php echo $row['baslik']; ?>"><?php echo $row['baslik']; ?>&nbsp;</a>
<?php } ?>
<?php } ?>

                </form>




              </div>


           

              <div class="hizli-menu">

                <ul class="menu2 pull-right">

                  <style type="text/css"> @media screen and (max-width:667px), screen and (max-device-width:667px) { .mblgizle { display: none; } } </style>
                  <li class="border-r mblgizle"><a href="siparis-takibi" data-toggle="tooltip" data-placement="bottom" data-original-title="Favorilerim"><i class="las la-truck" style="font-size: 26px;color: #e64e41;"></i> <b style="font-size: 17px; font-weight: 300;">Sipariş Takibi</b></a></li>


                                    <?php if(isset($_SESSION['kullanici']['login'])){ ?>
                    <li class="border-r"><a href="hesabim" data-toggle="tooltip" data-placement="bottom" title="Hesabım"><i class="las la-user-check" style="font-size: 26px;color:#e37c33;"></i> <b style="font-size: 18px; font-weight: 300;">Hesabım</b> </a></li>
                  <?php }else{ ?>
                    <li class="border-r"><a href="giris-yap" data-toggle="tooltip" data-placement="bottom" title="Kayıt Ol &amp; Giriş Yap"><i style="font-size: 26px;color:#e37c33;" class="las la-user"></i> <b style="font-size: 17px; font-weight: 300;">Üyelik</b> </a></li>
                  <?php } ?>



                  <li><a href="javascript:void(0)" data-sepet-ac="" data-toggle="tooltip" data-placement="bottom" data-original-title="Sepetim"><i style="font-size: 26px;color: #51b549;" class="las la-shopping-cart"></i>  <b style="font-size: 17px; font-weight: 300;">Sepetim</b></a></li>
                </ul>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>



    

    <div class="container-fluid  box-shadow-1" style="background-color: #0E498F;    height: 65px;
    padding-top: 7px;">
      <div class="row">
        <div class="container pt-5 pb-5">
          <div class="row">
            <div class="col-md-12">
              <a class="toggle" href="#" style="display: none; color: white; font-weight: 100;"><i class="las la-compass"></i> Mobil Menü</a>
              <ul class="menu3 hidden-xs">
                <?php
                  $query = $db->query("SELECT * FROM kategori WHERE ust_menu = 1 ORDER BY sira ASC", PDO::FETCH_ASSOC);
                  if($query->rowCount()){
                    foreach($query as $row){
                      echo '<li><a href="kategori/'.$row['sef'].'" title="'.$row['baslik'].'"><span>'.$row['baslik'].'</span></a>';

                      $query1 = $db->query("SELECT * FROM kategori WHERE ust_kategori = '{$row['id']}' ORDER BY sira ASC", PDO::FETCH_ASSOC);
                      if($query1->rowCount()){
                        echo '<div class="row acilirdis">';
                        foreach($query1 as $row1){
                          echo '<div class="col-md-3">';
                                  echo '<h3><a href="kategori/'.$row1['sef'].'">'.$row1['baslik'].'</a></h3>';

                                  $query2 = $db->query("SELECT * FROM kategori WHERE ust_kategori = '{$row1['id']}' ORDER BY sira ASC", PDO::FETCH_ASSOC);
                                  if($query2->rowCount()){
                                    echo '<ul>';
                                    foreach($query2 as $row2){
                                      echo '<li><a href="kategori/'.$row2['sef'].'" title="'.$row2['baslik'].'">'.$row2['baslik'].'</a></li>';
                                    }
                                    echo '</ul>';
                                  }

                          echo '</div>';
                        }
                        echo '</div>';
                      }

                      echo '</li>';
                    }
                  }
                ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php

      include 'inc/'.$sayfa.'.php';

    ?>

    
    <footer class="pt-15 border-t">
        <div class="container">

  

          <div class="col-md-3">
            <div class="destek">
              <div><i style="color:#404040;"  class="las la-headset"></i></div>
              <div>
                <span style="color:#404040;font-weight: 100;" >Bizi Arayın!</span>
                <a style="color:#404040;"  href="tel:<?php echo $cek['telefon']; ?>" title="İletişim: <?php echo $cek['telefon']; ?>" alt="<?php echo $cek['telefon']; ?>"><?php echo $cek['telefon']; ?></a>
              </div>
            </div>

            <div class="adres-email">
 
              <div style="color:#404040;font-weight: 100;" ><span  style="color:#404040;font-weight: 300;">E-Posta: </span><span><?php echo $cek['email']; ?></span></div>
            </div>

            <ul class="footer_sosyal mt-20">
              <li><a href="https://api.whatsapp.com/send?phone=9<?php echo $cek['whatsapp']; ?>&amp;text=Merhaba, yardım almak istiyorum." title="whatsapp"><i class="lab la-whatsapp"></i></a></li>

              <?php if(!empty($cek['facebook'])){ echo '<li><a href="'.$cek['facebook'].'" title="facebook"><i class="lab la-facebook"></i></a></li>'; } ?>

              <?php if(!empty($cek['youtube'])){ echo '<li><a href="'.$cek['youtube'].'" title="youtube"><i class="lab la-youtube"></i></a></li>'; } ?>

              <?php if(!empty($cek['twitter'])){ echo '<li><a href="'.$cek['twitter'].'" title="twitter"><i class="lab la-twitter"></i></a></li>'; } ?>

              <?php if(!empty($cek['instagram'])){ echo '<li><a href="'.$cek['instagram'].'" title="instagram"><i class="lab la-instagram"></i></a></li>'; } ?>
            </ul>
          </div>

          <div class="col-md-3">
            <ul class="footer_menu">
              <li>Kategoriler</li>
              <?php
                $query = $db->query("SELECT * FROM kategori WHERE alt_menu = 1 ORDER BY sira ASC", PDO::FETCH_ASSOC);
                if($query->rowCount()){
                  foreach($query as $row){
                    echo '<li><a style="color:#404040;" href="kategori/'.$row['sef'].'" title="'.$row['baslik'].'">'.$row['baslik'].'</a></li>';
                  }
                }
              ?>
            </ul>
          </div>

          <div class="col-md-3">
            <ul class="footer_menu">
              <li>Bilgilendirme Sayfaları</li>
              <?php
                $query = $db->query("SELECT * FROM sayfa WHERE alt_menu = 1", PDO::FETCH_ASSOC);
                if($query->rowCount()){
                  foreach($query as $row){
                    echo '<li><a style="color:#404040;" href="sayfa/'.$row['sef'].'" title="'.$row['baslik'].'">'.$row['baslik'].'</a></li>';
                  }
                }
              ?>
            </ul>
          </div>
          <div class="col-md-3">
            <ul class="footer_menu">
              <li>Hızlı Erişim</li>
                <li><a style="color:#404040;" href="siparis-takibi" title=""> Sipariş Takibi</a></li>
                <li><a style="color:#404040;" href="odeme-bildirimi" title=""> Ödeme Bildirimi</a></li>
                <li><a style="color:#404040;" href="banka-hesaplarimiz" title=""> Banka Hesaplarımız</a></li>
                <li><a style="color:#404040;" href="iletisim" title=""> İletişim</a></li>
            </ul>
          </div>
      </div>

      <div class="copyright mt-15 pb-10 pt-10">
        <div class="container">
          <div class="row">
            <div class="col-md-3" style="font-weight: 300;"><?php echo $cek['title']; ?></div>
            <div class="col-md-5"><center title="Geliştirici: XMERCAN www.xmercan.com" style="font-weight: 100;">Bu web sitesi <a target="_blank" href="https://www.genchost.com"><b style="color:#185aa3;">Genç Host</b></a> tarafından geliştirilmiştir</center></div>
            <div class="col-md-4"><div class="pull-right"><img src="assets/images/odeme-yontemleri.png" alt="ödeme yöntemleri" class="img-responsive"></div></div>
          </div>
        </div>
      </div>
    </footer>



    <div class="modal fade" id="modal_dis" tabindex="-1" role="dialog"  aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-body"></div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
            <a href="" class="btn btn-primary"></a>
          </div>
        </div>
      </div>
    </div>
    
    <div id="sepet"></div>
    <div id="saydam_bg"></div>


    <header>
      <div class="wrapper cf">
        <nav id="main-nav">
          <ul class="first-nav">
            <?php
              $query = $db->query("SELECT * FROM kategori WHERE ust_menu = 1 ORDER BY sira ASC", PDO::FETCH_ASSOC);
              if($query->rowCount()){
                foreach($query as $row){
                  echo '<li><a href="kategori/'.$row['sef'].'" title="'.$row['baslik'].'">'.$row['baslik'].'</a>';

                  $query1 = $db->query("SELECT * FROM kategori WHERE ust_kategori = '{$row['id']}' ORDER BY sira ASC", PDO::FETCH_ASSOC);
                  if($query1->rowCount()){
                    echo '<ul>';
                    foreach($query1 as $row1){
                          echo '<li><a href="kategori/'.$row1['sef'].'">'.$row1['baslik'].'</a>';

                          $query2 = $db->query("SELECT * FROM kategori WHERE ust_kategori = '{$row1['id']}' ORDER BY sira ASC", PDO::FETCH_ASSOC);
                          if($query2->rowCount()){
                            echo '<ul>';
                            foreach($query2 as $row2){
                              echo '<li><a href="kategori/'.$row2['sef'].'" title="'.$row2['baslik'].'">'.$row2['baslik'].'</a></li>';
                            }
                            echo '</ul>';
                          }
                       echo '</li>';
                    }
                    echo '</ul>';
                  }
                  echo '</li>';
                }
              }
            ?>
          </ul>
          <h2 style="float: left;margin-top: 1px;background: none">Sayfalar</h2>
          <ul class="second-nav">
            <?php
                $query = $db->query("SELECT * FROM sayfa", PDO::FETCH_ASSOC);
                if($query->rowCount()){
                  foreach($query as $row){
                    echo '<li><a href="sayfa/'.$row['sef'].'">'.$row['baslik'].'</a></li>';
                  }
                }
            ?>
          </ul>
        </nav>
      </div>
    </header>

    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.carousel.js"></script>
    <script src="assets/js/main.js?v=1"></script>
  
    <link rel="stylesheet" href="assets/css/menu.css">
    <script src="assets/js/menu.js"></script>
    <script src="assets/js/menu-ek.js"></script>

  </body>
</html>