<head>

<link rel="stylesheet" href="assets/css/menu.css">
</head>


<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        
        <div class="heart mr-5"></div>
        <div>
            <h1>Bem Vindo!</h1>
            <h2>Esse é o sistema Tudo Card para Gerenciamento de Clientes!</h2>
            </div>
       
       </div>
       <div class = "card-header">
           <h5 class = "centro mr-5" >Hoje : <?= date('d-m-Y') ?></h5>
       </div> 
       <div class="card">
           <div class = "card-header2">
               
               <h5 class = "centro mr-5" >Pendências Auditoria : <?= $dados['Tot_vendas_pendentes_auditoria']?> </h5>
               <h5 class = "centro mr-5" >Pendências Supervisão : <?= $dados['Tot_vendas_pendentes_supervisor'] ?></h5>
               <h5 class = "centro mr-5" >Vendas Hoje : <?= $dados['Tot_vendas_hoje'] ?></h5>
               <h5 class = "centro mr-5" >Vendas Mês : <?= $dados['Tot_vendas_mes'] ?></h5>
           </div>
           <div class = "card-header2">
               <h5 class = "centro mr-5" >Meta Mês Operação : <?= $dados['meta_mes'] ?></h5>
               <h5 class = "centro mr-5" >Proj Meta: <?= $dados['projecao_meta'] ?></h5>
               
           </div>
           <div class="card-body">
               <img class = "logoa" src="assets/image/logo.jpeg"  >   
           </div>
   
       </div>
       
   
   </main>