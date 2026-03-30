<?php
$cx=mysqli_connect("localhost","root","","bac2022") or die("connection failed");
$p=$_POST['permis'];
$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
$genre=$_POST['genre'];

$sql1="select * from testeur where numpermis='$p' ";
$res=mysqli_query($cx,$sql1) or die("failed");
if(mysqli_num_rows($res)>0){

    echo " testeur déjà inscrit dans la base de données";
}
else{
    $sql2="insert into testeur values ('$p','$nom','$prenom','$genre');";
    $res2=mysqli_query($cx,$sql2) or die("failed");
    if($res2){
        echo "testeur enregistré avec succès";
    }
}

mysqli_close($cx);
?>
