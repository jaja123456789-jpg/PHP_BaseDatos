<?php


require 'acceso.php';

$archivo=fopen('archivo.csv',"r");

fgetcsv($archivo); 


while(($linea=fgetcsv($archivo,500,",")) !==FALSE){
    $sql="INSERT INTO articles (id,title,content,author,price,active,created_at) VALUES (?,?,?,?,?,?,?)";

    $insertar=$pdo->prepare($sql);

    $insertar->execute($linea);

    }

    
    fclose($archivo);
     
    echo "datos importado";

    ?>