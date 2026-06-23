<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charet= "UTF.8">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title> Gerar txt com JS </title>
  </head>
  <body>
    <h3>Conteúdo do Arquivo:</h3>
    
    <form action =" /processar_cadastro" method="post">
      
      <label for="nome"> nome completo:</label><br>
      <input type="text" id="contudo1" nome="nome" placeholder = "Digite seu nome" required><br><br>
    
      <label for="email">E-mail: </label><br>
      <input type="email" id="conteudo2" name = "email" placeholder = "seuemail@exemplo.com" required><br><br>
      
      <label for="senha">Senha:</label><br>
      <input type="password" id="conteudo3" name="senha" minlenght="6" required><br><br>
      
      <label for="nascimento"> Data de Nascimento:</label><br>
      <input type="password" id ="conteudo4" name="nascimento"><br><br>
      
      <label>Gênero:</label><br>
      <input type="radio" id="conteudo5" name="genero" value="masculino">
      <label for="masc">Masculino</label>
      <input type="radio" id="conteudo6" name="genero" value="feminino">
      <label for="fem">Feminino</label><br><br>
      
    </form>
      
    <textarea id="conteudo7" rows="4" cols="30" placeholder = "Digite um texto de exemplo e salve..." > 
    </textarea>
    
      <button id="btnSalvar.txt"> salvar.txt </button>
    
    <script src="sketch.js"></script>
  </body>
</html>