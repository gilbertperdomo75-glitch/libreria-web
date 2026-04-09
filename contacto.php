<?php
$titulo_pagina = 'Contacto';
require_once 'conexion.php'; 
require_once 'includes/header.php';

$mensaje_enviado = false;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre']  ?? '');
    $email   = trim($_POST['email']   ?? '');
    $asunto  = trim($_POST['asunto']  ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (empty($nombre))  $errores[] = 'El nombre es obligatorio.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errores[] = 'Ingresa un correo electrónico válido.';
    if (empty($asunto))  $errores[] = 'El asunto es obligatorio.';
    if (strlen($mensaje) < 10)
        $errores[] = 'El mensaje debe tener al menos 10 caracteres.';

    if (empty($errores)) {

        
        $pdo = conectar();

        $stmt = $pdo->prepare("
            INSERT INTO contacto (fecha, correo, nombre, asunto, comentario)
            VALUES (NOW(), ?, ?, ?, ?)
        ");

        $stmt->execute([
            $email,
            $nombre,
            $asunto,
            $mensaje
        ]);

        $mensaje_enviado = true;
    }
}
?>

<div class="page-hero py-5">
    <div class="container">
        <div class="col-lg-7">
            <p class="text-gold fw-semibold small text-uppercase letter-spacing mb-2">Estamos para ayudarte</p>
            <h1 class="display-5 fw-bold text-white font-serif mb-3">Contáctanos</h1>
            <p class="lead text-secondary-custom">Escríbenos con tus preguntas, sugerencias o pedidos especiales. Te respondemos en menos de 24 horas.</p>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="card-oscuro p-5">
                    <h3 class="font-serif text-white fw-bold mb-4">Envíanos un mensaje</h3>

                    <?php if ($mensaje_enviado): ?>
                    <div class="alert-exito text-center py-5">
                        <i class="bi bi-check-circle-fill text-gold fs-1 mb-3 d-block"></i>
                        <h4 class="text-white font-serif">¡Mensaje enviado!</h4>
                        <p class="text-secondary-custom">Gracias por escribirnos, te responderemos pronto.</p>
                        <a href="contacto.php" class="btn btn-gold mt-2">Enviar otro mensaje</a>
                    </div>
                    <?php else: ?>

                    <?php if (!empty($errores)): ?>
                    <div class="alert-error mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errores as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="contacto.php" novalidate id="form-contacto">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-secondary-custom small fw-semibold">Nombre completo *</label>
                                <input type="text" name="nombre" class="form-control input-oscuro" placeholder="Tu nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary-custom small fw-semibold">Correo electrónico *</label>
                                <input type="email" name="email" class="form-control input-oscuro" placeholder="correo@ejemplo.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-secondary-custom small fw-semibold">Asunto *</label>
                                <select name="asunto" class="form-select input-oscuro">
                                    <option value="" disabled selected>Selecciona un asunto</option>
                                    <option value="consulta" <?= ($_POST['asunto'] ?? '') === 'consulta'   ? 'selected' : '' ?>>Consulta sobre un libro</option>
                                    <option value="pedido"   <?= ($_POST['asunto'] ?? '') === 'pedido'     ? 'selected' : '' ?>>Pedido especial</option>
                                    <option value="devolucion" <?= ($_POST['asunto'] ?? '') === 'devolucion' ? 'selected' : '' ?>>Devolución / Cambio</option>
                                    <option value="otro"     <?= ($_POST['asunto'] ?? '') === 'otro'       ? 'selected' : '' ?>>Otro</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-secondary-custom small fw-semibold">Mensaje *</label>
                                <textarea name="mensaje" class="form-control input-oscuro" rows="5" placeholder="Escribe tu mensaje aquí..." required><?= htmlspecialchars($_POST['mensaje'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-gold btn-lg w-100" id="btn-enviar">
                                    <i class="bi bi-send me-2"></i>Enviar mensaje
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <h3 class="font-serif text-white fw-bold mb-4">Información de contacto</h3>
                <div class="d-flex flex-column gap-4">
                    <?php
                    $info_contacto = [
                        ['icono'=>'geo-alt-fill',   'titulo'=>'Dirección', 'texto'=>'Calle El Conde 145, Ciudad Colonial Santo Domingo, DN 10210'],
                        ['icono'=>'telephone-fill', 'titulo'=>'Teléfono',  'texto'=>'+1 809 555 0123 <br>+829 885 5236'],
                        ['icono'=>'envelope-fill',  'titulo'=>'Correo',    'texto'=>'hola@rinconliterario.mx<br>pedidos@rinconliterario.mx'],
                        ['icono'=>'clock-fill',     'titulo'=>'Horario',   'texto'=>'Lunes a Sábado: 9:00 – 20:00<br>Domingo: 10:00 – 17:00'],
                    ];
                    foreach ($info_contacto as $info):
                    ?>
                    <div class="info-card d-flex gap-4 align-items-start">
                        <div class="info-icono"><i class="bi bi-<?= $info['icono'] ?> text-gold"></i></div>
                        <div>
                            <h6 class="text-gold fw-semibold mb-1"><?= $info['titulo'] ?></h6>
                            <p class="text-secondary-custom small mb-0"><?= $info['texto'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-5">
                    <h6 class="text-gold fw-semibold mb-3">Síguenos en redes</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="icono-social-grande"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="icono-social-grande"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="icono-social-grande"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="icono-social-grande"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
