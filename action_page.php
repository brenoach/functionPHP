<?php
    
    $nomeCompleto = $_POST['nome'];
    $email = $_POST['email'];
    $frase = $_POST['frase'];

    
    $nomeFormatado = ucfirst(strtolower($nomeCompleto));
    $totalCaracteres = strlen($nomeCompleto);
    $partesNome = explode(" ", $nomeCompleto);
    $primeiroNome = $partesNome[0];
    $emailValido = str_contains($email, "@") ? "E-mail válido" : "E-mail inválido";
    $fraseModificada = str_replace("programação", "tecnologia", $frase);
    $fraseInvertida = strrev($fraseModificada);
    $msgAdmin = (strcasecmp($primeiroNome, "admin") == 0) 
                ? "Usuário administrador detectado!" 
                : "Usuário comum";

    // --- DESAFIOS EXTRAS ---
    $nomeMaiusculo = strtoupper($nomeCompleto);
    $fraseCurta = substr($frase, 0, 10);
    $fraseRepetida = str_repeat($frase . " ", 3);
    $contagemLetraA = substr_count(strtolower($frase), "a");


    // EXIBIÇÃO DOS RESULTADOS
    echo "<h2>Funções PHP:</h2>";
    echo "<b>Nome formatado:</b> $nomeFormatado <br>";
    echo "<b>Total de caracteres:</b> $totalCaracteres <br>";
    echo "<b>Primeiro nome:</b> $primeiroNome <br>";
    echo "<b>Status do e-mail:</b> $emailValido <br>";
    echo "<b>Frase modificada:</b> $fraseModificada <br>";
    echo "<b>Frase invertida:</b> $fraseInvertida <br>";
    echo "<b>Status do sistema:</b> $msgAdmin <br>";

    echo "<h3>Desafios Extras:</h3>";
    echo "<b>Maiúsculo:</b> $nomeMaiusculo <br>";
    echo "<b>10 primeiros caracteres:</b> $fraseCurta... <br>";
    echo "<b>Repetição (3x):</b> $fraseRepetida <br>";
    echo "<b>Quantas vezes aparece a letra 'a':</b> $contagemLetraA <br>";

    echo "<br><a href='index.php'>Voltar ao formulário</a>";

?>