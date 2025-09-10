<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício: Financiamento de Veículos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" method="post">
        <label for="">Modelo do veículo:  </label><br>
        <input type="text" placeholder= "Digite o modelo do veículo"      name="modelo">       <br>

        <label for="">Valor a financiar:  </label><br>
        <input type="text" placeholder= "Digite o valor a ser financiado" name="valorInicial"> <br>

        <label for="">Número de parcelas: </label><br>
        <input type="text" placeholder= "Digite o numero de parcelas"     name="qtdParcelas">  <br>

        <label for="">Taxa de juros (%):  </label><br>
        <input type="text" placeholder= "Digite o valor da taxa de juros" name="juros">        <br>

        <br>

        <input type="submit" name = "btn"  value = "Enviar">
        <input type="reset"  name = "btn2" value = "Cancelar">
        
    </form>
</body>
</html>

<?php
if(isset($_POST['btn'])){
$modelo = $_POST['modelo'];
$valorInicial = $_POST['valorInicial'];
$qtdParcelas = $_POST['qtdParcelas'];
$juros = $_POST['juros'];

$valorTotal = $valorInicial;

for($i = 1; $i <= $qtdParcelas; $i++){
    $valorTotal += $valorTotal * ($juros/100);
    $valorFinal = $valorTotal/$qtdParcelas;
}

echo "<br>";
echo "Modelo do veículo: {$modelo} <br>";
echo "Valor a financiar: {$valorInicial} <br>";
echo "Numero de parcelas: {$qtdParcelas} <br>";
echo "Valor da taxa de juros: {$juros}% <br>";
echo "Valor total do financiamento: {$valorTotal} <br>";
echo "Valor final da parcela: {$valorFinal} <br>";

}
?>

