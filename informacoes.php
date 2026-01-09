<?php
// php aberto
$cod = $_POST["codigo"];
$dat = $_POST["data_da_entrega"];
$dat2 = $_POST["data_de_validade"];
$prod = $_POST["produto"];
$quant = $_POST["quantidade"];

echo "Código: " . htmlspecialchars($cod) . " !<br>";
echo "Produto: " . htmlspecialchars($prod) . " !<br>";
echo "Data da entrega: " . htmlspecialchars($dat) . " !<br>";
echo "Quantidade: " . htmlspecialchars($quant) . " !<br>";
echo "Data de validade: " . htmlspecialchars($dat2) . "! <br>";
//php fechado
