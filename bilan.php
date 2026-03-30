<?php

$cx=mysqli_connect("localhost","root","","bac2022") or die("connection failed");
$sql="select libelle , avg(e.securite), avg(e.conduite), avg(e.confort), count(e.numpermis) 
    from modelevoiture m, evaluation e where m.idmodele=e.idmodele group by e.idmodele;";
$result=mysqli_query($cx,$sql) or die("failed");
if(mysqli_num_rows($result) == 0){
    echo "No data found";
} // debugS
echo '
    <table border="1px" >
    <tr>
    <th>Modèle</th>
    <th>Sécurité</th>
    <th>Conduite</th>
    <th>Confort</th>
    <th>Nbr tests</th>
    </tr>';

    
while ($t=mysqli_fetch_array($result)){
    echo'<tr>';
    echo '<td>'.$t[0].'</td>';
    echo '<td>'.$t[1].'</td>';
    echo '<td>'.$t[2].'</td>';
    echo '<td>'.$t[3].'</td>';
    echo '<td>'.$t[4].'</td>';
    echo'</tr>';
}
echo '</table>';

mysqli_close($cx);

?>