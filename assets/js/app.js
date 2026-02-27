let conteudos = [];
let editIndex = null;

/* ===== TROCA DE ABAS ===== */
function mostrarAba(tipo) {
  document.querySelector('.aba-form').style.display =
    tipo === 'form' ? 'block' : 'none';

  document.querySelector('.aba-massa').style.display =
    tipo === 'massa' ? 'block' : 'none';
}

/* ===== TOGGLE CANAIS ===== */
function toggleCanais() {
  const tipo = document.getElementById('tipo').value;
  document.getElementById('canais').style.display =
    tipo === 'conteudo' ? 'flex' : 'none';

  if (tipo === 'email') {
    document.getElementById('texto').value =
      'Disparo de E-mail com nossos próximos artigos do Blog';
  }
}

/* ===== RENDER LISTA ===== */
function renderLista() {
  const lista = document.getElementById('lista');
  lista.innerHTML = '';

  conteudos.forEach((item, index) => {
    let badge = '';

    if (item.tipo === 'email') badge = ' (Email)';
    if (item.canais?.includes('social') && item.canais?.includes('blog')) badge = ' (Post + Blog)';
    else if (item.canais?.includes('social')) badge = ' (Post)';
    else if (item.canais?.includes('blog')) badge = ' (Blog)';

    lista.innerHTML += `
      <li>
        <div>
          <strong>Dia ${item.dia}</strong>${badge}<br>
          <span>${item.texto}</span>
        </div>
        <div class="actions">
          <button onclick="editar(${index})">Editar</button>
          <button class="danger" onclick="excluir(${index})">Excluir</button>
        </div>
      </li>
    `;
  });
}

/* ===== ADICIONAR MANUAL ===== */
function adicionar() {
  const dia = Number(document.getElementById('dia').value);
  const tipo = document.getElementById('tipo').value;
  const texto = document.getElementById('texto').value;

  if (!dia || !texto) return alert('Preencha o dia e o texto');

  let canais = [];
  if (tipo === 'conteudo') {
    document.querySelectorAll('#canais input:checked')
      .forEach(c => canais.push(c.value));
  }

  const item = { dia, tipo, texto, canais };

  if (editIndex !== null) {
    conteudos[editIndex] = item;
    editIndex = null;
  } else {
    conteudos.push(item);
  }

  limparFormulario();
  renderLista();
}

/* ===== EDITAR ===== */
function editar(index) {
  const item = conteudos[index];
  editIndex = index;

  document.getElementById('dia').value = item.dia;
  document.getElementById('tipo').value = item.tipo;
  document.getElementById('texto').value = item.texto;

  toggleCanais();

  document.querySelectorAll('#canais input').forEach(c => {
    c.checked = item.canais?.includes(c.value);
  });

  mostrarAba('form');
}

/* ===== EXCLUIR ===== */
function excluir(index) {
  if (!confirm('Deseja excluir este item?')) return;
  conteudos.splice(index, 1);
  renderLista();
}

/* ===== LIMPAR FORM ===== */
function limparFormulario() {
  document.getElementById('dia').value = '';
  document.getElementById('texto').value = '';
  document.querySelectorAll('#canais input').forEach(c => c.checked = false);
  editIndex = null;
}

/* ===== IMPORTAÇÃO EM MASSA ===== */
function importarDadosEmMassa() {
  const texto = document.getElementById('dadosMassa').value;
  if (!texto.trim()) return alert('Cole os dados primeiro');

  texto.split('\n').forEach(linha => {
    linha = linha.trim();
    if (!linha || linha.startsWith('___')) return;

    const diaMatch = linha.match(/^(\d{1,2})/);
    if (!diaMatch) return;
    const dia = Number(diaMatch[1]); // remove zero à esquerda

    let tipo = 'conteudo';
    let canais = [];

    if (linha.includes('[EMAIL]')) tipo = 'email';
    if (linha.includes('[POST + BLOG]')) canais = ['social', 'blog'];
    else if (linha.includes('[POST]')) canais = ['social'];
    else if (linha.includes('[BLOG]')) canais = ['blog'];

    const textoLimpo = linha
      .replace(/^(\d{1,2})/, '')
      .replace(/\[.*?\]/g, '')
      .trim();

    conteudos.push({ dia, tipo, texto: textoLimpo, canais });
  });

  document.getElementById('dadosMassa').value = '';
  renderLista();
  alert('Conteúdos importados com sucesso!');
}

/* ===== GERAR PDF ===== */
function gerarPDF() {
  fetch('gerar-pdf.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      mes: document.getElementById('mes').value,
      ano: document.getElementById('ano').value,
      conteudos,
      logo: document.getElementById('logo').value
    })
  })
  .then(res => res.blob())
  .then(blob => {
    const url = window.URL.createObjectURL(blob);
    window.open(url);
  });
}

document.addEventListener('DOMContentLoaded', renderLista);
