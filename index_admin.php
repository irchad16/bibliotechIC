<?php
session_start();

?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <title>BiblioTech - Administração</title>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="css/biblioteca.css" type="text/css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>
<div id="wrap">
    <div id="header">
        <h1 id="logo-text"><a href="index_admin.php"><i class="fa-solid fa-book-open-reader"></i>BiblioTech</a></h1>
        <p id="slogan">Painel de Administração - Bem-vindo, <?php echo $_SESSION["nome"]?></p>
        <div id="top-menu">
            <h4><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> TERMINAR SESSÃO</a></h4>
        </div>
    </div>
    <div id="nav">
        <ul>
            <li id="current"><a href="index_admin.php"><i class="fa-solid fa-gauge"></i> Painel Admin</a></li>
       
        </ul>
    </div>
    <div id="content">
        <div id="main">
            <h2><a><i class="fa-solid fa-screwdriver-wrench"></i> GESTÃO DO ACERVO DE LIVROS</a></h2>

            <div class="admin-form-box">
                <h3>
                    <i class="fa-solid fa-plus-circle"></i> Adicionar Novo Livro
                </h3>
                <form action="index_admin.php" method="POST" class="form-inline">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="codigo">Código:</label>
                            <input type="text" id="codigo" name="codigo" placeholder="LIV005" required />
                        </div>
                        <div class="form-group">
                            <label for="titulo">Título do Livro:</label>
                            <input type="text" id="titulo" name="titulo" placeholder="Título da obra" required />
                        </div>
                        <div class="form-group">
                            <label for="autor">Autor:</label>
                            <input type="text" id="autor" name="autor" placeholder="Nome do autor" required />
                        </div>
                    </div>

                    <div class="form-actions">
                        <label class="checkbox-label">
                            <input type="checkbox" name="disponivel" value="1" checked />
                            Disponível para requisição
                        </label>

                        <div>
                            <button type="submit" class="btn-guardar">
                                <i class="fa-solid fa-floppy-disk"></i> Guardar Livro
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <table id="table_list">
                <tr>
                    <th>Código</th>
                    <th>Título do Livro</th>
                    <th>Autor</th>
                    <th>Estado</th>
                    <th style="text-align: center;">Ações</th>
                </tr>
                <tr>
                    <td>LIV001</td>
                    <td>Desenvolvimento Web com PHP 7 e MySQL</td>
                    <td>Carlos Pereira</td>
                    <td><i class="fa-solid fa-circle" style="color: #16a34a;"></i> Disponível</td>
                    <td style="text-align: center;">
                        <a href="#" class="btn-acao editar" title="Editar">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="#" class="btn-acao eliminar" title="Eliminar">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>LIV002</td>
                    <td>Bases de Dados Relacionais na Prática</td>
                    <td>Sofia Almeida</td>
                    <td><i class="fa-solid fa-circle" style="color: #0284c7;"></i> Indisponível</td>
                    <td style="text-align: center;">
                        <a href="#" class="btn-acao editar" title="Editar">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="#" class="btn-acao eliminar" title="Eliminar">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <div id="footer">
        <p>&copy; 2026 BIBLIOTECH - Administração</p>
    </div>
</div>
</body>
</html>
