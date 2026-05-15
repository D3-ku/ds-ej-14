<?php
 
 require_once 'modelo/auto.php';

 $auto = new Auto();

$auto->Marca = 'Fiat';
 $auto->Modelo = 'Argo';
 $auto->Color = 'Blanco';
 $auto->Patente = 'AB123CD';

 $auto->ImprimirInformacion();

 ?>