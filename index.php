<?php // Abertura do PHP 
$posts = json_decode(file_get_contents("posts.json"), true); 

// Busca
$busca = $_GET['busca'] ?? '';
if ($busca) {
    $posts = array_filter($posts, function($p) use ($busca) { 
        return stripos($p['titulo'], $busca) !== false || 
            stripos(implode(' ', $p['tags']), $busca) !== false; 
    });
}
?> <!-- Fechamento do PHP --> 
<!DOCTYPE html> <!-- Abertura do HTML | Corpo do projeto --> 
<html lang="pt-BR"> <!--Linguagem do Projeto -->
<head> <!-- Abertura da tag HEAD -->
    <meta charset="UTF-8">
    <title>Blog Interativo - Mini CMS</title> <!-- Titulo da Página -->
    <link rel="stylesheet" href="style.css"> <!-- Importando o CSS --> 
    <script src="script.js" defer></script> <!-- Importação JavaScropt -->
</head> <!--Fechamento da tag -->
<body> 
    <header>
        <h1>🌎Blog Interativo </h1> <!--Titulo do blog -->
        <button onclick="window.location.href='novo_post.php'">➕ Novo Post</button> <!-- Fazendo o botão funcionar -->
        <form method="GET" style="margin-top:10px;">
            <input type="text" name="busca" placeholder="Buscar posts..." value="<?php echo htmlspecialchars($busca); ?>">
            <button type="submit">🔍</button> <!--Botão -->
        </form> 
    </header> 

    <?php foreach ($posts as $post): ?>
        <div class="post" onclick="abrirPost(<?php echo $post['id']; ?>)"> 
            <h2><?php echo $post['titulo']; ?></h2>
            <p><?php echo substr($post['conteudo'], 0, 120); ?>...</p>
            <small>Categoria: <?php echo $post['categoria']; ?> | Tags: <?php echo implode(', ', $post['tags']); ?></small>
        </div> <!--Fechamento da Div -->
    <?php endforeach; ?>
</body>
</html> <!--Fechamento da Tag --> 

