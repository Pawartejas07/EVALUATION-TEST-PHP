<?php
include "db.php";
require 'vendor/autoload.php';
$result=$conn->query('select * from Student');
$pdf=new TCPDF();
$pdf->addpage();
$pdf->setfont('timeS','I','12');
$pdf->cell('10','12','employee table','0','1','C');
$html='<table border="1";style:background-colour="black"; colour="aqua";>
<tr>
<td>Coursename</td>
<td>description</td>
<td>Duration</td>
<td>Corseimage</td>
<td>user_id</td>
</tr>';

while($row=$result->fetch_assoc()){
$html.='<tr>
<td>'.$row["Coursename"].'</td>
<td>'.$row["description"].'</td>
<td>'.$row["Duration"].'</td>
<td>'.$row["Corseimage"].'</td>
<td>'.$row["user_id"].'</td>
</tr>';
$html.='</table>';
$pdf->writeHTML($html,true,false,true,false,true,'C');
$pdf->output('books.pdf','D');

}
?>