<?php
$titulo_pagina = 'Autores';
require_once 'conexion.php';
require_once 'includes/header.php';

$autores_demo = [
    ['id'=>1,'nombre'=>'Gabriel García Márquez','nacionalidad'=>'Colombia','fecha_nacimiento'=>'6 de marzo de 1927','generos'=>'Ficción, Realismo mágico','total_libros'=>15,'biografia'=>'Premio Nobel de Literatura 1982. Máximo exponente del realismo mágico. Considerado uno de los autores más significativos del siglo XX y de la literatura en lengua hispana.','obras_destacadas'=>'Cien años de soledad, El amor en los tiempos del cólera, Crónica de una muerte anunciada','icono_bandera'=>'🇨🇴'],
    ['id'=>2,'nombre'=>'Isabel Allende','nacionalidad'=>'Chile','fecha_nacimiento'=>'2 de agosto de 1942','generos'=>'Ficción, Realismo mágico','total_libros'=>20,'biografia'=>'Una de las escritoras de lengua española más exitosas a nivel mundial. Sus novelas han sido traducidas a más de 42 idiomas y han vendido más de 77 millones de copias.','obras_destacadas'=>'La casa de los espíritus, Eva Luna, Paula','icono_bandera'=>'🇨🇱'],
    ['id'=>3,'nombre'=>'Jorge Luis Borges','nacionalidad'=>'Argentina','fecha_nacimiento'=>'24 de agosto de 1899','generos'=>'Cuentos, Poesía, Ensayo','total_libros'=>25,'biografia'=>'Poeta, ensayista y cuentista argentino. Uno de los autores más influyentes del siglo XX. Su obra explora laberintos, paradojas, bibliotecas infinitas y el tiempo.','obras_destacadas'=>'Ficciones, El Aleph, El jardín de senderos que se bifurcan','icono_bandera'=>'🇦🇷'],
    ['id'=>4,'nombre'=>'Pablo Neruda','nacionalidad'=>'Chile','fecha_nacimiento'=>'12 de julio de 1904','generos'=>'Poesía','total_libros'=>18,'biografia'=>'Premio Nobel de Literatura 1971. Diplomático, político y poeta chileno. Considerado uno de los grandes poetas del siglo XX en cualquier idioma.','obras_destacadas'=>'Veinte poemas de amor, Canto general, Oda elemental','icono_bandera'=>'🇨🇱'],
    ['id'=>5,'nombre'=>'Octavio Paz','nacionalidad'=>'México','fecha_nacimiento'=>'31 de marzo de 1914','generos'=>'Poesía, Ensayo','total_libros'=>22,'biografia'=>'Premio Nobel de Literatura 1990. Poeta, escritor, ensayista y diplomático mexicano. Sus ensayos sobre la identidad cultural mexicana son referencia obligada.','obras_destacadas'=>'El laberinto de la soledad, Piedra de sol, El mono gramático','icono_bandera'=>'🇲🇽'],
    ['id'=>6,'nombre'=>'Mario Vargas Llosa','nacionalidad'=>'Perú','fecha_nacimiento'=>'28 de marzo de 1936','generos'=>'Novela, Ensayo','total_libros'=>30,'biografia'=>'Premio Nobel de Literatura 2010. Escritor y político peruano. Sus obras exploran temas de política, corrupción y la sociedad latinoamericana.','obras_destacadas'=>'La ciudad y los perros, La fiesta del chivo, Conversación en La Catedral','icono_bandera'=>'🇵🇪'],
    ['id'=>7,'nombre'=>'Julio Cortázar','nacionalidad'=>'Argentina','fecha_nacimiento'=>'26 de agosto de 1914','generos'=>'Novela, Cuentos','total_libros'=>14,'biografia'=>'Escritor argentino considerado maestro del cuento latinoamericano. Su estilo experimental y su uso del lenguaje revolucionaron la narrativa hispanoamericana.','obras_destacadas'=>'Rayuela, Bestiario, Final del juego','icono_bandera'=>'🇦🇷'],
    ['id'=>8,'nombre'=>'Laura Esquivel','nacionalidad'=>'México','fecha_nacimiento'=>'30 de septiembre de 1950','generos'=>'Romance, Novela','total_libros'=>8,'biografia'=>'Escritora y guionista mexicana. Conocida mundialmente por su primera novela, que combina una historia de amor apasionada con la gastronomía tradicional mexicana.','obras_destacadas'=>'Como agua para chocolate, Malinche, El diario de Tita','icono_bandera'=>'🇲🇽'],
];

$pdo = conectar();
$autores = $autores_demo;

if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT nombre, apellido, ciudad 
            FROM autores
        ");
        $autores_bd = $stmt->fetchAll();

        if (!empty($autores_bd)) {
            $autores = [];

            foreach ($autores_bd as $a) {
                $autores[] = [
                    'nombre' => $a['nombre'] . ' ' . $a['apellido'],
                    'nacionalidad' => $a['ciudad'],
                    'generos' => 'Literatura',
                    'biografia' => 'Autor registrado en la base de datos',
                    'obras_destacadas' => 'No disponibles',
                    'total_libros' => 0
                ];
            }
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}
?>

<div class="page-hero py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <p class="text-gold fw-semibold small text-uppercase letter-spacing mb-2">Conoce a los creadores</p>
                <h1 class="display-5 fw-bold text-white font-serif mb-3">Nuestros Autores</h1>
                <p class="lead text-secondary-custom">Las mentes brillantes detrás de las obras que han marcado la literatura en español.</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="buscador-wrapper">
                <i class="bi bi-search buscador-icono"></i>
                <input type="text" id="buscadorAutores" class="form-control buscador-input" placeholder="Buscar autor por nombre o nacionalidad...">
            </div>
        </div>
    </div>
</div>

<section class="py-4 pb-5">
    <div class="container">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="grid-autores">
            <?php foreach ($autores as $autor): ?>
            <div class="col autor-item"
                 data-nombre="<?= strtolower(htmlspecialchars($autor['nombre'])) ?>"
                 data-nacionalidad="<?= strtolower(htmlspecialchars($autor['nacionalidad'])) ?>">
                <div class="card card-autor h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="avatar-autor"><?= mb_substr($autor['nombre'], 0, 1) ?></div>
                            <div>
                                <h5 class="card-titulo font-serif mb-0"><?= htmlspecialchars($autor['nombre']) ?></h5>
                                <span class="text-gold small"><?= $autor['icono_bandera'] ?? '' ?> <?= htmlspecialchars($autor['nacionalidad']) ?></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <?php foreach (explode(',', $autor['generos']) as $gen): ?>
                                <span class="badge badge-genero me-1 mb-1"><?= trim(htmlspecialchars($gen)) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <p class="text-secondary-custom small mb-3"><?= htmlspecialchars(substr($autor['biografia'], 0, 150)) ?>...</p>
                        <div class="obras-destacadas mb-3">
                            <p class="text-gold small fw-semibold mb-1"><i class="bi bi-bookmark-star me-1"></i>Obras destacadas</p>
                            <p class="small text-secondary-custom mb-0"><?= htmlspecialchars($autor['obras_destacadas']) ?></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top border-dark">
                            <span class="small text-secondary-custom"><i class="bi bi-book me-1 text-gold"></i><?= $autor['total_libros'] ?> títulos</span>
                            <span class="small text-secondary-custom"><i class="bi bi-calendar me-1"></i><?= htmlspecialchars($autor['fecha_nacimiento'] ?? '—') ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div id="sin-autores" class="text-center py-5 d-none">
            <i class="bi bi-people fs-1 text-gold mb-3 d-block"></i>
            <h4 class="text-white">No se encontraron autores</h4>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
