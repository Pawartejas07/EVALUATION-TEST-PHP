<?php
session_start();
include'db.php';
if(isset($_get['id'])){
    $sql=$conn->query('delete from student where id=?' );
    $sql->bind_param('i',$id);
    if($Sql->execute()){
        header('Location:home.php');

    }
}

?>