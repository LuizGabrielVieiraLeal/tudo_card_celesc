<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/comum.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/icofont.min.css">
    <link rel="stylesheet" href="assets/css/template.css">
    <link rel="icon" type="image/png" href="assets/image/logo.jpeg">
    <title>TudoCard</title>
</head>
<body >
    <header class="header">
        <div class="logo">
   
        
            <a href="controller_tela_inicial.php">
                 
                <span class="font-weigth-ligth mr-2" style="color: white;" > Tudo Card  </span>
                
            </a>
          
        
            
            
        </div>
        <div class="menu-toggle mx-3">
            <i class = "icofont-navigation-menu"></i>
        </div>
        <div class="spacer">
            <div class="dropdown">
                <div class="dropdown-button m-1">
                    <span class="mt-4"><?=$_SESSION['user']->name ?></span>
                    
                </div>
                <div class="dropdown-content">
                    <ul class="nav-list">
                        <li class="nav-item">
                            <a href="logout.php">
                                <i class="icofont-logout mr"></i>
                                Sair
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </header>