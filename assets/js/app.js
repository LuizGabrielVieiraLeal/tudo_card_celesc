document.addEventListener('DOMContentLoaded', function () {
    (function(){// função oculta - não aparece no sistema de html
        const menuToggle = document.querySelector('.menu-toggle');

    menuToggle.onclick = function (e){
        const body = document.querySelector('body');
        body.classList.toggle('hide-sidebar')
    }
    })

    ()

    function myfunction(){
        const menuRede = document.querySelector('.label-menu-clientes');
        menuRede.onclick = function (e){
            const body = document.querySelector('.nav-list ul ul');
            body.classList.toggle('nav-lista_aparecer')

        }    

    }  

    myfunction() 

    function myfunctionTudoCard(){
        const menuTudoCard = document.querySelector('.label-menu-pos_venda');
        menuTudoCard.onclick = function (e){
            const bodyTudo = document.querySelector('#ul_controle_pos_venda');
            bodyTudo.classList.toggle('nav-lista_aparecer')

        }    

    } 

    myfunctionTudoCard()

    function myfunctionSantaAssist(){
        const menuTudoCard = document.querySelector('.label-menu-operacional');
        menuTudoCard.onclick = function (e){
            const bodyTudo = document.querySelector('#ul_controle_operacional');
            bodyTudo.classList.toggle('nav-lista_aparecer')

        }    

    } 
    myfunctionSantaAssist()

    function myfunctionAcessos(){
        const menuTudoCard = document.querySelector('.label-menu-acessos');
        menuTudoCard.onclick = function (e){
            const bodyTudo = document.querySelector('#ul_controle_acessos');
            bodyTudo.classList.toggle('nav-lista_aparecer')

        }    

    } 

    myfunctionAcessos()




    function myfunctionTpMed(){
        const menuTudoCard = document.querySelector('.label-menu-monitoria');
        menuTudoCard.onclick = function (e){
            const bodyTudo = document.querySelector('#ul_controle_monitoria');
            bodyTudo.classList.toggle('nav-lista_aparecer')

        }    

    }

    myfunctionTpMed()
})