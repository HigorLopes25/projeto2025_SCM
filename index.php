<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Calendário Editorial</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <h1>Calendário</h1>

    <nav class="menu">
      <a class="active" onclick="mostrarAba('form')">Adicionar manual</a>
      <a onclick="mostrarAba('massa')">Dados em massa</a>
      <a>Calendários</a>
      <a>Configurações</a>
    </nav>
  </aside>

  <!-- MAIN -->
  <main class="main">

    <!-- HEADER -->
    <header class="header">
      <h2>Calendário Editorial</h2>
      <button class="btn-primary" onclick="gerarPDF()">Gerar PDF</button>
    </header>

    <!-- CONTROLS -->
    <section class="controls">
      <select id="mes">
        <option value="1">Janeiro</option>
        <option value="2">Fevereiro</option>
        <option value="3">Março</option>
        <option value="4">Abril</option>
        <option value="5">Maio</option>
        <option value="6">Junho</option>
        <option value="7">Julho</option>
        <option value="8">Agosto</option>
        <option value="9">Setembro</option>
        <option value="10">Outubro</option>
        <option value="11">Novembro</option>
        <option value="12">Dezembro</option>
      </select>

      <select id="ano">
        <option value="2026">2026</option>
        <option value="2027">2027</option>
      </select>
    </section>

    <!-- GRID -->
    <section class="grid">

      <!-- FORM MANUAL -->
      <div class="card aba aba-form">
        <h3>Novo item</h3>

        <input type="number" id="dia" placeholder="Dia">

        <select id="tipo" onchange="toggleCanais()">
          <option value="conteudo">Conteúdo</option>
          <option value="email">Disparo de e-mail</option>
          <option value="info">Informação</option>
        </select>

        <input type="text" id="texto" placeholder="Texto / Headline">

        <div id="canais" class="checkboxes">
          <label><input type="checkbox" value="social"> Rede social</label>
          <label><input type="checkbox" value="blog"> Blog</label>
        </div>

        <button class="btn-secondary" onclick="adicionar()">Adicionar</button>
      </div>

      <!-- DADOS EM MASSA -->
      <div class="card aba aba-massa" style="display:none;">
        <h3>Dados em massa</h3>

        <textarea id="dadosMassa" rows="12"
          placeholder="Ex:
09 [NATREB][EMAIL] Disparo de E-mail
18 [NATREB][BLOG] Conteúdo de blog"></textarea>

        <button class="btn-secondary" onclick="importarDadosEmMassa()">
          Importar conteúdos
        </button>
      </div>

      <!-- LISTA -->
      <div class="card">
        <h3>Itens adicionados</h3>
        <ul id="lista" class="lista"></ul>
      </div>

    </section>

    <!-- LOGO -->
    <section class="card">
      <h3>Logo do cliente</h3>

      <select id="logo">
        <?php
          $logos = glob('assets/logos/*.{png,jpg,jpeg}', GLOB_BRACE);
          foreach ($logos as $logo) {
            echo "<option value='$logo'>" . basename($logo) . "</option>";
          }
        ?>
      </select>
    </section>

  </main>
</div>

<script src="assets/js/app.js?v=5"></script>
</body>
</html>
