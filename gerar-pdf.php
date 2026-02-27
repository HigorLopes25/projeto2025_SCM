<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;

$data = json_decode(file_get_contents("php://input"), true);

$mes = (int)$data['mes'];
$ano = (int)$data['ano'];
$conteudos = $data['conteudos'];

$logo = $data['logo'];
$logoPath = __DIR__ . '/' . $logo;

/* ===== NOME DA EMPRESA ===== */
$nomeEmpresa = pathinfo($logo, PATHINFO_FILENAME);
$nomeEmpresa = str_replace(['-', '_'], ' ', $nomeEmpresa);
$nomeEmpresa = ucwords($nomeEmpresa);

/* ===== BASE64 DA LOGO ===== */
$logoBase64 = '';
if (file_exists($logoPath)) {
  $tipo = pathinfo($logoPath, PATHINFO_EXTENSION);
  $dados = file_get_contents($logoPath);
  $logoBase64 = 'data:image/' . $tipo . ';base64,' . base64_encode($dados);
}

/* ===== MESES ===== */
$nomeMes = [
  1=>'JANEIRO',2=>'FEVEREIRO',3=>'MARÇO',4=>'ABRIL',
  5=>'MAIO',6=>'JUNHO',7=>'JULHO',8=>'AGOSTO',
  9=>'SETEMBRO',10=>'OUTUBRO',11=>'NOVEMBRO',12=>'DEZEMBRO'
];

$nomeArquivo = iconv(
  'UTF-8',
  'ASCII//TRANSLIT',
  "{$nomeEmpresa}_{$nomeMes[$mes]}_{$ano}.pdf"
);

/* ===== TEXTO DO RODAPÉ ===== */
$rodapeTexto = "
Todos os <span class='rodape-verde'>artigos e materiais serão divulgados nas redes sociais</span> e enviados 
<span class='rodape-azul'>via e-mail</span> para os leads (conforme segmentação).
<span class='rodape-vermelho'>Mídia paga: os anúncios serão realizados conforme a segmentação definida,</span> 
visando a aquisição de leads mais qualificados. Os resultados serão enviados após a aplicação das estratégias,
através de relatórios dos anúncios ativos (Meta Ads e/ou Google Ads).
";

/* ===== ORGANIZA CONTEÚDOS ===== */
$mapa = [];
foreach ($conteudos as $c) {
  $mapa[(int)$c['dia']][] = $c;
}

$diasMes = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);

/* ===== HTML ===== */
$html = "
<style>

@page {
  size: A4 landscape;
  margin: 14px;
}

* {
  page-break-after: avoid !important;
  page-break-before: avoid !important;
  page-break-inside: avoid !important;
}


html, body {
  height: 100%;
  overflow: hidden;
}

* {
  box-sizing: border-box;
}

body {
  font-size: 11px;
  color: #111;
}

/* ===== TÍTULO ===== */
.titulo {
  font-weight: bold;
  font-size: 40px;
  margin-bottom: 18px;
  white-space: nowrap;
}

.titulo span { color: #232323; }

/* ===== CALENDÁRIO ===== */
table {
  width: 100%;
  border-collapse: collapse;
  table-layout: fixed;
  margin-bottom: 6px;
}

th {
  text-align: left;
  font-size: 11px;
  padding-bottom: 6px;
  border-bottom: 1px solid #bbb;
  color: #555;
}

td {
  vertical-align: top;
  min-height: 72px;
  padding: 6px;
  border-bottom: 1px solid #ddd;
  overflow: hidden;
}

table, tr, td, .rodape {
  page-break-inside: avoid !important;
}

.dia {
  font-size: 12px;
  margin-bottom: 4px;
}

/* ===== CARDS ===== */
.card {
  border-radius: 5px;
  font-size: 8px;          /* ↓ menor */
  padding: 3px;            /* ↓ menor */
  margin-bottom: 3px;      /* ↓ menor */
  line-height: 1.2;
}


.card.conteudo { background: #e0f6da; color: #1aa800; }
.card.email { background: #e2ecf6; color: #005aae; }
.card.info { background: #f4f3c3; color: #da9100; }

/* ===== TAGS ===== */
.tag {
  font-size: 9px;
  font-weight: 600;
  padding: 2px 6px;
  border-radius: 4px;
  margin-bottom: 2px;
}

.tag-post,
.tag-blog,
.tag-post-blog {
  background: #00b141;
  color: #dcfce7;
}

.tag-post-blog { font-size: 9.5px; }

/* ===== RODAPÉ ===== */
.rodape {
  margin-top: 6px;
  padding-top: 6px;
  border-top: 1px dashed #999;
}


.rodape-table { width: 100%; }

.rodape-texto {
  width: 40%;
  font-size: 11px;
  line-height: 1.35;
}

.rodape-logo {
  width: 30%;
  text-align: right;
}

.rodape-logo img {
  max-height: 90px;
  max-width: 100%;
}

.rodape-verde { color: #1aa800 !important; font-weight: 600; }
.rodape-azul { color: #005aae !important; font-weight: 600; }
.rodape-vermelho { color: #ff0000 !important; font-weight: 600; }
</style>
";

/* ===== TÍTULO ===== */
$html .= "
<div class='titulo'>
  <span>" . str_pad($mes, 2, '0', STR_PAD_LEFT) . "</span>
  <span>{$nomeMes[$mes]}</span>
  <span>$ano</span>
</div>
";

/* ===== CALENDÁRIO (DOM → SAB) ===== */
$html .= "<table>
<tr>
  <th>DOM</th>
  <th>SEG</th>
  <th>TER</th>
  <th>QUA</th>
  <th>QUI</th>
  <th>SEX</th>
  <th>SÁB</th>
</tr>
<tr>";

$primeiroDia = new DateTime("$ano-$mes-01");
$inicioSemana = (int)$primeiroDia->format('w'); // 0 = domingo

$coluna = 0;

/* células vazias antes do dia 1 */
for ($i = 0; $i < $inicioSemana; $i++) {
  $html .= "<td></td>";
  $coluna++;
}

/* dias do mês */
for ($dia = 1; $dia <= $diasMes; $dia++) {

  $html .= "<td><div class='dia'>$dia</div>";

  if (isset($mapa[$dia])) {
    foreach ($mapa[$dia] as $item) {

      $tagHtml = '';
      if ($item['tipo'] === 'conteudo' && !empty($item['canais'])) {

        $temPost = in_array('social', $item['canais']);
        $temBlog = in_array('blog', $item['canais']);

        if ($temPost && $temBlog) {
          $tagHtml = "<div class='tag tag-post-blog'>Post + Blog</div>";
        } elseif ($temPost) {
          $tagHtml = "<div class='tag tag-post'>Post</div>";
        } elseif ($temBlog) {
          $tagHtml = "<div class='tag tag-blog'>Blog</div>";
        }
      }

      $html .= "
        <div class='card {$item['tipo']}'>
          $tagHtml
          {$item['texto']}
        </div>
      ";
    }
  }

  $html .= "</td>";
  $coluna++;

  if ($coluna % 7 === 0 && $dia < $diasMes) {
    $html .= "</tr><tr>";
  }
}

$html .= "</tr></table>";

/* ===== RODAPÉ ===== */
$html .= "
<div class='rodape'>
  <table class='rodape-table'>
    <tr>
      <td class='rodape-texto'>$rodapeTexto</td>
      <td class='rodape-logo'><img src='$logoBase64'></td>
    </tr>
  </table>
</div>
";

/* ===== GERA PDF ===== */
$pdf = new Dompdf(['defaultFont' => 'DejaVu Sans']);
$pdf->set_option('isRemoteEnabled', true);
$pdf->set_option('isHtml5ParserEnabled', true);
$pdf->loadHtml($html);
$pdf->setPaper('A4', 'landscape');
$pdf->render();

/* ===== DOWNLOAD ===== */
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="'.$nomeArquivo.'"');
echo $pdf->output();
