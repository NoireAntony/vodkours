<?php
session_start();
?>


<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid" style="background-color:#007BFF;">
<img src="img/boat.png" alt=""style="widht:30px; height:30px;" >
  <ul class="navbar-nav ml-auto">

<a class="nav-link active" aria-current="page" href="zayavka.php" style="color:white;">ЗАЯВКА</a>
        </li>

<a class="nav-link active" aria-current="page" href="person.php" style="color:white;" >ЛИЧНЫЙ КАБИНЕТ</a>
        </li>


<a class="nav-link active" aria-current="page" href="logout.php"style="color:white;"  >ВЫЙТИ</a>
        </li>

        <?php
        $id_user=$_SESSION['id_user'];
       $sql="SELECT * FROM users where id_user='$id_user'";
       $result=$mysqli->query($sql);
       foreach($result as $row){
        echo "<p style='color:white;'>".$row['fio']."</p>";
       }
       
       ?>

</div>
</nav>
  </ul>