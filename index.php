<?php
include 'temp/head.php';
include 'temp/database.php';
include 'temp/nav.php';
?>


<h1 style="margin-left:500px; color:blue;">«Водить.РФ»</h1>

<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel" style="width: 450px; margin: 0 auto;">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/182.jpg" class="d-block w-100" alt="..." style="height: 250px; object-fit: cover;">
    </div>
    <div class="carousel-item">
      <img src="img/po-rekam-spb.jpg" class="d-block w-100" alt="..." style="height: 250px; object-fit: cover;">
    </div>
    <div class="carousel-item">
      <img src="img/64536aafe5a415045ada8c4a.jpg" class="d-block w-100" alt="..." style="height: 250px; object-fit: cover;">
    </div>
  </div>
</div><br>

<?php
$sql="select * from kours";
$result=$mysqli->query($sql);
?>

<div class="card-group" style="display: flex; gap: 20px; flex-wrap: wrap; justify-content: flex-start; margin-bottom: 30px; margin-left:80px; ">
  <?php
  foreach($result as $row){
    echo '<div class="card" style="flex: 0 0 auto;">
      <div class="card-100"> 
        <img src="'.$row['img'].'" class="img-top" alt="..." style="width:350px; height:200px;">
        <div class="card-body">
          <h5 class="card-text">'.$row['name_kours'].'</h5>
        </div>
      </div>
    </div>';
  }
  ?>
</div>



<?php

include 'temp/footer.php';