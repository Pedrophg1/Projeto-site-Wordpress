<?php
$base = '';

$nav = [
    ['label' => 'A CODISE', 'href' => '#codise', 'items' => ['Quem somos', 'Diretoria', 'Planejamento']],
    ['label' => 'INVESTIDOR', 'href' => '#investidor', 'items' => ['Atendimento', 'Incentivos', 'Projetos']],
    ['label' => 'NOTICIAS', 'href' => '#noticias', 'items' => ['Institucional', 'Eventos', 'Comunicados']],
    ['label' => 'SERVICOS', 'href' => '#servicos', 'items' => ['Processos', 'Licitacoes', 'Ouvidoria']],
    ['label' => 'TRANSPARENCIA', 'href' => '#transparencia', 'items' => ['Documentos', 'Contratos', 'Relatorios']],
    ['label' => 'SERGIPE', 'href' => '#sergipe', 'items' => ['Logistica', 'Distritos', 'Oportunidades']],
    ['label' => 'CONTATO', 'href' => '#contato', 'items' => ['Telefones', 'Endereco', 'Fale conosco']],
];

$news = [
    [
        'tag' => 'Infraestrutura',
        'title' => 'CODISE reforca a estrutura dos distritos industriais',
        'text' => 'Conteudo e imagens aproveitados do acervo existente do site original.',
        'image' => '/wp-content/uploads/2019/08/Disttrito-Industrial-SImão-Dias-940x400.jpg',
    ],
    [
        'tag' => 'Institucional',
        'title' => 'Nova apresentacao organiza informacoes para o investidor',
        'text' => 'A experiencia local aproxima o visual do Angular sem perder a base WordPress/PHP.',
        'image' => '/wp-content/uploads/2019/08/Codise_site_estrutura-01-940x400.png',
    ],
    [
        'tag' => 'Transparencia',
        'title' => 'Documentos publicos ficam em canais diretos de consulta',
        'text' => 'Atalhos levam para arquivos reais encontrados no pacote do CODISESITE.',
        'image' => '/wp-content/uploads/2019/01/04122018-Visita-Governador-Hydra-940x400.jpeg',
    ],
];

$documents = [
    ['type' => 'PDF', 'title' => 'Regulamento interno de licitacoes e contratos', 'href' => '/wp-content/uploads/2018/11/Regulamento-Interno-de-Licitações-e-Contratos-CODISE-Final-3.pdf'],
    ['type' => 'PDF', 'title' => 'Decreto de criacao da CODISE', 'href' => '/wp-content/uploads/2018/11/Decreto-3353-76-Criacao-Codise.pdf'],
    ['type' => 'PDF', 'title' => 'Estrutura organizacional da CODISE', 'href' => '/wp-content/uploads/2019/08/RESOLUCAO-CONAD-N_-84-2018-ALTERA-A-ESTRUTURA-ORGANIZACIONAL-DA-CODISE.pdf'],
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CODISE Sergipe | Local</title>
  <link rel="stylesheet" href="/local/styles.css">
</head>
<body>
  <header class="site-header" id="topo">
    <div class="header-blue">
      <a class="brand" href="#codise" aria-label="Pagina inicial da CODISE">
        <img src="/wp-content/uploads/2026/05/Design-sem-nome-1.png" alt="CODISE Sergipe">
      </a>

      <form class="search-form" role="search">
        <label class="sr-only" for="searchInput">Pesquisar no site</label>
        <input id="searchInput" type="search" placeholder="Pesquise aqui...">
        <button type="submit" aria-label="Pesquisar">⌕</button>
      </form>

      <div class="access-tools" aria-label="Acessibilidade">
        <button type="button" data-font="up">a+</button>
        <button type="button" data-font="reset">a</button>
        <button type="button" data-font="down">a-</button>
      </div>

      <button class="theme-toggle" type="button" aria-label="Alternar tema" aria-pressed="false">☾</button>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mainNav">
        <span></span><span></span><span></span>
      </button>
    </div>

    <nav id="mainNav" class="main-nav" aria-label="Navegacao principal">
      <?php foreach ($nav as $item): ?>
        <div class="nav-item">
          <a href="<?= $item['href']; ?>"><?= $item['label']; ?></a>
          <div class="submenu">
            <?php foreach ($item['items'] as $child): ?>
              <a href="<?= $item['href']; ?>"><?= $child; ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </nav>
  </header>

  <main>
    <section class="hero-stage" id="codise" aria-label="Destaques principais">
      <article class="hero-slide hero-slide-main" data-search-item>
        <img src="/wp-content/uploads/2026/05/Design-sem-nome-1.png" alt="Distrito industrial em Sergipe">
        <div class="slide-copy">
          <span>Desenvolvimento industrial</span>
          <h1>CODISE conecta Sergipe a novas oportunidades de investimento</h1>
          <p>Uma versao local do CODISESITE, reorganizada para apresentar a companhia, servicos e documentos com a linguagem visual do projeto Angular.</p>
          <div class="hero-actions">
            <a class="btn-primary" href="#investidor">Investir em Sergipe</a>
            <a class="btn-ghost" href="#servicos">Acessar servicos</a>
          </div>
          <div class="hero-metrics" aria-label="Indicadores institucionais">
            <strong>50+</strong><span>anos de desenvolvimento</span>
            <strong>24h</strong><span>canais digitais</span>
          </div>
        </div>
      </article>

      <article class="hero-slide" data-search-item>
        <img src="/wp-content/uploads/2026/05/Design-sem-nome-1.png" alt="Estrutura organizacional da CODISE">
        <div class="slide-copy">
          <span>Governanca</span>
          <h2>Estrutura institucional organizada para consulta</h2>
        </div>
      </article>

      <article class="hero-slide" data-search-item>
        <img src="/wp-content/uploads/2019/01/04122018-Visita-Governador-Hydra-940x400.jpeg" alt="Visita institucional">
        <div class="slide-copy">
          <span>Transparencia</span>
          <h2>Consultas publicas e processos em acesso direto</h2>
        </div>
      </article>

      <div class="slider-dots" aria-hidden="true"><span class="is-active"></span><span></span><span></span></div>
    </section>

    <section class="panel-section" id="investidor">
      <div class="section-title">
        <span>Investidor</span>
        <h2>Areas, incentivos e atendimento em uma experiencia mais clara.</h2>
        <p>Uma porta de entrada organizada para empresas que buscam localizacao, infraestrutura, seguranca institucional e acompanhamento tecnico.</p>
      </div>

      <div class="feature-grid">
        <article class="feature-card accent-blue" data-search-item>
          <img src="/wp-content/uploads/2019/07/codise-1-940x400.png" alt="CODISE Sergipe">
          <div><h3>Atendimento ao investidor</h3><p>Orientacao para abertura, expansao e instalacao de empresas.</p><a href="#contato">Saiba mais</a></div>
        </article>
        <article class="feature-card accent-cyan" data-search-item>
          <img src="/wp-content/uploads/2019/08/Disttrito-Industrial-SImão-Dias-940x400.jpg" alt="Distrito industrial">
          <div><h3>Distritos industriais</h3><p>Mapeamento de areas produtivas e infraestrutura estrategica.</p><a href="#sergipe">Ver areas</a></div>
        </article>
        <article class="feature-card accent-yellow" data-search-item>
          <img src="/wp-content/uploads/2019/08/Codise_site_estrutura-01-940x400.png" alt="Estrutura CODISE">
          <div><h3>Projetos estrategicos</h3><p>Suporte a novas cadeias produtivas e oportunidades em Sergipe.</p><a href="#servicos">Explorar</a></div>
        </article>
      </div>
    </section>

    <section class="news-section" id="noticias">
      <div class="section-title">
        <span>Comunicacao</span>
        <h2>Noticias</h2>
        <p>Atualizacoes sobre acoes, investimentos, infraestrutura e relacionamento com o setor produtivo.</p>
      </div>
      <div class="news-grid">
        <?php foreach ($news as $item): ?>
          <article class="news-card" data-search-item>
            <img src="<?= $item['image']; ?>" alt="<?= htmlspecialchars($item['title'], ENT_QUOTES); ?>">
            <span class="news-tag"><?= $item['tag']; ?></span>
            <h3><?= $item['title']; ?></h3>
            <p><?= $item['text']; ?></p>
            <a href="#noticias">Leia mais</a>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="services-panel" id="servicos">
      <div class="section-title">
        <span>Servicos</span>
        <h2>Canais rapidos</h2>
      </div>
      <div class="services-grid">
        <a href="/protocolo/protocolo.php" data-search-item><strong>Portal de Processos</strong><span>01</span></a>
        <a href="/publicacoes/licitacoes_consultas.php" data-search-item><strong>Licitacoes</strong><span>02</span></a>
        <a href="#documentos" data-search-item><strong>Contratos</strong><span>03</span></a>
        <a href="#contato" data-search-item><strong>Ouvidoria</strong><span>04</span></a>
        <a href="#transparencia" data-search-item><strong>Dados e Indicadores</strong><span>05</span></a>
        <a href="#documentos" data-search-item><strong>Carta de Servicos</strong><span>06</span></a>
      </div>
    </section>

    <section class="split-section" id="sergipe">
      <div>
        <span class="section-kicker">Conheca Sergipe</span>
        <h2>Localizacao, logistica e ambiente favoravel para novos negocios.</h2>
      </div>
      <p>O estado combina acesso estrategico, vocacao produtiva e programas de incentivo para empresas que buscam crescer com seguranca.</p>
    </section>

    <section class="documents-section" id="documentos">
      <div class="section-title">
        <span>Acervo existente</span>
        <h2>Documentos em destaque</h2>
        <p>Links apontam para arquivos reais mantidos em <code>wp-content/uploads</code>.</p>
      </div>
      <div class="documents-list">
        <?php foreach ($documents as $doc): ?>
          <article class="document-row" data-search-item>
            <span class="file-type"><?= $doc['type']; ?></span>
            <div><h3><?= $doc['title']; ?></h3><p>Arquivo recuperado do pacote CODISESITE.</p></div>
            <a href="<?= $doc['href']; ?>" target="_blank" rel="noopener">Abrir</a>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="transparency-section" id="transparencia">
      <div class="link-column">
        <h2>Sistemas</h2>
        <a href="/protocolo/protocolo.php">Portal de Processos</a>
        <a href="/publicacoes/licitacoes_consultas.php">Licitacoes e contratos</a>
        <a href="#documentos">Documentos institucionais</a>
        <a href="#servicos">Dados e indicadores</a>
      </div>
      <div class="link-column">
        <h2>Outros links</h2>
        <a href="#contato">Telefones</a>
        <a href="https://www.se.gov.br" target="_blank" rel="noopener">Governo de Sergipe</a>
        <a href="#documentos">Acesso a informacao</a>
        <a href="#transparencia">Transparencia publica</a>
      </div>
      <div class="contact-card" id="contato">
        <img src="/wp-content/uploads/2019/07/codise-1-300x120.png" alt="CODISE Sergipe">
        <p>Companhia de Desenvolvimento Economico de Sergipe. Desenvolvimento industrial com transparencia, atendimento publico e foco em novos investimentos.</p>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <a class="back-top" href="#topo">Voltar ao topo da pagina</a>
    <p>CODISE Sergipe © 2026. Ambiente local de desenvolvimento.</p>
  </footer>

  <script src="/local/main.js"></script>
</body>
</html>
