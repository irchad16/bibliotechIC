<?php
    session_start();
    // Espaço reservado para a ligação à Base de Dados (PDO ou MySQLi), nas aulas vamos usar PDO!!!
    $dsn = "mysql:host=localhost;dbname=bibliotecaic";
    //escrever o user e a senha
    $user = 'root';
    $pass = "";
    //criar a conexão
    $pdo = new PDO($dsn, $user, $pass);
    if(isset($_POST["email"]) && isset($_POST["password"]))
    {
        $useremail = $_POST["email"];
        $userpassword = $_POST["password"];
        //fazer consulta à base de dados para obter os utilizadores
        $sql = "SELECT * FROM utilizadores where email = '$useremail' and password = '$userpassword'";
        
        $resultados = $pdo->query($sql);
        if ($resultados->rowCount() > 0) 
        {
                
                $linha = $resultados->fetch();
                $_SESSION["nome"] = $linha["nome"];
                $_SESSION["perfil"] = $linha["perfil"];
                if($_SESSION["perfil"] == "admin")
                {
                    header("Location: index_admin.php");
                } 
                else 
                {
                    header("Location: index_leitor.php");
                }
         }
         else 
         {
             $_SESSION["erro"] = "Email ou Palavra-passe inválidos!";
            header("Location: login.php");
            exit;
         }
         
    }
     $erro = "";
    if(isset($_SESSION["erro"]))
    {
        $erro = $_SESSION["erro"];
        unset($_SESSION["erro"]);
    }
         
   
 
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <title>BiblioTech - Área Reservada</title>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="css/biblioteca.css" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>
<div id="wrap">
    <div id="header">
        <h1 id="logo-text"><a href="index.php"><i class="fa-solid fa-book-open-reader"></i>BiblioTech</a></h1>
        <p id="slogan">O conhecimento à distância de um clique</p>
        <div id="top-menu">
            <h4><a href="login.php"><i class="fa-solid fa-user-lock"></i> ÁREA DO LEITOR / ADMIN</a></h4>
        </div>
    </div>
    <div id="nav">
        <ul>
            <li><a href="index.php"><i class="fa-solid fa-house"></i> Início</a></li>
            <li><a href="sobre.php"><i class="fa-solid fa-circle-info"></i> A Biblioteca</a></li>
            <li><a href="livros.php"><i class="fa-solid fa-book"></i> Catálogo</a></li>
            <li><a href="contacto.php"><i class="fa-solid fa-envelope"></i> Contactos</a></li>
        </ul>
    </div>
    <div id="content">
        <div id="main">
            <h2><a><i class="fa-solid fa-right-to-bracket"></i> ACESSO À ÁREA RESERVADA</a></h2>
            
            <div class="login-box">
                <?php if (!empty($erro)): ?>
                    <div class="alerta-erro">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($erro); ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label for="email"><i class="fa-solid fa-envelope"></i> Endereço de Email:</label>
                        <input type="email" id="email" name="email"  />
                    </div>

                    <div class="form-group">
                        <label for="password"><i class="fa-solid fa-key"></i> Palavra-passe:</label>
                        <input type="password" id="password" name="password"  />
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="fa-solid fa-unlock"></i> Entrar na Plataforma
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div id="footer">
        <p>&copy; 2026 BIBLIOTECH - Todos os direitos reservados</p>
    </div>
</div>
</body>
</html>
