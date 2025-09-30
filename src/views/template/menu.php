<aside class="sidebar">
    <nav class="menu mt-3">
        <ul class="nav-list">
            <ul class="nav-list">
                    
                <li for="" class="label-menu-clientes" id="controle_clientes" name="controle_clientes">CLIENTES</li>
                
                <ul  class ="nav-lista_sumir" id="ul_controle_clientes" name="ul_controle_clientes" >
                    <li class="nav-item">
                        <a href="controller_consulta_cliente.php">
                                <i class="icofont-contacts mr-2"></i>
                            Consulta Cliente
                        </a>
                    </li> 
                    <li class="nav-item">
                        <a href="controller_cancelar_cliente.php">
                            <i class="icofont-ban mr-2"></i>
                            Cancelar Cliente
                        </a>
                    </li>  
                    
                    
                        
                      
                </ul>
                    
            </ul>
            <ul class="nav-list">
                    
                <li for="" class="label-menu-pos_venda" id="controle_pos_venda" name="controle_pos_venda">PÓS VENDA</li>
                
                <ul  class ="nav-lista_sumir" id="ul_controle_pos_venda" name="ul_controle_pos_venda" >
                    
                    <?php 
                   
                        if($_SESSION['user']->cargo ==2 || $_SESSION['user']->cargo ==3 || $_SESSION['user']->cargo ==4 || $_SESSION['user']->cargo ==5){
                            echo("<li class=\"nav-item\">");
                            echo("<a href=\"controller_registrar_sac.php\">");
                            echo("<i class=\"icofont-live-messenger mr-2\"></i>");
                            echo("Registrar SAC");
                            echo("</a>");
                            echo("</li>");

                        }
                    
                    ?>
                                        
                    <li class="nav-item">
                        <a href="controller_cadastro_nao_perturbe.php">
                            <i class="icofont-angry  mr-2"></i>
                            Não Perturbe 
                        </a>
                    </li>   
                </ul>
                    
            </ul>
            <ul class="nav-list">
                    
                <li for="" class="label-menu-operacional" id="controle_operacional" name="controle_operacional">OPERACIONAL</li>
                <ul  class ="nav-lista_sumir" id="ul_controle_operacional" name="ul_controle_operacional" >
                        
                    <?php 
                        if($_SESSION['user']->cargo !=5 and $_SESSION['user']->cargo !=6 ){



                            echo("
                            <li class=\"nav-item\">
                                <a href=\"controller_faltas.php\">
                                    <i class=\"icofont-rolling-eyes mr-2\"></i>
                                    Faltas 
                                </a>
                             </li>");

                            echo("
                            <li class=\"nav-item\">
                                <a href=\"controller_cadastrar_metas.php\">
                                    <i class=\"icofont-rulers-alt mr-2\"></i>
                                    Metas 
                                </a>
                            </li>"); 

                            echo("
                            <li class=\"nav-item\">
                                <a href=\"controller_cadastrar_feriados.php\">
                                    <i class=\"icofont-coffee-mug mr-2\"></i>
                                Feriados e Abonos de Meta 
                                </a>
                            </li>");
                            echo("
                            <li class=\"nav-item\">
                                <a href=\"controller_listar_equipes.php\">
                                    <i class=\"icofont-users mr-2\"></i>
                                    Equipes 
                                </a>
                            </li>");

                            echo("
                            <li class=\"nav-item\">
                                <a href=\"controller_cadastro_vendedores.php\">
                                    <i class=\"icofont-contact-add mr-2\"></i>
                                    Vendedores 
                                </a>
                            </li>");
                            echo("
                            <li class=\"nav-item\">
                                <a href=\"controller_vendedores_nao_cadastrados.php\">
                                    <i class=\"icofont-fix-tools mr-2\"></i>
                                    Vend. Não Cadastrados
                                </a>
                            </li>");
                            echo("
                                <li class=\"nav-item\">
                                    <a href=\"controller_pendencias.php\">
                                        <i class=\"icofont-barricade mr-2\"></i>
                                        Pendencias 
                                    </a>
                                </li> ");
                               

                               
                        }    
                    ?>
                </ul> 
            </ul>      
            <ul class="nav-list">
                <li for="\" class="label-menu-acessos" id="controle_acessos" name="controle_acessos">ACESSOS</li>
                <ul  class ="nav-lista_sumir" id="ul_controle_acessos" name="ul_controle_acessos" >       
                    
                    <?php
                        // somente diretoria e coordenação
                        if($_SESSION['user']->cargo ==4 || $_SESSION['user']->cargo ==2 || $_SESSION['user']->cargo ==3){
                            echo("<li class=\"nav-item\">
                                <a href=\"controller_gestao_users.php\">
                                    <i class=\"icofont-users-social mr-2\"></i>
                                    Gestão de Usuarios 
                                </a>
                            </li> ");
                        }    
                     
                    ?>
                      
                </ul>
            </ul>
            
            <ul class="nav-list">

                <li for="\" class="label-menu-monitoria" id="controle_monitoria" name="controle_monitoria">MONITORIA</li>
                <ul  class ="nav-lista_sumir" id="ul_controle_monitoria" name="ul_controle_monitoria" >
                    <?php
                        if($_SESSION['user']->cargo ==2 or $_SESSION['user']->cargo ==3 or $_SESSION['user']->cargo ==4 or $_SESSION['user']->cargo == 6){
                            echo("
                            <li class=\"nav-item\">
                                <a href=\"controller_monitoria_vendas_pendentes_aprovacao.php\">
                                <i class=\"icofont-reply mr-2\"></i>
                                Pendentes de Aprovação 
                                </a>
                            </li>");

                            
                        
                        }
                    
                    ?>    
                
                
                </ul>    
                
                
            </ul>

            
        </ul>
            
                    
          
            

           
        </ul>
    </nav>
    
        <div class = "division my-3"></div>
        
    </div>
</aside>