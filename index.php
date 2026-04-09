<?php
$titulo_pagina = 'Catálogo de Libros';
require_once 'conexion.php';
require_once 'includes/header.php';

$libros_demo = [
    ['id'=>1,'titulo'=>'Cien años de soledad','autor'=>'Gabriel García Márquez','genero'=>'Ficción','editorial'=>'Editorial Sudamericana','precio'=>18.99,'stock'=>25,'disponible'=>true,'fecha_publicacion'=>'1967','descripcion'=>'La saga épica de la familia Buendía en el mítico pueblo de Macondo, obra cumbre del realismo mágico latinoamericano.','portada'=>'https://covers.openlibrary.org/b/id/8701761-L.jpg'],
    ['id'=>2,'titulo'=>'Rayuela','autor'=>'Julio Cortázar','genero'=>'Novela','editorial'=>'Editorial Sudamericana','precio'=>17.25,'stock'=>20,'disponible'=>true,'fecha_publicacion'=>'1963','descripcion'=>'Una novela experimental que puede leerse de múltiples formas, explorando la identidad y la búsqueda existencial.','portada'=>'https://covers.openlibrary.org/b/id/8225261-L.jpg'],
    ['id'=>3,'titulo'=>'La casa de los espíritus','autor'=>'Isabel Allende','genero'=>'Ficción','editorial'=>'Plaza & Janés','precio'=>17.99,'stock'=>18,'disponible'=>true,'fecha_publicacion'=>'1982','descripcion'=>'Una saga familiar que abarca tres generaciones en Chile, mezclando historia y elementos mágicos.','portada'=>'https://covers.openlibrary.org/b/id/8226576-L.jpg'],
    ['id'=>4,'titulo'=>'Ficciones','autor'=>'Jorge Luis Borges','genero'=>'Cuentos','editorial'=>'Sur','precio'=>14.99,'stock'=>30,'disponible'=>true,'fecha_publicacion'=>'1944','descripcion'=>'Colección de cuentos magistrales que exploran laberintos, paradojas filosóficas y mundos imposibles.','portada'=>'https://covers.openlibrary.org/b/id/9276182-L.jpg'],
    ['id'=>5,'titulo'=>'Veinte poemas de amor','autor'=>'Pablo Neruda','genero'=>'Poesía','editorial'=>'Nascimento','precio'=>10.99,'stock'=>40,'disponible'=>true,'fecha_publicacion'=>'1924','descripcion'=>'Poemario que expresa el amor con una intensidad y melancolía que lo convirtió en un clásico universal.','portada'=>'https://covers.openlibrary.org/b/id/8301161-L.jpg'],
    ['id'=>6,'titulo'=>'El laberinto de la soledad','autor'=>'Octavio Paz','genero'=>'Ensayo','editorial'=>'Fondo de Cultura Económica','precio'=>12.99,'stock'=>0,'disponible'=>false,'fecha_publicacion'=>'1950','descripcion'=>'Ensayo profundo sobre la identidad cultural y psicológica del mexicano y su historia.','portada'=>'https://covers.openlibrary.org/b/id/8234985-L.jpg'],
    ['id'=>7,'titulo'=>'Como agua para chocolate','autor'=>'Laura Esquivel','genero'=>'Romance','editorial'=>'Planeta','precio'=>15.99,'stock'=>35,'disponible'=>true,'fecha_publicacion'=>'1989','descripcion'=>'Las emociones de Tita se transmiten a través de su cocina en esta novela que mezcla amor y gastronomía.','portada'=>'https://covers.openlibrary.org/b/id/8091543-L.jpg'],
    ['id'=>8,'titulo'=>'La ciudad y los perros','autor'=>'Mario Vargas Llosa','genero'=>'Novela','editorial'=>'Seix Barral','precio'=>16.99,'stock'=>10,'disponible'=>true,'fecha_publicacion'=>'1963','descripcion'=>'La vida en el Colegio Militar Leoncio Prado de Lima, una crítica al autoritarismo y la violencia.','portada'=>'https://covers.openlibrary.org/b/id/8742454-L.jpg'],
];

$pdo = conectar();
$libros = $libros_demo;

if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT titulo, tipo, precio 
            FROM titulos
        ");
        $libros_bd = $stmt->fetchAll();

        if (!empty($libros_bd)) {
            $libros = [];

            foreach ($libros_bd as $l) {
                $libros[] = [
                    'titulo' => $l['titulo'],
                    'autor' => 'Autor desconocido',
                    'genero' => $l['tipo'],
                    'precio' => $l['precio'],
                    'descripcion' => 'Libro disponible en catálogo',
                    'portada' => '',
                    'disponible' => true
                ];
            }
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}

$generos = array_unique(array_column($libros, 'genero'));
sort($generos);
?>

<section class="hero-section d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge badge-gold mb-3 px-3 py-2 fs-6">
                    <i class="bi bi-star-fill me-1"></i> Más de 500 títulos disponibles
                </span>
                <h1 class="display-4 fw-bold text-white font-serif mb-4 lh-sm">
                    Descubre el mundo<br>a través de los <span class="text-gold">libros</span>
                </h1>
                <p class="lead text-secondary-custom mb-5">
                    Encuentra las mejores obras de la literatura latinoamericana e internacional.
                    Autores clásicos y contemporáneos en un solo lugar.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#catalogo" class="btn btn-gold btn-lg px-5">
                        <i class="bi bi-search me-2"></i>Explorar catálogo
                    </a>
                    <a href="autores.php" class="btn btn-outline-light btn-lg px-5">
                        <i class="bi bi-people me-2"></i>Ver autores
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="bi bi-book-half hero-icon"></i>
            </div>
        </div>
    </div>
</section>

<section class="stats-bar py-4">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3"><div class="stat-item"><span class="stat-num text-gold">500+</span><span class="stat-label">Títulos</span></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><span class="stat-num text-gold">120+</span><span class="stat-label">Autores</span></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><span class="stat-num text-gold">12</span><span class="stat-label">Géneros</span></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><span class="stat-num text-gold">4.9★</span><span class="stat-label">Valoración</span></div></div>
        </div>
    </div>
</section>

<section id="catalogo" class="py-5">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-md-6">
                <p class="text-gold fw-semibold small text-uppercase letter-spacing mb-1">Nuestro catálogo</p>
                <h2 class="display-6 fw-bold text-white font-serif">Todos los libros</h2>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <div class="buscador-wrapper">
                    <i class="bi bi-search buscador-icono"></i>
                    <input type="text" id="buscadorLibros" class="form-control buscador-input" placeholder="Buscar por título, autor o género...">
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-5" id="filtros-genero">
            <button class="btn btn-filtro activo" data-genero="todos">Todos</button>
            <?php foreach ($generos as $genero): ?>
                <button class="btn btn-filtro" data-genero="<?= htmlspecialchars($genero) ?>"><?= htmlspecialchars($genero) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4" id="grid-libros">
            <?php foreach ($libros as $libro): ?>
            <div class="col libro-item"
                 data-titulo="<?= strtolower(htmlspecialchars($libro['titulo'])) ?>"
                 data-autor="<?= strtolower(htmlspecialchars($libro['autor'])) ?>"
                 data-genero="<?= htmlspecialchars($libro['genero']) ?>">
                <div class="card card-libro h-100">
                    <div class="card-portada-wrapper">
                        <img src="<?= htmlspecialchars($libro['portada'] ?? '') ?>"
                             class="card-portada"
                             alt="<?= htmlspecialchars($libro['titulo']) ?>"
                             onerror="this.src='https://via.placeholder.com/300x420/1a1a2e/c9a84c?text=<?= urlencode($libro['titulo']) ?>'">
                        <div class="card-portada-overlay">
                            <button class="btn btn-gold btn-sm px-3"><i class="bi bi-eye me-1"></i>Ver detalles</button>
                        </div>
                        <span class="badge-disponibilidad <?= $libro['disponible'] ? 'disponible' : 'agotado' ?>">
                            <?= $libro['disponible'] ? '<i class="bi bi-check-circle-fill me-1"></i>Disponible' : '<i class="bi bi-x-circle-fill me-1"></i>Agotado' ?>
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <span class="badge badge-genero mb-2 align-self-start"><?= htmlspecialchars($libro['genero']) ?></span>
                        <h5 class="card-titulo font-serif mb-1"><?= htmlspecialchars($libro['titulo']) ?></h5>
                        <p class="card-autor mb-2"><i class="bi bi-person me-1"></i><?= htmlspecialchars($libro['autor']) ?></p>
                        <p class="card-descripcion small text-secondary-custom mb-3 flex-grow-1"><?= htmlspecialchars(substr($libro['descripcion'], 0, 100)) ?>...</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-dark">
                            <span class="precio-libro">$<?= number_format($libro['precio'], 2) ?></span>
                            <button class="btn btn-gold btn-sm px-3 <?= !$libro['disponible'] ? 'disabled' : '' ?>">
                                <i class="bi bi-cart-plus me-1"></i><?= $libro['disponible'] ? 'Añadir' : 'Agotado' ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div id="sin-resultados" class="text-center py-5 d-none">
            <i class="bi bi-search fs-1 text-gold mb-3 d-block"></i>
            <h4 class="text-white">No se encontraron libros</h4>
            <p class="text-secondary-custom">Intenta con otro término de búsqueda</p>
        </div>
    </div>
</section>

<section class="cta-section py-5 my-3">
    <div class="container">
        <div class="cta-card text-center p-5">
            <i class="bi bi-envelope-heart fs-1 text-gold mb-3 d-block"></i>
            <h3 class="font-serif text-white fw-bold mb-3">¿Tienes alguna pregunta?</h3>
            <p class="text-secondary-custom mb-4">Escríbenos y te ayudamos a encontrar tu próxima lectura favorita.</p>
            <a href="contacto.php" class="btn btn-gold btn-lg px-5"><i class="bi bi-chat-dots me-2"></i>Contáctanos</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
