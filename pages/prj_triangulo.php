<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lado1 = (float) $_POST["lado1"];
    $lado2 = (float) $_POST["lado2"];
    $lado3 = (float) $_POST["lado3"];

    $resultado = "";

    // Verifica se os lados formam um triângulo válido
    if (($lado1 + $lado2 > $lado3) && 
        ($lado1 + $lado3 > $lado2) && 
        ($lado2 + $lado3 > $lado1)) {
        
        // Classificação
        if ($lado1 == $lado2 && $lado2 == $lado3) {
            $resultado = "Triângulo Equilátero (todos os lados iguais).";
        } elseif ($lado1 == $lado2 || $lado1 == $lado3 || $lado2 == $lado3) {
            $resultado = "Triângulo Isósceles (dois lados iguais).";
        } else {
            $resultado = "Triângulo Escaleno (todos os lados diferentes).";
        }
    } else {
        $resultado = "Os valores informados NÃO formam um triângulo válido.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h2>Resultado</h2>
        <div class="resultado">
            <p><?= $resultado ?></p>
        </div>
        <br>
        <a href="../index.html"><button>Voltar</button></a>
    </div>
</body>
</html>
