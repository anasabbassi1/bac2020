<?php
$cx=mysqli_connect("localhost","root","","bac2022") or die("connection failed");
$p=$_POST['permis'];
$s=$_POST['s'];
$con=$_POST['conduite'];
$securite=$_POST['securité'];
$confort=$_POST['confort'];

$sql1="select * from testeur where numpermis='$p' ";
$res=mysqli_query($cx,$sql1) or die("failed");
if(mysqli_num_rows($res)>0){

    echo " testeur non inscrit dans la base de données";
}
else{
    $sql2="select * from evaluation where numpermis='$p' and idmodele=$s;";
    $res2=mysqli_query($cx,$sql2) or die("failed");
    if(mysqli_num_rows($res2)>0){
        echo "vous avez déjà testé ce modèle";
    }
    else{
        $sql3="insert into evaluation values ('$p',$s,$con,$securite,$confort);";
        $res3=mysqli_query($cx,$sql3) or die("failed");
        if($res3){
            echo "évaluation enregistrée avec succès";
        }
    }
}


mysqli_close($cx);
?>