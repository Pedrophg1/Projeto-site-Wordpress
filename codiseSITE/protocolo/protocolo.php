<?php
include_once('conexao.php');
try
{
    $conn = new Connection();
    $db = $conn->openConnection();
    $stmt = $db->prepare("SELECT
						dbo.tb_patrimonio_bem.bemm_ch_bem,
						dbo.tb_patrimonio_bem.bemm_nr_identificacao,
						dbo.tb_patrimonio_bem.bemm_tx_descricao,
						dbo.tb_patrimonio_bem.bemm_im_imagem, dbo.tb_patrimonio_classificacao.clas_tx_descricao,
						dbo.tb_basico_unidade_funcional.unid_tx_sigla + ' - ' + dbo.tb_basico_unidade_funcional.unid_tx_descricao AS unid_tx_descricao, dbo.tb_patrimonio_tipo_situacao.tpsi_tx_descricao,
						CAST(dbo.tb_basico_unidade_operacional.unop_nr_numero AS varchar) + ' - ' + dbo.tb_basico_unidade_operacional.unop_tx_descricao AS unop_tx_descricao,
						dbo.vw_pessoa_funcionario.func_tx_matricula + ' - ' + dbo.vw_pessoa_funcionario.iden_tx_nome_pessoa AS iden_tx_nome_funcionario, dbo.tb_patrimonio_bem_movel.bemo_tx_numero_serie,
						dbo.tb_patrimonio_bem_movel.bemo_tx_marca, dbo.tb_patrimonio_bem_movel.bemo_tx_modelo
						FROM 	dbo.tb_basico_unidade_funcional RIGHT OUTER JOIN
						dbo.tb_basico_unidade_operacional RIGHT OUTER JOIN
						dbo.tb_patrimonio_bem INNER JOIN
						dbo.tb_patrimonio_classificacao ON dbo.tb_patrimonio_bem.clas_ch_classificacao = dbo.tb_patrimonio_classificacao.clas_ch_classificacao INNER JOIN
						dbo.tb_patrimonio_tipo_situacao ON dbo.tb_patrimonio_bem.tpsi_ch_tipo_situacao = dbo.tb_patrimonio_tipo_situacao.tpsi_ch_tipo_situacao LEFT OUTER JOIN
						dbo.tb_patrimonio_bem_movel ON dbo.tb_patrimonio_bem.bemm_ch_bem = dbo.tb_patrimonio_bem_movel.bemm_ch_bem LEFT OUTER JOIN
						dbo.tb_basico_unidade_operacional_posicoes ON dbo.tb_patrimonio_bem_movel.posi_ch_posicao = dbo.tb_basico_unidade_operacional_posicoes.posi_ch_posicao ON
						dbo.tb_basico_unidade_operacional.unop_ch_operacional = dbo.tb_patrimonio_bem.unop_ch_operacional LEFT OUTER JOIN
						dbo.vw_pessoa_funcionario ON dbo.tb_patrimonio_bem.part_ch_participante_func = dbo.vw_pessoa_funcionario.part_ch_participante ON
						dbo.tb_basico_unidade_funcional.unid_ch_unidade_funcional = dbo.tb_patrimonio_bem.unid_ch_unidade_funcional LEFT OUTER JOIN
						dbo.vw_pessoa_fornecedor ON dbo.tb_patrimonio_bem_movel.part_ch_participante = dbo.vw_pessoa_fornecedor.part_ch_participante 
						where dbo.tb_patrimonio_bem.bemm_nr_identificacao=".$_GET['P']);
    $stmt->execute();
    $results = $stmt->fetchAll();
				$db = $conn->closeConnection();
				
    
}
catch (PDOException $e)
{
				
    echo "Erro ao listar registros!".$e->getMessage();
}
?>
<html><head>
    <meta name="viewport" content="width=device-width">
    <title>Ver Processo 00001/2019</title>

    <link rel="stylesheet" href="/Content/bootstrap.min.css">
    <link href="/Content/validacao.css" rel="stylesheet">
    <link href="/Content/menu.css" rel="stylesheet">
    <link href="/Content/CheckBox.css" rel="stylesheet">
    <link href="/Content/toastr.css" rel="stylesheet">

    <link href="/Content/css/menu2.css" rel="stylesheet">
    <!-- <link href="~/Content/css/Estilo.css" rel="stylesheet" /> -->

    <link rel="shortcut icon" href="/Content/img/faviconit/favicon.ico">
    <link rel="icon" sizes="16x16 32x32 64x64" href="/Content/img/faviconit/favicon.ico">
    <link rel="icon" type="image/png" sizes="196x196" href="/Content/img/faviconit/favicon-192.png">
    <link rel="icon" type="image/png" sizes="160x160" href="/Content/img/faviconit/favicon-160.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/Content/img/faviconit/favicon-96.png">
    <link rel="icon" type="image/png" sizes="64x64" href="/Content/img/faviconit/favicon-64.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/Content/img/faviconit/favicon-32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/Content/img/faviconit/favicon-16.png">
    <link rel="apple-touch-icon" href="/Content/img/faviconit/favicon-57.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/Content/img/faviconit/favicon-114.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/Content/img/faviconit/favicon-72.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/Content/img/faviconit/favicon-144.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/Content/img/faviconit/favicon-60.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/Content/img/faviconit/favicon-120.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/Content/img/faviconit/favicon-76.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/Content/img/faviconit/favicon-152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/Content/img/faviconit/favicon-180.png">
    <meta name="msapplication-TileColor" content="#FFFFFF">
    <meta name="msapplication-TileImage" content="/Content/img/faviconit/favicon-144.png">
    <meta name="msapplication-config" content="/Content/img/faviconit/browserconfig.xml">



</head>
<body class="container-fluid">

    <!--CORPO-->
    <div class="container" id="RenderBody"><link href="/Content/multi-select.css" rel="stylesheet">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
<link href="/Content/css/VisualizarProcesso.css" rel="stylesheet">


<div class="">
				<?php foreach ($results as $value): ?>
    <div class="row " style="margin-bottom:50px;">
            <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                <h1><b>Processo Interno</b></h1>
                <h2>
                    <b>
																						<?php echo $value['NM_EMPRESA']; ?>

                    </b>
                </h2>
            </div> <!-- Processo Interno-->
             <!-- Marcar Usuário-->
             <!-- Escolher Acompanhantes-->
             <!-- Seção Acompanhantes -->
    </div>

    <div class="row" style="margin-bottom:50px;">
        <div class="col-lg-9 col-md-9 col-sm-9 ">
            <div class="col-md-1" style="text-align: center;">
                <div><b>Processo</b></div>
                <span class="badge" style="font-size: 32px !important;"> 00001/2019  </span>
            </div>
        </div> <!--Seção Dados Processo-->
        <div class="col-lg-3 col-md-3 col-sm-3  text-center">
            <div>
                            <div class="alert alert-success" style="margin-bottom: 0px;" role="alert">
                                <strong><strong>Situação :</strong> </strong>
                                <hr>
                                <h4>Em Trânsito</h4>
                            </div>
.
            </div>
        </div> <!--Transito Processo-->
        <div class="row shop-tracking-status">
            
        </div> <!-- Seção Semáforo -->
    </div>

    <div class="row" style="margin-bottom:0px;"> 
        <div class="col-lg-12 col-md-12 col-sm-12 ">
            <p style="font-size:30px;"><b>Assunto :</b> Petição  </p>
            <p style="font-size:30px;"><b>Data de abertura do processo :</b> 07/05/2019</p>
        </div>
    </div>
</div>

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 ">
            <b>Protocolo(s) :</b>
        </div>
    </div>
        <div class="row well"> <!-- |Protocolos -->
            <div class="col-lg-4 col-md-4 col-sm-4 ">

                <div class="row ">
                    <div class="col-lg-12 col-md-12 col-sm-12 ">
                        Número : 201900000100001
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 ">
                        Data de Protocolamento : 07/05/2019 10:11:26
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-8 col-sm-8 text-right"> <!-- Cards Anexos-->
                    <a href="/Content/Uploads/Documentos/2019/P000012019/P1/1.PNG" target="_blank">
                        <div class="card text-center">

                            <i class="fa fa-file" style="font-size: 48px;"></i>

                            <div class="card-body" id="card">
                                <h5 class="card-title">1</h5>
                            </div>
                        </div>
                    </a>
                    <a href="/Content/Uploads/Documentos/2019/P000012019/P1/extrato-segunda-via-publica-visualizacao.pdf" target="_blank">
                        <div class="card text-center">

                            <i class="fa fa-file-pdf" style="font-size: 48px;"></i>

                            <div class="card-body" id="card">
                                <h5 class="card-title">extrato-segunda-via-publica-vi</h5>
                            </div>
                        </div>
                    </a>
                    <a href="/Content/Uploads/Documentos/2019/P000012019/P1/peixes-D_NP_14691-MLB3255917792_102012-Q.jpg" target="_blank">
                        <div class="card text-center">

                            <i class="fa fa-file-image" style="font-size: 48px;"></i>

                            <div class="card-body" id="card">
                                <h5 class="card-title">peixes-D_NP_14691-MLB325591779</h5>
                            </div>
                        </div>
                    </a>
                    <a href="/Content/Uploads/Documentos/2019/P000012019/P1/s-l300.jpg" target="_blank">
                        <div class="card text-center">

                            <i class="fa fa-file-image" style="font-size: 48px;"></i>

                            <div class="card-body" id="card">
                                <h5 class="card-title">s-l300</h5>
                            </div>
                        </div>
                    </a>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 ">
                <label>Descrição</label>
                <p class="text-justify">teste compac aquivos</p>
            </div>

        </div>
        


<!--        Despacho da pessoa que enviou para quem está com o processo -->
<div>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <label style="font-size:30px;"> Histórico de Tramitações</label> 
    
    <div class="alert alert-info" role="alert">
                <p><b>Comentário do último despacho</b></p><p style="color:brown">&emsp; &emsp;&emsp; Teste tramitação 5</p>
    </div>

</div> <!--Tramitações do Processo -->

<?php endforeach  ?>


<style>
    .test {
        border: 0px !important;
        -webkit-box-shadow: 0px !important;
        box-shadow: 0px !important;
    }

    a {
        color: inherit;
    }


    .card {
        float: right;
        margin-left: 6px;
        margin-bottom: 6px;
        height: 120px;
        background-color: #FFFFFF;
        padding: 12px;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        border-radius: 4px;
        width: 20%;
        box-shadow: 0 1px 1px 0 rgba(0,0,0,0.14);
    }

    .fa {
        text-decoration-color: inherit;
    }

    .i {
        text-decoration-color: inherit;
    }

    .card:hover {
        box-shadow: 0 2px 3px 2px rgba(0,0,0,0.14);
        color: white;
        transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        background-color: #4dabf7;
    }



    address {
        margin-bottom: 0px;
    }

    #author a {
        color: #fff;
        text-decoration: none;
    }
</style>


    </div>
    <!--RODAPE-->
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 text-left">
            <p>
                PROTOCOLO v-1.0.0 - Ambiente de PRODUÇÃO,
            </p>
            <p>
                 Atualizado em 25 de outrubro de 2017
            </p>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 text-center">
            <p>
                Av. Heráclito G Rollemberg. s/n, Distrito Industrial
            </p>
            <p>
                 Aracaju-SE
            </p>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 text-right">
            <p>
                Fone : <icon class="glyphicon glyphicon-earphone">(79)3218-1000
            </icon></p>
            <p>
                FAX : <icon class="glyphicon glyphicon-earphone">(79)3218-1015
            </icon></p>
        </div>
    </div>

    <!--MODAL-->
    <!-- Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <h4 class="modal-title" id="myModalLabel">Favor Logar Novamente</h4>
                </div>
                <div class="modal-body">
                    <div id="conteudoModal">
                        <form action="/Home/loginModal/formLoginModal" method="post" onkeypress="if(event.key =='Enter' ) { btn_logar() } ">
                            <div class="login modo" id="card">
                                <div class="front signin_form">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input class="form-control" id="Login" name="Login" placeholder="Seu usuário" type="text" value="">
                                            <span class="input-group-addon">
                                                <i class="glyphicon glyphicon-user"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input class="form-control" id="Senha" name="Senha" placeholder="Sua senha" type="password" value="">
                                            <span class="input-group-addon">
                                                <i class="glyphicon glyphicon-lock"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox">Lembre meu usuário.</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="button" class="btn btn-default btn-lg btn-block" value="ENTRAR" onclick="btn_logar()">
                                    </div>
                                </div>
                            </div>
                       </form> 
</div>
                </div>

            </div>
        </div>
    </div>
    <!--MENSAGEM-->

    <!--SCRIPTS-->
    <script src="/Scripts/jquery-2.2.3.min.js"></script>
    <script src="/Scripts/bootstrap.min.js"></script>
    <script src="/Scripts/jquery.validate.js"></script>
    <script src="/Scripts/jquery.validate.unobtrusive.js"></script>
    <script src="/Scripts/toastr.min.js"></script>
   <!-- <script src="~/Content/js/menu.js"></script> -->
    <script src="/Scripts/jQuery-Plugin-For-Creating-Loading-Overlay-with-CSS3-Animations-waitMe/waitMe.min.js"></script>
    
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="/Scripts/jquery.quicksearch.js"></script>
    <script src="/Scripts/jquery.multi-select.js"></script>
    <script>
        // run pre selected options
        $(document).ready(configurarGerais);

        function configurarGerais() {
            var lista;

            $('#Descricao').keyup(function () {
                var length = $(this).val().length;
                var length = maxLength - length;
                $('#chars').text(length);
            });

            $('#select-all').click(function () {
               /*
                console.log("Teste 05");
                console.log($("#selectableHeader").val().length);
                */ 
                if ($("#selectableHeader").val().length == 0) {
                    //console.log("#ableHeader");
                    $('#SelectedObservador').multiSelect('select_all');
                } else {
                    console.log("INICIOU" + "   " + $("#selectableHeader").val().toUpperCase());
                    var lista = $("#SelectedObservador>option").map(function () { if ($(this).text().toUpperCase().includes($("#selectableHeader").val().toUpperCase())) { return $(this).val(); } });
                    //console.log(lista);
                    $('#SelectedObservador').multiSelect('select', lista);
                    $('#SelectedObservador').multiSelect('refresh');
                }

                return false;
            });

            $('#deselect-all').click(function () {
                console.log("Teste 06");
                console.log("deselect-all");

                if ($("#selectionHeader").val().length == 0) {

                    $('#SelectedObservador').multiSelect('deselect_all');
                } else {
                    console.log("INICIOU" + "   " + $("#selectionHeader").val().toUpperCase());
                    var lista = $("#SelectedObservador>option").map(function () { if ($(this).text().toUpperCase().includes($("#selectionHeader").val().toUpperCase())) { return $(this).val(); } });
                    $('#SelectedObservador').multiSelect('deselect', lista);
                    $('#SelectedObservador').multiSelect('refresh');
                }

                return false;
            });

            $('.searchable').multiSelect({

                selectableHeader: "<input type='text' id='selectableHeader' class=' input-lg  form-control' autocomplete='off' placeholder='Pesquisa : \"Dani...\"'>",
                selectionHeader: "<input type='text'  id='selectionHeader' class=' input-lg  form-control' autocomplete='off' placeholder='Pesquisa : \"Rodr...\"'>",
                afterInit: function (ms) {
                    console.log("Teste 01");
                    var that = this,
                        $selectableSearch = that.$selectableUl.prev(),
                        $selectionSearch = that.$selectionUl.prev(),
                        selectableSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selectable:not(.ms-selected)',
                        selectionSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selection.ms-selected';

                    that.qs1 = $selectableSearch.quicksearch(selectableSearchString)
                        .on('keydown', function (e) {
                            console.log("Teste 07");
                            if (e.which === 40) {
                                that.$selectableUl.focus();
                                return false;
                            }
                        });

                    that.qs2 = $selectionSearch.quicksearch(selectionSearchString)
                        .on('keydown', function (e) {
                            console.log("Teste 08");
                            if (e.which == 40) {
                                that.$selectionUl.focus();
                                return false;
                            }
                        });
                },
                afterSelect: function () {
                    console.log("Teste 02");
                    this.qs1.cache();
                    this.qs2.cache();
                },
                afterDeselect: function () {
                    console.log("Teste 03");
                    this.qs1.cache();
                    this.qs2.cache();
                }
            });



        }

        function addAcompanhamento() {
            var options = {};
            options = { percent: 50 };
            //$("#divAddAcompanhando").hide(selectedEffect, options, 1000);
            $("#divAddAcompanhando").removeAttr("style").hide().fadeIn();
        }


        function historico() {
            var selectedEffect = "blind";
            var options = {};
            options = { percent: 50 };

            if ($("#btnHistorico").attr('class') == "glyphicon glyphicon-resize-small") {
                $("#btnHistorico").removeClass("glyphicon glyphicon-resize-small");
                $("#btnHistorico").addClass("glyphicon glyphicon-resize-full");
                $("#effect").removeAttr("style").hide().fadeIn();
            } else

                if ($("#btnHistorico").attr('class') == "glyphicon glyphicon-resize-full") {
                    $("#btnHistorico").removeClass("glyphicon glyphicon-resize-full");
                    $("#btnHistorico").addClass("glyphicon glyphicon-resize-small");
                    $("#effect").hide(selectedEffect, options, 1000);
                }
        }





                /*
                $( function() {

                    function runEffect() {
                        // get effect type from
                        // Most effect types need no options passed by default
                        var options = {};
                        // some effects have required parameters
                        if ( selectedEffect === "scale" ) {
                            options = { percent: 50 };
                        } else if ( selectedEffect === "size" ) {
                function historico() {
                    var selectedEffect = "blind";
                    var options = {};
                    options = { percent: 50 };

                    if ($("#btnHistorico").attr('class') == "glyphicon glyphicon-resize-small") {
                        $("#btnHistorico").removeClass("glyphicon glyphicon-resize-small");
                        $("#btnHistorico").addClass("glyphicon glyphicon-resize-full");
                        $("#effect").removeAttr("style").hide().fadeIn();
                    } else

                        if ($("#btnHistorico").attr('class') == "glyphicon glyphicon-resize-full") {
                            $("#btnHistorico").removeClass("glyphicon glyphicon-resize-full");
                            $("#btnHistorico").addClass("glyphicon glyphicon-resize-small");
                            $("#effect").hide(selectedEffect, options, 1000);
                        }

                }

                $(function () {

                    function runEffect() {
                        // get effect type from


                        // Most effect types need no options passed by default
                        var options = {};
                        // some effects have required parameters
                        if (selectedEffect === "scale") {
                            options = { percent: 50 };
                        } else if (selectedEffect === "size") {
                            options = { to: { width: 200, height: 60 } };
                        }

                        // Run the effect
                        $( "#effect" ).hide( selectedEffect, options, 1000 );
                    };

                     // Callback function to bring a hidden box back
                    function callback() {
                        setTimeout(function() {
                            $( "#effect" ).removeAttr( "style" ).hide().fadeIn();
                        }, 1000 );
                        $("#effect").hide(selectedEffect, options, 1000);
                    };

                    // Callback function to bring a hidden box back
                    function callback() {
                        setTimeout(function () {
                            $("#effect").removeAttr("style").hide().fadeIn();
                        }, 1000);
                    };

                    // Set effect from select menu value
                    $("#button").on("click", function () {
                        alert("FDP");
                        runEffect();
                    });
                });

                        runEffect();
                    });
                });
                 */
    </script>

    <script src="/Scripts/menu.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            abriModal();
            ServidorMsg();
        });

        function abriModal() {
            var temp = '';
            if (temp.length > 0) {
                //$("#conteudoModal").load("../Home/LoginModal", function () {
                //    $("#loginModal").modal('show');
                //});
                $("#loginModal").modal('show');
                $('.modal-content').css("width", 400);
                $('#loginModal').css("margin-left", $(window).width() - 400);              
            }
        }

        function ServidorMsg() {
            var lmsg = null;
            if (lmsg != null) {
                lmsg.forEach(function (item) { 
                    console.log(item);
                    toastr.options = {
                        "closeButton": item.CloseButton,
                        "debug": false,
                        "newestOnTop": false,
                        "progressBar": item.ProgressBar,
                        "positionClass": item.Posicao,
                        "preventDuplicates": false,
                        "onclick": null,
                        "showDuration": "600",
                        "hideDuration": "2000",
                        "timeOut": item.TimeOut,
                        "extendedTimeOut": "1000",
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
                    }
                    console.log(item.Tipo + " " + item.Msg + " " + item.Titulo);
                    toastr[item.Tipo](item.Msg,item.Titulo);
                })
            }
        }

        function btn_logar() {
            var login = $("#Login").val();
            var senha = $("#Senha").val();
            
            $.ajax({
                url: "/Home/loginModal",
                method: "POST",
                data: { login: login, senha: senha },
                success: tratarRetorno
            });

            function tratarRetorno(result) {
                toastr.options = {
                    "closeButton": true,
                    "debug": false,
                    "newestOnTop": false,
                    "progressBar": false,
                    "positionClass": "toast-bottom-center",
                    "preventDuplicates": false,
                    "onclick": null,
                    "showDuration": "600",
                    "hideDuration": "2000",
                    "timeOut": "5000",
                    "extendedTimeOut": "1000",
                    "showEasing": "swing",
                    "hideEasing": "linear",
                    "showMethod": "fadeIn",
                    "hideMethod": "fadeOut"
                }
                toastr[result.tipo](result.msg,result.titulo)
                if (result.logado == 1) {
                    $("#Login").val("");
                    $("#Senha").val("");
                    $('#loginModal').modal('toggle');
                }
                else {
                    $("#Senha").val("");
                }
            }
        }

    </script>

<!-- Visual Studio Browser Link -->
<script type="application/json" id="__browserLink_initializationData">
    {"appName":"Chrome","requestId":"275f988cad40425b8544edad3c988235"}
</script>
<script type="text/javascript" src="http://localhost:52019/b6b8f9dc6ce540e38ce49fdcf994b5c0/browserLink" async="async"></script>
<!-- End Browser Link -->



</body>
</html>