<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/comum.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/icofont.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <title>CRM Tudo Card </title>
</head>
<body>
    <form class="form-login" action="#" method="post">
        <div class="login-card card">
            <div class="card-header">
                <img class = "logo-login" src="assets/image/logo.jpeg" alt="logo" style = "width="20" height="100" " >
            </div>
            <div class="card-body">
              <?php include(TEMPLATE_PATH . '/messages.php' ) ?>
                <div class="form-group">
                    <label for="login_user">Login</label>
                    <input type="login_user" id="login_user" name="login_user" class="form-control " 
                    value = "<?= $login_user?>"
                    placeholder="Informe o Login" autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" class="form-control" 
                    value = "<?= $password ?>"
                    placeholder="Informe sua senha" >
                </div>
                
            </div>
            <div class="card-footer">
                <button class = "btn btn-primary btn-lg">Entrar</button>
            </div>
        </div>

    </form>
</body>
</html>