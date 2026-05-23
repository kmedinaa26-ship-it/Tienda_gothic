<?php
// 1. CONEXIÓN
try {
    $pdo = new PDO("mysql:host=db;dbname=db_vinilos", "user_goth", "metal666");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// 2. OBTENER DATOS (Siempre los necesitamos)
 $stmt = $pdo->query("SELECT * FROM productos");
 $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. LÓGICA DE VISTAS
// ¿Qué página quiere ver el usuario?
 $pagina = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DARK VINYL SHOP</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>

    <header>
        <h1>DARK VINYL</h1>
        <nav>
            <!-- Cambiamos los enlaces para usar ?page=... -->
            <a href="?page=home" class="<?php echo $pagina == 'home' ? 'active' : ''; ?>">INICIO</a>
            <a href="?page=shop" class="<?php echo $pagina == 'shop' ? 'active' : ''; ?>">DISCOS</a>
        </nav>
    </header>

    <?php if ($pagina == 'home'): ?>
        <!-- VISTA DE INICIO -->
        <div class="hero">
            <div class="hero-content">
                <h2>Música para almas inquietas</h2>
                <p>Descubre nuestra selección curada de los mejores vinilos de Metal, Gótico y Rock Alternativo. Desde los clásicos eternos hasta los sonidos de la nueva ola.</p>
                <a href="?page=shop" class="btn-main">VER COLECCIÓN</a>
            </div>
        </div>

        <div class="featured-section">
            <h3>Destacados de la semana</h3>
            <div class="container-small">
                <?php 
                // Mostramos solo los primeros 3 discos en el inicio
                $destacados = array_slice($productos, 0, 3); 
                foreach($destacados as $prod): 
                ?>
                    <div class="card">
                        <img src="<?php echo $prod['imagen']; ?>" alt="Disco">
                        <div class="info">
                            <h2><?php echo $prod['artista']; ?></h2>
                            <p><?php echo $prod['album']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php else: ?>
        <!-- VISTA DE TIENDA -->
        <div class="shop-header">
            <h2>Catálogo Completo</h2>
        </div>
        
        <div class="container">
            <?php foreach($productos as $prod): ?>
                <div class="card">
                    <img src="<?php echo $prod['imagen']; ?>" alt="Disco">
                    <div class="info">
                        <span class="genre"><?php echo $prod['genero']; ?></span>
                        <h2><?php echo $prod['artista']; ?></h2>
                        <p><?php echo $prod['album']; ?></p>
                        <span class="price">$<?php echo $prod['precio']; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</body>
</html>