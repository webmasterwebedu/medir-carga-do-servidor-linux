<?php
// Função para obter a carga média
function getLoadAverage() {
    // Obtém a carga média usando o comando uptime
    $load = sys_getloadavg();
    return $load;
}

// Obtém a carga média
$loadAverage = getLoadAverage();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="refresh" content="120"> <!-- Atualiza a cada 30 segundos -->
    <title>Carga Média do Servidor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            color: #333;
        }
    </style>
</head>
<body>    <div align="center">
    <img src="https://webedu.com.br/wp/wp-content/uploads/2012/11/logo_webedu_g3.png"><br />

<h1>Carga Média do Servidor</h1> 
<p>√  1 Minuto: <?php echo $loadAverage[0]; ?></p>
<p>√  5 Minutos: <?php echo $loadAverage[1]; ?></p>
<p>√   15 Minutos: <?php echo $loadAverage[2]; ?></p><br />
<br />Acima de    ---><strong>25.00</strong> <---   O servidor requer aten&ccedil;&atilde;o<br />
<?php 

        if($loadAverage[0] >= 25){  

            print"<img src='https://www.showeb.com.br/luzHI.png'>"; // essa confição mostra o alerta vermelho;
            }else{
             print"<img src='https://www.showeb.com.br/luzOK.png'>"; // Aqui fica mostrando que esta tudo bem;
            }

?>
    </div>
</body>
</html>



