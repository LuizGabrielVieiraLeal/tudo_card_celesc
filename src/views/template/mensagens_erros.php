
<link rel="stylesheet" href="assets/css/menu.css">


<?php 


if($erros['mensagem']){
    echo("<div class=\"card-mensagem alert alert-warning\" role=\"alert\"> {$erros['mensagem']}  </div>");
   // echo("<div class = \"card-mensagem\"> <h5>{$erros['mensagem']}</h5> </div>" );
        
  
}


if($erros['cancelamento_recusado']){
    echo("<div class=\"card-mensagem-cancelamento_recusado alert alert-secondary\" role=\"alert\"> {$erros['cancelamento_recusado']}  </div>");
 //   echo("<div class = \"card-mensagem-cancelamento_recusado\"> <h5>{$erros['cancelamento_recusado']}</h5> </div>"
    
}


if($erros['sucesso']){

    echo("<div class=\"card-mensagem alert alert-success\" role=\"alert\"> {$erros['sucesso']}  </div>");
}


?>



 