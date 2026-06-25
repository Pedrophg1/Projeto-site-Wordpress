
<?php
include_once('conexao.php');

try
{
    $conn = new Connection();
    $db = $conn->openConnection();
    $stmt = $db->prepare("SELECT
																dbo.tb_patrimonio_bem.bemm_ch_bem,
																dbo.tb_patrimonio_bem.bemm_nr_identificacao, dbo.tb_patrimonio_bem.bemm_tx_descricao, dbo.tb_patrimonio_classificacao.clas_tx_descricao, 
																dbo.tb_basico_unidade_funcional.unid_tx_sigla + ' - ' + dbo.tb_basico_unidade_funcional.unid_tx_descricao AS unid_tx_descricao, dbo.tb_patrimonio_tipo_situacao.tpsi_tx_descricao, 
																CAST(dbo.tb_basico_unidade_operacional.unop_nr_numero AS varchar) + ' - ' + dbo.tb_basico_unidade_operacional.unop_tx_descricao AS unop_tx_descricao, 
																dbo.vw_pessoa_funcionario.func_tx_matricula + ' - ' + dbo.vw_pessoa_funcionario.iden_tx_nome_pessoa AS iden_tx_nome_funcionario, dbo.tb_patrimonio_bem_movel.bemo_tx_numero_serie, 
																dbo.tb_patrimonio_bem_movel.bemo_tx_marca, dbo.tb_patrimonio_bem_movel.bemo_tx_modelo, dbo.tb_patrimonio_imagem.imag_im_imagem
																FROM
																dbo.vw_pessoa_funcionario RIGHT OUTER JOIN
																						dbo.tb_basico_unidade_operacional_posicoes RIGHT OUTER JOIN
																						dbo.tb_patrimonio_bem INNER JOIN
																dbo.tb_patrimonio_classificacao ON dbo.tb_patrimonio_bem.clas_ch_classificacao = dbo.tb_patrimonio_classificacao.clas_ch_classificacao INNER JOIN
																dbo.tb_patrimonio_tipo_situacao ON dbo.tb_patrimonio_bem.tpsi_ch_tipo_situacao = dbo.tb_patrimonio_tipo_situacao.tpsi_ch_tipo_situacao LEFT OUTER JOIN
																dbo.tb_patrimonio_imagem ON dbo.tb_patrimonio_bem.bemm_ch_bem = dbo.tb_patrimonio_imagem.bemm_ch_bem LEFT OUTER JOIN
																dbo.tb_patrimonio_bem_movel ON dbo.tb_patrimonio_bem.bemm_ch_bem = dbo.tb_patrimonio_bem_movel.bemm_ch_bem ON 
																dbo.tb_basico_unidade_operacional_posicoes.posi_ch_posicao = dbo.tb_patrimonio_bem_movel.posi_ch_posicao LEFT OUTER JOIN
																dbo.tb_basico_unidade_operacional ON dbo.tb_patrimonio_bem.unop_ch_operacional = dbo.tb_basico_unidade_operacional.unop_ch_operacional ON 
																dbo.vw_pessoa_funcionario.part_ch_participante = dbo.tb_patrimonio_bem.part_ch_participante_func LEFT OUTER JOIN
																dbo.tb_basico_unidade_funcional ON dbo.tb_patrimonio_bem.unid_ch_unidade_funcional = dbo.tb_basico_unidade_funcional.unid_ch_unidade_funcional LEFT OUTER JOIN
																dbo.vw_pessoa_fornecedor ON dbo.tb_patrimonio_bem_movel.part_ch_participante = dbo.vw_pessoa_fornecedor.part_ch_participante
																		WHERE dbo.tb_patrimonio_bem.bemm_nr_identificacao =".$_GET['P']);
    $stmt->execute();
    $results = $stmt->fetchAll();
				$db = $conn->closeConnection();
    
}
catch (PDOException $e)
{
				
    echo "Erro ao listar registros!".$e->getMessage();
}
?>
	<html>
   <head>
				<meta name="viewport" content="width=device-width">
    		<!--<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
						<script src="bootstrap/js/bootstrap.min.js" ></script>-->
						<!--<link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.1.1/css/bootstrap.min.css">-->
						<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.1/js/bootstrap.min.js"></script>
				  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  				<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
				  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">
  				<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
    <meta charset="utf-8">
  		<style>
  html,
body {
  overflow-x: hidden; /* Prevent scroll on narrow devices */
}

body {
  padding-top: 56px;
}

@media (max-width: 767.98px) {
  .offcanvas-collapse {
    position: fixed;
    top: 56px; /* Height of navbar */
    bottom: 0;
    width: 100%;
    padding-right: 1rem;
    padding-left: 1rem;
    overflow-y: auto;
    background-color: var(--gray-dark);
    transition: -webkit-transform .3s ease-in-out;
    transition: transform .3s ease-in-out;
    transition: transform .3s ease-in-out, -webkit-transform .3s ease-in-out;
    -webkit-transform: translateX(100%);
    transform: translateX(100%);
  }
  .offcanvas-collapse.open {
    -webkit-transform: translateX(-1rem);
    transform: translateX(-1rem); /* Account for horizontal padding on navbar */
  }
}

.nav-scroller {
  position: relative;
  z-index: 2;
  height: 2.75rem;
  overflow-y: hidden;
}

.nav-scroller .nav {
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex;
  -ms-flex-wrap: nowrap;
  flex-wrap: nowrap;
  padding-bottom: 1rem;
  margin-top: -1px;
  overflow-x: auto;
  color: rgba(255, 255, 255, .75);
  text-align: center;
  white-space: nowrap;
  -webkit-overflow-scrolling: touch;
}

.nav-underline .nav-link {
  padding-top: .75rem;
  padding-bottom: .75rem;
  font-size: .875rem;
  color: var(--secondary);
}

.nav-underline .nav-link:hover {
  color: var(--blue);
}

.nav-underline .active {
  font-weight: 500;
  color: var(--gray-dark);
}

.text-white-50 { color: rgba(255, 255, 255, .5); }

.bg-purple { background-color: var(--purple); }

.border-bottom { border-bottom: 1px solid #e5e5e5; }

.box-shadow { box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .05); }

.lh-100 { line-height: 1; }
.lh-125 { line-height: 1.25; }
.lh-150 { line-height: 1.5; }

  </style>
</head>
		
  <body class="bg-light">
			<?php
			if (empty($results)){
					echo "<div class='container'><div class='image' align='center'><img src='https://www.codise.se.gov.br/wp-content/uploads/2016/02/logo_site2.png' alt='Codise'></div><br/><div class='alert alert-warning' role='alert'>Não existe nem um produto cadastrado com esse patrimônio: ". $_GET['P']."</div></div>";
				}
			?>
			<?php foreach ($results as $value): ?>
    <main role="main" class="container">
      <div class="d-flex align-items-center p-3 my-3 text-white-50 bg-purple rounded box-shadow">
        <img class="mr-3" src="https://www.codise.se.gov.br/wp-content/uploads/2019/05/p.png" alt="" width="48" height="48">
        <div class="lh-100">
          <h6 class="mb-0 text-white lh-100">Patrimônio - CODISE</h6>
          <small></small>
        </div>
							<div align="right" style="margin-left:70%;"><img class="img-thumbnail" src="https://www.codise.se.gov.br/wp-content/uploads/2016/02/logo_site2.png" alt="Codise"></div>
      </div>
						
						<div class="row">
							<div class="col-lg-8"	>
								<div class="my-3 p-3 bg-white rounded box-shadow">
        <h6 class="border-bottom border-gray pb-2 mb-0">Produtos Patrimôniados</h6>
        <div class="media text-muted pt-3">
          <img data-src="holder.js/32x32?theme=thumb&amp;bg=007bff&amp;fg=007bff&amp;size=1" alt="32x32" class="mr-2 rounded" style="width: 32px; height: 32px;" src="data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2232%22%20height%3D%2232%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2032%2032%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_16899d260c9%20text%20%7B%20fill%3A%23007bff%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A2pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_16899d260c9%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22%23007bff%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2211.546875%22%20y%3D%2216.9%22%3E32x32%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E" data-holder-rendered="true" title="foto">
          <p class="media-body pb-3 mb-0 small lh-125 border-bottom border-gray">
            <strong class="d-block text-gray-dark">Nº Plaqueta: </strong>
												<?php echo $value['bemm_nr_identificacao'];  ?>
          </p>
        </div>
        <div class="media text-muted pt-3">
          <img data-src="holder.js/32x32?theme=thumb&amp;bg=e83e8c&amp;fg=e83e8c&amp;size=1" alt="32x32" class="mr-2 rounded" src="data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2232%22%20height%3D%2232%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2032%2032%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_16899d260d0%20text%20%7B%20fill%3A%23e83e8c%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A2pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_16899d260d0%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22%23e83e8c%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2211.546875%22%20y%3D%2216.9%22%3E32x32%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E" data-holder-rendered="true" style="width: 32px; height: 32px;">
          <p class="media-body pb-3 mb-0 small lh-125 border-bottom border-gray">
            <strong class="d-block text-gray-dark">Descrição do Bem | Marca | Modelo</strong>
												<?php echo $value['bemm_tx_descricao']. ' | '; 
														if ($value['bemo_tx_marca'] != '')
														{
															echo $value['bemo_tx_marca'].' | ';   
														}
														else
														{ 
															echo ' Sem Marca | ';   
														}
														if ($value['bemo_tx_modelo'] != '')
														{
															echo $value['bemo_tx_modelo'];   
														}
														else
														{ 
															echo ' Sem Modelo';   
														}
											?>
          </p>
        </div>
        <div class="media text-muted pt-3">
          <img data-src="holder.js/32x32?theme=thumb&amp;bg=6f42c1&amp;fg=6f42c1&amp;size=1" alt="32x32" class="mr-2 rounded" src="data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2232%22%20height%3D%2232%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2032%2032%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_16899d260d2%20text%20%7B%20fill%3A%236f42c1%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A2pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_16899d260d2%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22%236f42c1%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2211.546875%22%20y%3D%2216.9%22%3E32x32%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E" data-holder-rendered="true" style="width: 32px; height: 32px;">
          <p class="media-body pb-3 mb-0 small lh-125 border-bottom border-gray">
            <strong class="d-block text-gray-dark">Tipo do Bem</strong>
            <?php echo $value['clas_tx_descricao'];?>
          </p>
        </div>
      </div>
							</div>
							<div class="col-lg-4"	>
								<?php if ($value['imag_im_imagem'] != ''):?>
											<img class="img-thumbnail" style="margin-top: 16px;" src="data:image/png;base64,<?= base64_encode($value['imag_im_imagem'])?>">
								<?php else:  echo "<img  class='img-thumbnail' style='margin-top: 16px;' src='https://www.codise.se.gov.br/wp-content/uploads/2019/05/sem_foto.gif'>";  ?>
								<?php endif;?>
								
							</div>
						</div>	
      

      <div class="my-3 p-3 bg-white rounded box-shadow">
        <h6 class="border-bottom border-gray pb-2 mb-0">Unidade Funcional:</h6><?php echo $value['unid_tx_descricao']; ?>
        <div class="media text-muted pt-3">
          <img data-src="holder.js/32x32?theme=thumb&amp;bg=007bff&amp;fg=007bff&amp;size=1" alt="32x32" class="mr-2 rounded" src="data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2232%22%20height%3D%2232%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2032%2032%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_16899d260d5%20text%20%7B%20fill%3A%23007bff%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A2pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_16899d260d5%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22%23007bff%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2211.546875%22%20y%3D%2216.9%22%3E32x32%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E" data-holder-rendered="true" style="width: 32px; height: 32px;">
          <div class="media-body pb-3 mb-0 small lh-125 border-bottom border-gray">
            <div class="d-flex justify-content-between align-items-center w-100">
              <strong class="text-gray-dark">Unidade Operacional</strong>
            </div>
            <span class="d-block"><?php echo $value['unop_tx_descricao']; ?></span>
          </div>
        </div>
        <div class="media text-muted pt-3">
          <img data-src="holder.js/32x32?theme=thumb&amp;bg=007bff&amp;fg=007bff&amp;size=1" alt="32x32" class="mr-2 rounded" src="data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2232%22%20height%3D%2232%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2032%2032%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_16899d260d8%20text%20%7B%20fill%3A%23007bff%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A2pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_16899d260d8%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22%23007bff%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2211.546875%22%20y%3D%2216.9%22%3E32x32%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E" data-holder-rendered="true" style="width: 32px; height: 32px;">
          <div class="media-body pb-3 mb-0 small lh-125 border-bottom border-gray">
            <div class="d-flex justify-content-between align-items-center w-100">
                <strong class="text-gray-dark">Funcionário responsável</strong>
            </div>
            <span class="d-block"><?php echo $value['iden_tx_nome_funcionario']; ?></span>
          </div>
        </div>
        <div class="media text-muted pt-3">
          <img data-src="holder.js/32x32?theme=thumb&amp;bg=007bff&amp;fg=007bff&amp;size=1" alt="32x32" class="mr-2 rounded" src="data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2232%22%20height%3D%2232%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2032%2032%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_16899d260d9%20text%20%7B%20fill%3A%23007bff%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A2pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_16899d260d9%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22%23007bff%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2211.546875%22%20y%3D%2216.9%22%3E32x32%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E" data-holder-rendered="true" style="width: 32px; height: 32px;">
          <div class="media-body pb-3 mb-0 small lh-125 border-bottom border-gray">
            <div class="d-flex justify-content-between align-items-center w-100">
              <strong class="text-gray-dark">Situação do Bem</strong>
            </div>
            <span class="d-block"><?php echo $value['tpsi_tx_descricao']; ?></span>
          </div>
        </div>
							 <div class="media text-muted pt-3">
          <img data-src="holder.js/32x32?theme=thumb&amp;bg=007bff&amp;fg=007bff&amp;size=1" alt="32x32" class="mr-2 rounded" src="data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2232%22%20height%3D%2232%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2032%2032%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_16899d260d8%20text%20%7B%20fill%3A%23007bff%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A2pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_16899d260d8%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22%23007bff%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2211.546875%22%20y%3D%2216.9%22%3E32x32%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E" data-holder-rendered="true" style="width: 32px; height: 32px;">
          <div class="media-body pb-3 mb-0 small lh-125 border-bottom border-gray">
            <div class="d-flex justify-content-between align-items-center w-100">
                <strong class="text-gray-dark">Número de série</strong>
            </div>
            <span class="d-block"><?php echo $value['bemo_tx_numero_serie']; ?></span>
          </div>
        </div>
      </div>
    </main>
<?php endforeach  ?>
    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script>window.jQuery || document.write('<script src="../../assets/js/vendor/jquery-slim.min.js"><\/script>')</script>
   	<!--
				<script src="../../assets/js/vendor/popper.min.js"></script>
    <script src="../../dist/js/bootstrap.min.js"></script>
    <script src="../../assets/js/vendor/holder.min.js"></script>-->
    <script src="offcanvas.js"></script>
  

<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" preserveAspectRatio="none" style="display: none; visibility: hidden; position: absolute; top: -100%; left: -100%;"><defs><style type="text/css"></style></defs><text x="0" y="2" style="font-weight:bold;font-size:2pt;font-family:Arial, Helvetica, Open Sans, sans-serif">32x32</text></svg></body></html>