<main class="content">
    <?php 
        
    
    include(TEMPLATE_PATH . "/messages.php")
    
    ?>
    <div class="card">
        <div class = "card-header">
            <h3><?= $today ?? 'aaa'?></h3>
            <p class="mb-0">Os batimentos efetuados hoje</p>
        </div>
        <div class="card-body">
            <div class = "d-flex m-5 justify-content-around">
                <span class="record">Entrada 1: <?=$records->dado_aleatorio ?? '---' ?></span>
                <span class="record">Saída 1: <?=$records->dado_aleatorio_2 ?? '---' ?></span>
                
            </div>
            <div class = "d-flex m-5  justify-content-around">
                <span class="record">Entrada 2: <?=$records->time3 ?? '---' ?></span>
                <span class="record">Saída 2: <?=$records->time4 ?? '---' ?></span>
            </div>
        </div>

    </div>
    <div class = "card-footer d-flex justify-content-center">
        <a href="???" class = "btn btn-success btn-lg">
            <i class = "icofont-check mr1"></i>
            Bater o Ponto
        </a>
    </div>

</main>

