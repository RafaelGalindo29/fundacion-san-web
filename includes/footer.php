<?php declare(strict_types=1); ?>
</main>

<?php if (in_array($pagina ?? '', ['inicio', 'quienes'], true)): /* Invitación (Figma Footer 2:76): solo en Inicio y Quiénes somos */ ?>
<section class="invitacion" aria-labelledby="invitacion-titulo">
    <?= espiral('invitacion__espiral') ?>
    <div class="contenedor invitacion__fila">
        <div class="invitacion__texto">
            <h2 id="invitacion-titulo">¿Listo para caminar con nosotros?</h2>
            <p>Escríbenos y te ayudamos a planear tu visita.</p>
        </div>
        <div class="acciones">
            <?= boton('Escríbenos por WhatsApp', whatsapp('Hola, quiero planear una visita.'), 'primario') ?>
            <?= boton('Ver experiencias', 'experiencias', 'contorno') ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php /* Pie de página de la versión 1: un solo tono verde bosque (contenidos del componente Footer de Figma). */ ?>
<footer class="pie">
    <div class="contenedor">
        <?php /* Donaciones: franja en todas las páginas, arriba del pie */ ?>
        <section class="donacion" id="donaciones" aria-labelledby="donacion-titulo">
            <span class="donacion__icono" aria-hidden="true"><?= icono_tema('donar') ?></span>
            <div class="donacion__texto">
                <h2 id="donacion-titulo">Apoya nuestra labor</h2>
                <p>Tu donación nos ayuda a seguir sembrando, monitoreando aves y llevando educación ambiental a más comunidades.</p>
            </div>
            <div class="donacion__cuenta">
                <span class="donacion__medio"><?= e(SITIO['donacion_tipo']) ?></span>
                <span class="donacion__titular"><?= e(SITIO['donacion_titular']) ?> · NIT <?= e(SITIO['nit']) ?></span>
                <dl class="donacion__datos">
                    <div>
                        <dt>Número de cuenta</dt>
                        <dd><strong class="donacion__numero"><?= e(SITIO['donacion_numero']) ?></strong>
                            <button class="donacion__copiar" type="button" data-copiar="<?= e(SITIO['donacion_numero']) ?>" aria-label="Copiar número de cuenta">Copiar</button></dd>
                    </div>
                    <div>
                        <dt>Llave</dt>
                        <dd><strong class="donacion__numero"><?= e(SITIO['donacion_llave']) ?></strong>
                            <button class="donacion__copiar" type="button" data-copiar="<?= e(SITIO['donacion_llave']) ?>" aria-label="Copiar llave">Copiar</button></dd>
                    </div>
                </dl>
            </div>
        </section>

        <div class="pie__columnas">
            <div class="pie__marca">
                <a class="marca" href="./" aria-label="Fundación SAN — inicio"><?= marca('blanco') ?></a>
                <p>Fundación Serranía Alto del Nudo, organización sin ánimo de lucro. Recorridos, talleres y conservación de la naturaleza.</p>
            </div>
            <nav aria-label="Explora">
                <h2 class="pie__titulo">EXPLORA</h2>
                <ul>
                    <?php foreach (MENU as [$archivo, $texto]): ?>
                        <li><a href="<?= e($archivo) ?>"><?= e($texto) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <nav aria-label="Participa">
                <h2 class="pie__titulo">PARTICIPA</h2>
                <ul>
                    <li><a href="experiencias">Recorridos guiados</a></li>
                    <li><a href="talleres">Talleres ambientales</a></li>
                    <li><a href="festival-de-aves">Festival de aves</a></li>
                    <li><a href="contacto">Solicitar información</a></li>
                    <li><a href="#donaciones">Hacer una donación</a></li>
                </ul>
            </nav>
            <div>
                <h2 class="pie__titulo">CONTACTO</h2>
                <ul>
                    <li><a class="pie__tel" href="<?= e(whatsapp('Hola, quiero información sobre sus experiencias.')) ?>" target="_blank" rel="noopener"><?= e(SITIO['telefono']) ?></a> - <a class="pie__tel" href="<?= e(whatsapp('Hola, quiero información sobre sus experiencias.', SITIO['whatsapp2'])) ?>" target="_blank" rel="noopener"><?= e(SITIO['telefono2']) ?></a></li>
                    <li><a href="mailto:<?= e(SITIO['correo']) ?>"><?= e(SITIO['correo']) ?></a></li>
                    <li>Dosquebradas · Risaralda</li>
                    <li><a href="https://www.instagram.com/<?= e(SITIO['instagram']) ?>/" target="_blank" rel="noopener">Instagram @<?= e(SITIO['instagram']) ?></a></li>
                    <li><a href="<?= e(SITIO['facebook']) ?>" target="_blank" rel="noopener">Facebook <?= e(SITIO['nombre_corto']) ?></a></li>
                </ul>
            </div>
        </div>
        <div class="pie__legal">
            <p>© <?= date('Y') ?> <?= e(SITIO['firma']) ?></p>
            <p><a href="politica-de-datos">Política de tratamiento de datos</a></p>
        </div>
    </div>
</footer>

<a class="flotante-wa" href="<?= e(whatsapp('Hola, quiero información sobre sus experiencias.')) ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
    <?= icono('whatsapp', 26) ?>
</a>

<?php if (($pagina ?? '') === 'inicio' && festival_vigente()): /* Aviso del festival: se abre al entrar a Inicio; al cerrarlo queda como botón pequeño abajo a la izquierda */ ?>
<?php
    // Fecha corta para el botón minimizado, p. ej. "sáb 28 nov"
    $f = new DateTimeImmutable(FESTIVAL_DIA);
    $fechaCorta = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'][(int) $f->format('w')] . ' ' . $f->format('j') . ' '
        . ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'][(int) $f->format('n') - 1];
?>
<dialog class="aviso-festival" data-aviso-festival data-fecha="<?= e(FESTIVAL_DIA) ?>T00:00:00-05:00" aria-labelledby="aviso-festival-titulo" autofocus>
    <?= espiral('aviso-festival__espiral') ?>
    <button class="aviso-festival__cerrar" type="button" data-aviso-cerrar aria-label="Cerrar aviso"><?= icono('cerrar', 20) ?></button>
    <div class="aviso-festival__texto" data-entrada>
        <p class="aviso-festival__etiqueta"><span class="aviso-festival__punto" aria-hidden="true"></span>6.º Festival de Aves</p>
        <h2 id="aviso-festival-titulo"><span>Te esperamos</span> <strong><?= e(FESTIVAL_FECHA) ?></strong></h2>
        <div class="cuenta" data-cuenta role="timer" aria-label="Tiempo que falta para el festival">
            <?php foreach (['d' => 'días', 'h' => 'horas', 'm' => 'min', 's' => 'seg'] as $k => $etq): ?>
                <div class="cuenta__item"><span class="cuenta__num" data-c="<?= $k ?>">--</span><span class="cuenta__etq"><?= $etq ?></span></div>
            <?php endforeach; ?>
        </div>
        <p class="aviso-festival__hoy" data-cuenta-hoy hidden>¡Es hoy! Te esperamos en el Alto del Nudo</p>
        <ul class="aviso-festival__planes" aria-label="Actividades">
            <li><?= icono_tema('binoculares') ?>Avistamiento</li>
            <li><?= icono_tema('charla') ?>Charlas</li>
            <li><?= icono_tema('camara') ?>Fotografía</li>
            <li><?= icono_tema('ninos') ?>Infancias</li>
        </ul>
        <?= boton('Registrarme', 'festival-de-aves', 'brote') ?>
    </div>
    <div class="aviso-festival__foto" data-aviso-foto>
        <img src="<?= e(img('acciones/observacion-aves.jpg')) ?>" alt="Asistentes fotografiando aves en el bosque del Alto del Nudo" width="1037" height="741">
        <span class="aviso-festival__sello"><span><?= icono_tema('ave') ?></span>Alto del Nudo · Dosquebradas</span>
    </div>
</dialog>
<button class="aviso-festival-mini" type="button" data-aviso-mini hidden aria-label="Ver aviso del Festival de aves, <?= e(FESTIVAL_FECHA) ?>">
    <span class="aviso-festival-mini__icono"><?= icono_tema('ave') ?></span>
    <span>Festival de aves<small data-mini-texto data-corta="<?= e($fechaCorta) ?>"><?= e(FESTIVAL_FECHA) ?></small></span>
</button>
<?php endif; ?>

<dialog class="visor" data-visor aria-label="Imagen ampliada">
    <button class="visor__cerrar" type="button" data-visor-cerrar aria-label="Cerrar"><?= icono('cerrar') ?></button>
    <img src="" alt="" data-visor-img>
    <p class="visor__pie" data-visor-pie></p>
</dialog>
</body>
</html>
