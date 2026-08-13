<?php
include'db.php';
if(isset($_SESSION['coursename'])){
    $sql=$conn->query('select * from where coursename=?');
    $sql->bind-param('s',$coursename);
    $sql->execute();
    header('Location:Home.php');
}
$row=$sql->get_result->fetch_assoc();

if($_SERVER['REQUEST_METHOD']==='POST'){
    $Coursename=$_POST['Coursename'];
    $Description=$_POST['Description'];
    $Duration=$_POST['Duration'];
    $Courseimage=$_POST['Courseimage'];
    $Courseimage=$_POST['userid'];

    $sql=$conn->prepare('update student set Coursename=?,Description=?,Duration=?,Courseimage=?,userid=? where student id=? ');

$sql->bind_param('ssis',$Coursename,$Description,$Duration,$Courseimage,$userid);
if(sql->execute()){
    header('Location:home.php');
}
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Student Course managment system</title>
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

        <div class="mb-3">
            <label for="" class="form-label">Coursename</label>
            <input
                type="text"
                class="form-control"
                name="Coursename"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
           
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Studentid</label>
            <input
                type="number"
                class="form-control"
                name="Studentid"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
           
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Coursename</label>
            <input
                type="text"
                class="form-control"
                name="Coursename"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
           
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Description</label>
            <input
                type="text"
                class="form-control"
                name="Description"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
           
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Duration</label>
            <input
                type="number"
                class="form-control"
                name="Duration"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
           
        </div>
        <div class="mb-3">
            <label for="" class="form-label">courseimage</label>
            <input
                type="text"
                class="form-control"
                name="courseimage"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />

            <div class="mb-3">
            <label for="" class="form-label">userid</label>
            <input
                type="number"
                class="form-control"
                name="userid"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
           
           
        </div>
        <button type="button">Update</button>
        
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
