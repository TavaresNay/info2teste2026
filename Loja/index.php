<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title> Loja </title>
    <style>
        *{
            margin: 0;
            padding: 0;
            outline: none;
            box-sizing: border-box;
        }
        body{
            font-family: 'Arial', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
 
        hr{
            margin-top: 15px;
            margin-bottom: 15px;
        }
 
        #container{
            width: 400px;
            padding: 20px;
            background: #eeeded;
            border: none;
            border-radius: 20px;
            box-shadow: 3px 5px 10px rgba(0, 0, 0, 0.3);
            display: inherit;
            flex-direction: column;
           
        }
        h1{
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        form{
            width: 100%;
            display: inherit;
            align-items: center;
            flex-direction: column;
            gap: 25px;
        }
        span{
            color: red;
        }
        input{
            height: 40px;
            width: 300px;
            padding: 0 10px;
            border: 1px solid #d8d5d5;
            border-radius: 10px;
            box-shadow: 3px 5px 10px rgba(0, 0, 0, 0.3);
        }
        .buttons-div{
            width: 300px;
            display: flex;
            justify-content: center;
            gap: 20px;            
        }
        .buttons-div button{
            height: 40px;
            width: 100%;
            color: #fff;
            font-weight: bold;
            background: #4a8096;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 3px 5px 10px rgba(0, 0, 0, 0.3);
            transition: .3s ease;
        }
        .buttons-div button:hover{
            transform: translateY(-5px);
            background: #376172;
        }
    </style>
</head>
<body>
    <?php
        include_once "funcoes.php";
        $dados = [];
        $dados = lerDados("dados.json");
        $id = $_GET['id'] ?? "";
        $msg = $_GET['msg'] ?? "";
 
        $registro = [];
        if($id >= 0){
            $registro = $dados[$id];
        }
    ?>
 
    <div id="container">
        <h1>Cadastro de Produtos</h1>
        <form action="salvar.php?id=<?= $id ?>" method="post">
            <div>
                <label for="nome">Nome</label> <span> * </span> <br>
                <input
                    type="text"
                    name="nome"
                    id="nome"
                    value="<?= $registro['nome'] ?? '' ?>"
                >
            </div>
            <div>
                <label for="descrição">Descrição</label> <br>
                <input
                    type="text"
                    name="descrição"
                    id="descrição"
                    value="<?= $registro['descrição'] ?? '' ?>"
                >
            </div>
            <div>
                <label for="valor">Valor</label> <br>
                <input
                    type="text"
                    name="valor"
                    id="valor"
                    value="<?= $registro['valor'] ?? '' ?>"
                >
            </div>
             <div>
                <label for="categoria">Categoria</label> <br>
                <input
                    type="text"
                    name="categoria"
                    id="categoria"
                    value="<?= $registro['categoria'] ?? '' ?>"
                >
                
            </div>
            
            <div class="buttons-div">
                <button type="reset">Cancelar</button>
                <button type="submit">Salvar</button>
            </div>
            

        </form>
        <div style="
        color: red;
        border:1px solid #2f00ff;
        margin-top: 15px;
        border-radius: 15px;
        padding: 10px;">
            <?= $msg ?>
        </div>
        <hr>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>descrição</th>
                    <th>valor</th>
                    <th>categoria</th>
                    <th>Imagem</th>
                </tr>
            </thead>
            <tbody>
                <?php
                   
                    foreach($dados as $id => $item){
                ?>
                    <tr>
                        <td><?=$id?></td>
                        <td><?=$item['nome']?></td>
                        <td><?=$item['descrição']?></td>
                        <td><?=$item['valor']?></td>
                        <td><?=$item['categoria']?></td>
                        
                        <td><a href="index.php?id=<?=$id?>">Apagar</a></td>
                        }
                
                
            </tbody>
        </table>
    </div>
</body>
</html>