<?php
function lerDados(String $arquivo) :array {
    //variavel que conterá os dados do arquivo dados.json
    $dados = [];
    if(file_exists($arquivo)){//verifica se o arquivo existe
        //ler dados dentro do arquivo passado por parâmetro
        $extrairDados = file_get_contents($arquivo);
        //preenche a variável dados com os dados do arquivo passado
        //e transforma esses dados em array associativo
        $dados = json_decode($extrairDados, true);
    }
    return $dados;
}
// Função para salvar um novo registro
function salvarDados(array $dadosCadastro, $id):String {
    $msg = "";
    //le dados dentro do arquivo e guarda na variavel
    $dados = lerDados("dados.json");
    //adiciona dados registro dentro da variavel que já contem os dados anteriores
    if($id >= 0) {
        $msg = "Atualizado com sucesso!";
        $dados[$id] = $dadosCadastro;
    } else {
        $msg = "Cadastrado com sucesso!";
        $dados[] = $dadosCadastro;
    }
    //salva novamente os dados com novo registro dentro do arquivo dados.json
    $verifica = file_put_contents("dados.json", json_encode($dados));
    if($verifica) {
        return $msg;
    } else {
        return "Erro ao salvar";
    }
}