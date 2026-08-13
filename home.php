<?php
session_start();
include'db.php';
if (! isset($_SESSION["id"])) {
    header("Location:login.php");
}
$result = $conn->query("SELECT * FROM Student");

if($_SERVER['REQUEST_METHOD']==='POST'){
    $Coursename=$_POST['Coursename'];
    $Description=$_POST['Description'];
    $Duration=$_POST['Duration'];
    $Couseimage=$_POST['Courseimage'];
    $Courseimage=$_POST['userid'];

    $sql=$conn->prepare('insert into student(Coursename,Description,Duration,Courseimage,userid)values(?,?,?,?,?)');

$sql->bind_param('ssis',$Coursename,$Description,$Duration,$Courseimage,$userid);
if(sql->execute()){
    header('Location:home.php');
}
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <form action="" method="post">
            <div class="mb-3">
                <label for="" class="form-label">Description</label>
                <input
                    type="text"
                    class="form-control"
                    name="description"
                     value='<?=$row['description'];?>';
                />
                
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Duration</label>
                <input
                    type="number"
                    class="form-control"
                    name="Duration"
                     value='<?=$row['Duration'];?>';
                />
                
            </div>
             <div class="mb-3">
                <label for="" class="form-label">Courseimage</label>
                <input
                    type="text"
                    class="form-control"
                    name="courseimage"
                     value='<?=$row['courseimage'];?>';
                />
                 </div>
             <div class="mb-3">
                <label for="" class="form-label">userid</label>
                <input
                    type="number"
                    class="form-control"
                    name="courseimage"
                     value='<?=$row['userid'];?>';
                />
                
            </div>
            <thead>
                <td>
                    <tr>
                        <th>Corsename</th>
                         <th>description</th>
                         <th>duration</th>
                         <th>Courseimage</th>
                         <th>userid</th>
                    </tr>
                </td>
                <table>
                     <?php while($row = $result->fetch_assoc()) { ?>
                        
                        <tr>
                        <th>studentid</th>
                         <th>Corsename</th>
                         <th>description</th>
                         <th>duration</th>
                         <th>Courseimage</th> 
                         <th>userid</th> 
                        </tr>

                        <tr>
                            <th><?=$row['coursename'];?></th>
                             <th><?=$row['descripton'];?></th>
                              <th><?=$row['duration'];?></th>
                               <th><?=$row['Courseimage'];?></th>
                                <th><?=$row['userid'];?></th>
                        </tr>
                       <td>
                        <a href=edit.php<?=$row['id'];?>>update</a>
                       </td>

                       <td>
                        <a href=delete.php.php<?=$row['id'];?>>update</a>
                       </td>
                    
                    <?php }?>

                </table>
            </thead>
            

            </form>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
