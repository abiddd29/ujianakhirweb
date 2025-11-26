<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Akhir Web</title>
    <link rel="shorcut icon" href="logo.png" type="">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
     <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href=".">
        <img src="logo.png" alt="logo tkj 33" class="d-inline-block align-text-top" height="50px">
        <strong>Point Of Sales</strong>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
   <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="?m=sales">sales</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?m=suppliers_id">suppliers</a>
        </li>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container-fluid mt-2 mb-4">
<?php
$module = (isset($_GET['m'])) ? $_GET['m'] : "home";
switch ($module) {
    case 'sales':
        include "sales/index.php";
        break;
    case 'suppliers':
        include "suppliers/index.php";
        break;
   
}
?>
</div>
<div class="fixed-bottom">
    <div class="card">
        <div class="card-body">
            <div class="float-end text-right">
                <b>Ujian Web Akhir</b> Versi 0.0.1 by <a href="http://192.168.3.108/33/webstatis.html" target="_blank" rel="noopener noreferrer">abidd</a>
            </div>
            &copy; 2025-<?= date('y') ?> <b><a href="https://rumahgemilang.com/" target="_blank" rel="noopener noreferrer">TKJ33</a></b>
        </div>
    </div>
</div>






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>