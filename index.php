<?php

// 1. Miau, Mundo!

echo "<h2>1. Miau, Mundo!</h2>";
echo "Miau, mundo!<br><br>";



// 2. Identidade Felina

echo "<h2>2. Identidade Felina</h2>";

$nome = "chico";

echo "O nome do gato é: " . $nome . "<br><br>";


// 3. Contador de Sachês

echo "<h2>3. Contador de Sachês</h2>";

$sachesFrango = 5;
$sachesPeixe = 3;
$total = $sachesFrango + $sachesPeixe;

echo "Total de sachês: " . $total . "<br><br>";


// 4. Nome Completo (Concatenação)

echo "<h2>4. Nome Completo</h2>";

$primeiroNome = "chico";
$sobrenome = "alves";

echo "Nome completo: " . $primeiroNome . " " . $sobrenome . "<br><br>";



// 5. Hora do Lanche (If)

echo "<h2>5. Hora do Lanche</h2>";

$estaComFome = true;

if ($estaComFome) {
    echo "Hora de miar por comida!";
} else {
    echo "Hora de tirar uma soneca";
}

echo "<br><br>";

// 6. att

echo "<h2>6. Verificador de Idade</h2>";

$idadeGato = 8;

if ($idadeGato > 7) {
    echo "O gato é Sênior.";
} else {
    echo "O gato é Jovem.";
}

echo "<br><br>";

// 7. att

echo "<h2>7. Lista de Compras</h2>";

$favoritos = [
    "Ratinho de borracha",
    "Caixa de papelão",
    "Catnip"
];

echo "Segundo item: " . $favoritos[1] . "<br><br>";


// 8. Função de Ronronar

echo "<h2>8. Função de Ronronar</h2>";

function fazerCarinho($nomeGato)
{
    return $nomeGato . " está ronronando... Purrr!";
}

echo fazerCarinho("chico");

?>