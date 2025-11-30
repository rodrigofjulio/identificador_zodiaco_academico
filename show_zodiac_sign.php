<?php include('layouts/header.php'); ?>
<?php
function mmdd($dateStr) {
    // expects YYYY-MM-DD or dd/mm/YYYY or similar; try to parse flexible
    if(strpos($dateStr,'-') !== false) {
        $parts = explode('-', $dateStr);
        // yyyy-mm-dd
        $d = intval($parts[2]); $m = intval($parts[1]);
    } else {
        $parts = explode('/', $dateStr);
        $d = intval($parts[0]); $m = intval($parts[1]);
    }
    return $m*100 + $d;
}

if(!isset($_POST['data_nascimento'])) {
    echo '<div class="card"><div class="card-body text-center">Data não informada. <a href="index.php">Voltar</a></div></div></div></body></html>';
    exit;
}

$data_nasc = $_POST['data_nascimento'];
$valor = mmdd($data_nasc);

$xml = simplexml_load_file("signos.xml");
$found = null;
foreach($xml->signo as $s) {
    $inicio = mmdd((string)$s->dataInicio);
    $fim = mmdd((string)$s->dataFim);
    if($inicio <= $fim) {
        if($valor >= $inicio && $valor <= $fim) { $found = $s; break; }
    } else {
        // range passa pelo ano novo, ex: 22/12 - 19/01
        if($valor >= $inicio || $valor <= $fim) { $found = $s; break; }
    }
}

if(!$found) {
    echo '<div class="card"><div class="card-body text-center">Não foi possível determinar seu signo. <a href="index.php">Voltar</a></div></div></div></body></html>';
    exit;
}

// Escolhe a classe de acordo com o elemento
$elemento = strtolower((string)$found->elemento);
$elementClass = "element-".str_replace(' ', '-', $elemento);
?>
<div class="card w-100 <?php echo $elementClass; ?>" style="max-width:900px;">
  <div class="card-body text-center">
    <h2 class="card-title"><?php echo $found->signoNome; ?></h2>
    <p class="mb-1"><strong>Período:</strong> <?php echo $found->dataInicio . " — " . $found->dataFim; ?></p>
    <p class="mb-3"><strong>Elemento:</strong> <?php echo $found->elemento; ?></p>
    <p class="lead"><?php echo $found->descricao; ?></p>
    <a class="btn btn-outline-secondary mt-3" href="index.php">Voltar</a>
  </div>
</div>
</div>
</body>
</html>
