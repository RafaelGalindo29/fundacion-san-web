/* Fundación Serranía Alto del Nudo (Fundación SAN) — comportamiento del sitio (sin dependencias) */
(() => {
    'use strict';
    document.documentElement.classList.add('js');

    document.addEventListener('DOMContentLoaded', () => {
        menuMovil();
        cabeceraFlotante();
        listasDesplegables();
        filtros();
        cargarMas();
        visor();
        actividadesFestival();
        deslizadores();
        carruseles();
        lineaTiempo();
        avisoFestival();
    });

    /* Carrusel automático (aliados): avanza un logo cada 2,5 s sin fin, en todos los equipos.
       Flechas para avanzar o retroceder a mano. Se pausa con el mouse encima, al enfocarlo
       con teclado o si la pestaña no está visible. */
    function carruseles() {
        document.querySelectorAll('[data-carrusel]').forEach((marco) => {
            const pista = marco.querySelector('ul');
            const btnAnt = marco.querySelector('[data-carrusel-ant]');
            const btnSig = marco.querySelector('[data-carrusel-sig]');
            const originales = [...pista.children];
            const n = originales.length;
            if (n < 2) return;
            // Copias al final para que el giro sea continuo; son decorativas para lectores de pantalla
            originales.forEach((li) => {
                const c = li.cloneNode(true);
                c.setAttribute('aria-hidden', 'true');
                pista.appendChild(c);
            });
            let i = 0;
            let pausa = false;
            const paso = () => {
                const li = pista.children[0];
                return li.getBoundingClientRect().width + parseFloat(getComputedStyle(pista).columnGap || 0);
            };
            const mover = (animar) => {
                pista.style.transition = animar ? 'transform 700ms cubic-bezier(.65, 0, .35, 1)' : 'none';
                pista.style.transform = `translateX(${-i * paso()}px)`;
            };
            pista.addEventListener('transitionend', () => {
                if (i >= n) { i -= n; mover(false); }   // vuelve al inicio sin que se note
            });
            const ir = (dir) => {
                if (i >= n) { i -= n; mover(false); }
                if (dir < 0 && i <= 0) {                // antes del primero: salta a las copias sin que se note
                    i = n; mover(false);
                    void pista.offsetWidth;             // aplica el salto antes de animar
                }
                i += dir;
                mover(true);
            };
            let reloj = null;
            const iniciar = () => {
                clearInterval(reloj);
                reloj = setInterval(() => { if (!pausa && !document.hidden) ir(1); }, 2500);
            };
            iniciar();
            // Un clic en las flechas reinicia la cuenta para que el giro automático no "salte" justo después
            btnAnt?.addEventListener('click', () => { ir(-1); iniciar(); });
            btnSig?.addEventListener('click', () => { ir(1); iniciar(); });
            marco.addEventListener('mouseenter', () => { pausa = true; });
            marco.addEventListener('mouseleave', () => { pausa = false; });
            marco.addEventListener('focusin', () => { pausa = true; });
            marco.addEventListener('focusout', () => { pausa = false; });
            window.addEventListener('resize', () => mover(false));
        });
    }

    /* Aviso del festival (solo Inicio): se abre al entrar; al cerrarlo queda un botón pequeño abajo a la izquierda
       que lo vuelve a abrir. En la misma visita ya no se abre solo, aparece directamente minimizado. */
    function avisoFestival() {
        const dlg = document.querySelector('[data-aviso-festival]');
        const mini = document.querySelector('[data-aviso-mini]');
        if (!dlg || !mini || typeof dlg.showModal !== 'function') return;
        const guardar = () => { try { sessionStorage.setItem('avisoFestival', 'cerrado'); } catch (e) { /* sin almacenamiento */ } };
        const abrir = () => { mini.hidden = true; dlg.showModal(); };
        dlg.addEventListener('close', () => { mini.hidden = false; guardar(); });
        dlg.querySelector('[data-aviso-cerrar]').addEventListener('click', () => dlg.close());
        dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });   // clic en el fondo oscuro
        mini.addEventListener('click', abrir);

        // Cuenta regresiva hasta el día del festival (hora de Colombia)
        const fin = new Date(dlg.dataset.fecha).getTime();
        const cuenta = dlg.querySelector('[data-cuenta]');
        const hoy = dlg.querySelector('[data-cuenta-hoy]');
        const miniTexto = mini.querySelector('[data-mini-texto]');
        const nums = {};
        cuenta.querySelectorAll('[data-c]').forEach((n) => { nums[n.dataset.c] = n; });
        const poner = (n, v) => {
            const t = String(v).padStart(2, '0');
            if (n.textContent === t) return;
            n.textContent = t;
            n.classList.remove('tic'); void n.offsetWidth; n.classList.add('tic');   // reinicia la animación del dígito
        };
        let reloj;
        const pintar = () => {
            const ms = fin - Date.now();
            if (!(ms > 0)) {   // ya es el día (o la fecha no es válida)
                cuenta.hidden = true; hoy.hidden = false;
                miniTexto.textContent = '¡Es hoy! Te esperamos';
                clearInterval(reloj);
                return;
            }
            const d = Math.floor(ms / 864e5), h = Math.floor(ms / 36e5) % 24, m = Math.floor(ms / 6e4) % 60, s = Math.floor(ms / 1e3) % 60;
            poner(nums.d, d); poner(nums.h, h); poner(nums.m, m); poner(nums.s, s);
            const falta = d > 0 ? `Faltan ${d} ${d === 1 ? 'día' : 'días'}` : `Faltan ${h} h ${m} min`;
            miniTexto.textContent = `${falta} · ${miniTexto.dataset.corta}`;
        };
        pintar();
        reloj = setInterval(pintar, 1000);

        // Foto: se mueve un poco siguiendo el cursor (solo con mouse)
        const foto = dlg.querySelector('[data-aviso-foto]');
        const fotoImg = foto && foto.querySelector('img');
        if (foto && fotoImg && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            foto.addEventListener('pointermove', (e) => {
                const r = foto.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
                fotoImg.style.transform = `scale(1.08) translate(${(-x * 14).toFixed(1)}px, ${(-y * 14).toFixed(1)}px)`;
            });
            foto.addEventListener('pointerleave', () => { fotoImg.style.transform = ''; });
        }

        let cerrado = false;
        try { cerrado = sessionStorage.getItem('avisoFestival') === 'cerrado'; } catch (e) { /* sin almacenamiento */ }
        if (cerrado) mini.hidden = false;
        else setTimeout(abrir, 600);
    }

    /* Festival: en tablet y móvil la línea avanza con el scroll y cada edición aparece al llegar a ella */
    function lineaTiempo() {
        const linea = document.querySelector('[data-linea-tiempo]');
        if (!linea) return;
        const hitos = [...linea.querySelectorAll('.hito')];
        let pendiente = false;
        const avanzar = () => {
            pendiente = false;
            const punta = window.innerHeight * .75;   // hasta dónde llega la línea en pantalla
            const r = linea.getBoundingClientRect();
            const p = Math.min(1, Math.max(0, (punta - r.top) / r.height));
            linea.style.setProperty('--progreso', p.toFixed(3));
            // cada edición aparece cuando la línea alcanza su año (y ya no se vuelve a ocultar)
            hitos.forEach((h) => { if (h.getBoundingClientRect().top + 10 < punta) h.classList.add('visible'); });
        };
        window.addEventListener('scroll', () => { if (!pendiente) { pendiente = true; requestAnimationFrame(avanzar); } }, { passive: true });
        window.addEventListener('resize', avanzar);
        avanzar();
    }

    /* Tarjetas en tablet y móvil: una a la vez con flechas a los lados (el diseño lo activa el CSS) */
    function deslizadores() {
        const svg = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
        document.querySelectorAll('[data-deslizador]').forEach((pista) => {
            const marco = document.createElement('div');
            marco.className = 'deslizador-marco';
            pista.before(marco);
            const crear = (clase, texto) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = `deslizador__flecha deslizador__flecha--${clase}`;
                b.setAttribute('aria-label', texto);
                b.innerHTML = svg;
                return b;
            };
            const ant = crear('ant', 'Tarjeta anterior');
            const sig = crear('sig', 'Tarjeta siguiente');
            // Puntitos: uno por tarjeta visible; el activo se alarga
            const puntos = document.createElement('div');
            puntos.className = 'deslizador__puntos';
            puntos.setAttribute('role', 'group');
            puntos.setAttribute('aria-label', 'Elegir tarjeta');
            marco.append(ant, pista, sig, puntos);

            const paso = () => pista.clientWidth + parseFloat(getComputedStyle(pista).columnGap || 0);
            const visibles = () => [...pista.children].filter((c) => !c.hidden);
            const pintarPuntos = (n) => {
                puntos.replaceChildren(...Array.from({ length: n }, (_, i) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'deslizador__punto';
                    b.setAttribute('aria-label', `Ir a la tarjeta ${i + 1} de ${n}`);
                    b.addEventListener('click', () => pista.scrollTo({ left: i * paso() }));
                    return b;
                }));
                puntos.hidden = n < 2;
            };
            const actualizar = () => {
                const max = pista.scrollWidth - pista.clientWidth - 2;
                ant.disabled = pista.scrollLeft <= 2;
                sig.disabled = pista.scrollLeft >= max;
                const n = visibles().length;
                if (puntos.children.length !== n) pintarPuntos(n);
                const activo = Math.min(n - 1, Math.round(pista.scrollLeft / (paso() || 1)));
                [...puntos.children].forEach((b, i) => b.setAttribute('aria-current', String(i === activo)));
            };
            ant.addEventListener('click', () => pista.scrollBy({ left: -paso() }));
            sig.addEventListener('click', () => pista.scrollBy({ left: paso() }));
            pista.addEventListener('scroll', actualizar, { passive: true });
            window.addEventListener('resize', actualizar);
            actualizar();
        });
    }

    /* Festival: una dinámica distinta por actividad */
    function actividadesFestival() {
        // 1. Lupa: sigue el cursor o el dedo
        document.querySelectorAll('[data-lupa]').forEach((lupa) => {
            const mover = (e) => {
                const r = lupa.getBoundingClientRect();
                lupa.style.setProperty('--x', `${e.clientX - r.left}px`);
                lupa.style.setProperty('--y', `${e.clientY - r.top}px`);
            };
            lupa.addEventListener('pointermove', mover);
            lupa.addEventListener('pointerdown', mover);
        });

        // 2. Charla: preguntas reales sobre las aves de la serranía
        const preguntas = [
            ['¿Cuál es el ave emblema de Dosquebradas?', 'El saltarín moñudo (Masius chrysopterus). Mide unos 11 cm y vive en el sotobosque.'],
            ['¿Llegan aves migratorias a la serranía?', 'Sí, como la reinita gorginaranja, que viaja desde Norteamérica.'],
            ['¿Qué necesito para empezar a observar aves?', 'Binoculares, ropa de colores neutros, silencio y paciencia. ¡Nuestros guías te acompañan!'],
            ['¿Qué es el DCS Alto del Nudo?', 'Un área protegida de 2.802 hectáreas entre Dosquebradas, Pereira, Marsella y Santa Rosa de Cabal.'],
            ['¿Por qué cuidamos al tigrillo andino?', 'Es un felino en peligro que regula la fauna pequeña. Si está presente, el bosque está sano.'],
        ];
        document.querySelectorAll('[data-charla]').forEach((caja) => {
            const p = caja.querySelector('[data-pregunta]');
            const r = caja.querySelector('[data-respuesta]');
            let i = 0;
            const mostrar = () => {
                p.classList.remove('visible'); r.classList.remove('visible');
                p.textContent = preguntas[i][0]; r.textContent = preguntas[i][1];
                requestAnimationFrame(() => {
                    p.classList.add('visible');
                    setTimeout(() => r.classList.add('visible'), 500);
                });
                i = (i + 1) % preguntas.length;
            };
            caja.querySelector('[data-otra]').addEventListener('click', mostrar);
            new IntersectionObserver(([e], o) => { if (e.isIntersecting) { mostrar(); o.disconnect(); } }, { threshold: .4 }).observe(caja);
        });

        // 3. Cámara: flash, contador y otra ave en el visor después de cada foto
        document.querySelectorAll('[data-camara]').forEach((cam) => {
            const contador = cam.querySelector('[data-contador]');
            const img = cam.querySelector('[data-foto]');
            const lista = JSON.parse(cam.dataset.fotos || '[]');
            lista.forEach((f) => { const p = new Image(); p.src = f.src; }); // precarga
            let fotos = 0;
            cam.querySelector('[data-obturador]').addEventListener('click', () => {
                fotos++;
                cam.classList.remove('disparo');
                void cam.offsetWidth; // reinicia la animación
                cam.classList.add('disparo');
                contador.textContent = fotos === 1 ? '¡1 foto tomada!' : `¡${fotos} fotos tomadas!`;
                if (lista.length > 1) {
                    const sig = lista[fotos % lista.length];
                    setTimeout(() => { img.src = sig.src; img.alt = sig.alt; }, 450); // cambia al terminar el flash
                }
            });
        });

        // 4. Tarjeta "¿Quién soy?": al voltear muestra la respuesta; al volver, pasa a la siguiente adivinanza
        document.querySelectorAll('[data-volteo]').forEach((t) => {
            const lista = JSON.parse(t.dataset.adivinanzas || '[]');
            lista.forEach((a) => { const p = new Image(); p.src = a.img; });
            const $ = (s) => t.querySelector(s);
            let i = 0;
            t.addEventListener('click', () => {
                const mostrandoRespuesta = t.getAttribute('aria-pressed') === 'true';
                if (!mostrandoRespuesta) {
                    t.setAttribute('aria-pressed', 'true');
                    return;
                }
                // Siguiente adivinanza: el frente se actualiza antes de girar; el reverso, cuando ya no se ve
                i = (i + 1) % lista.length;
                const a = lista[i];
                $('[data-v-pista]').textContent = a.pista;
                $('[data-v-contador]').textContent = `${i + 1} / ${lista.length}`;
                t.setAttribute('aria-pressed', 'false');
                setTimeout(() => {
                    $('[data-v-img]').src = a.img;
                    $('[data-v-nombre]').textContent = a.nombre;
                    $('[data-v-cientifico]').textContent = a.cientifico;
                }, 350);
            });
        });
    }

    /* Menú móvil: abre 250 ms, cierra 180 ms (definido en CSS) */
    function menuMovil() {
        const btn = document.querySelector('[data-menu-btn]');
        const menu = document.querySelector('[data-menu]');
        if (!btn || !menu) return;
        const alternar = (abrir) => {
            btn.setAttribute('aria-expanded', String(abrir));
            menu.classList.toggle('abierto', abrir);
            btn.querySelector('.sr').textContent = abrir ? 'Cerrar menú' : 'Abrir menú';
        };
        btn.addEventListener('click', () => alternar(btn.getAttribute('aria-expanded') !== 'true'));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') alternar(false); });
        document.addEventListener('click', (e) => {
            if (menu.classList.contains('abierto') && !menu.contains(e.target) && !btn.contains(e.target)) alternar(false);
        });
    }

    /* Cabecera: deja de pintar la franja verde en cuanto la página se desplaza */
    function cabeceraFlotante() {
        const cab = document.querySelector('[data-cabecera]');
        if (!cab) return;
        // La barra de anuncio mide ~45 px: pasada esa altura la cabecera queda pegada arriba y se vuelve transparente
        const revisar = () => cab.classList.toggle('desplazada', window.scrollY > 50);
        window.addEventListener('scroll', revisar, { passive: true });
        revisar();
    }

    /* Listas desplegables bonitas: reemplazan visualmente el <select> nativo, que sigue enviando el valor */
    function listasDesplegables() {
        document.querySelectorAll('.campo select').forEach((select) => {
            const opciones = [...select.options];
            const caja = document.createElement('div');
            caja.className = 'lista';
            const boton = document.createElement('button');
            boton.type = 'button';
            boton.className = 'lista__boton';
            boton.setAttribute('aria-haspopup', 'listbox');
            boton.setAttribute('aria-expanded', 'false');
            const etiqueta = select.closest('.campo').querySelector('label');
            if (etiqueta) { boton.id = select.id + '-boton'; boton.setAttribute('aria-labelledby', etiqueta.id || (etiqueta.id = select.id + '-etq')); }
            const panel = document.createElement('ul');
            panel.className = 'lista__panel';
            panel.setAttribute('role', 'listbox');
            panel.tabIndex = -1;

            opciones.forEach((op, i) => {
                if (i === 0 && op.value === '') return; // el texto de ayuda no es una opción
                const li = document.createElement('li');
                li.className = 'lista__opcion';
                li.setAttribute('role', 'option');
                li.dataset.valor = op.value;
                li.innerHTML = `<span></span><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4.5 4.5L19 7"/></svg>`;
                li.querySelector('span').textContent = op.textContent;
                panel.appendChild(li);
            });
            const items = [...panel.children];
            let activo = -1;

            const pintar = () => {
                const elegida = select.selectedIndex > 0 ? select.options[select.selectedIndex] : null;
                boton.textContent = elegida ? elegida.textContent : select.options[0].textContent;
                boton.classList.toggle('lista__boton--vacio', !elegida);
                items.forEach((li) => li.setAttribute('aria-selected', String(li.dataset.valor === select.value && select.value !== '')));
            };
            const marcar = (i) => {
                items.forEach((li, k) => li.classList.toggle('activa', k === i));
                activo = i;
                if (items[i]) items[i].scrollIntoView({ block: 'nearest' });
            };
            const abrir = () => {
                caja.classList.add('abierta');
                boton.setAttribute('aria-expanded', 'true');
                marcar(Math.max(0, items.findIndex((li) => li.getAttribute('aria-selected') === 'true')));
            };
            const cerrar = () => { caja.classList.remove('abierta'); boton.setAttribute('aria-expanded', 'false'); };
            const elegir = (i) => {
                select.value = items[i].dataset.valor;
                select.dispatchEvent(new Event('change', { bubbles: true }));
                pintar(); cerrar(); boton.focus();
            };

            boton.addEventListener('click', () => (caja.classList.contains('abierta') ? cerrar() : abrir()));
            boton.addEventListener('keydown', (e) => {
                const abierta = caja.classList.contains('abierta');
                if (['ArrowDown', 'ArrowUp'].includes(e.key)) {
                    e.preventDefault();
                    if (!abierta) return abrir();
                    marcar(Math.min(items.length - 1, Math.max(0, activo + (e.key === 'ArrowDown' ? 1 : -1))));
                } else if ((e.key === 'Enter' || e.key === ' ') && abierta) {
                    e.preventDefault(); if (activo >= 0) elegir(activo);
                } else if (e.key === 'Escape') { cerrar(); }
            });
            items.forEach((li, i) => {
                li.addEventListener('mousemove', () => marcar(i));
                li.addEventListener('click', () => elegir(i));
            });
            document.addEventListener('click', (e) => { if (!caja.contains(e.target)) cerrar(); });

            select.classList.add('lista__nativo');
            select.tabIndex = -1;
            select.setAttribute('aria-hidden', 'true');
            select.after(caja);
            caja.append(boton, panel);
            if (select.getAttribute('aria-invalid') === 'true') boton.classList.add('lista__boton--error');
            pintar();
        });
    }

    /* Filtros: cambio instantáneo, sin animación (uso frecuente) */
    function filtros() {
        document.querySelectorAll('[data-filtros]').forEach((grupo) => {
            const destino = document.querySelector(`[data-filtrable="${grupo.dataset.filtros}"]`);
            if (!destino) return;
            grupo.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-filtro]');
                if (!btn) return;
                grupo.querySelectorAll('[data-filtro]').forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
                const valor = btn.dataset.filtro;
                // Deja el filtro activo en el contenedor para que el CSS ajuste el acomodo (p. ej. la galería)
                destino.dataset.filtroActivo = valor;
                const limite = parseInt(destino.dataset.limite || '0', 10);
                let visibles = 0;
                destino.querySelectorAll('[data-categoria]').forEach((item) => {
                    const oculto = item.dataset.extra === 'true' && !destino.classList.contains('con-mas');
                    let ocultar = oculto || (valor !== 'todos' && item.dataset.categoria !== valor);
                    if (!ocultar && limite) { visibles++; ocultar = visibles > limite; }
                    item.hidden = ocultar;
                });
                // En la barra deslizable, el filtro elegido queda a la vista
                btn.scrollIntoView({ inline: 'nearest', block: 'nearest' });
                // Si las tarjetas están en deslizador, vuelve a la primera y actualiza las flechas
                if (destino.hasAttribute('data-deslizador')) {
                    destino.scrollTo({ left: 0, behavior: 'auto' });
                    destino.dispatchEvent(new Event('scroll'));
                }
            });
        });
    }

    /* Galería: "Cargar más fotos" */
    function cargarMas() {
        const btn = document.querySelector('[data-cargar-mas]');
        if (!btn) return;
        btn.addEventListener('click', () => {
            const destino = document.querySelector('[data-filtrable="galeria"]');
            destino.classList.add('con-mas');
            const activo = document.querySelector('[data-filtros="galeria"] [aria-pressed="true"]');
            const valor = activo ? activo.dataset.filtro : 'todos';
            destino.querySelectorAll('[data-extra="true"]').forEach((item) => {
                item.hidden = valor !== 'todos' && item.dataset.categoria !== valor;
            });
            btn.remove();
        });
    }

    /* Visor de imágenes: cualquier elemento con data-ampliar */
    function visor() {
        const dlg = document.querySelector('[data-visor]');
        if (!dlg || typeof dlg.showModal !== 'function') return;
        const img = dlg.querySelector('[data-visor-img]');
        const pie = dlg.querySelector('[data-visor-pie]');
        document.addEventListener('click', (e) => {
            const d = e.target.closest('[data-ampliar]');
            if (!d) return;
            e.preventDefault();
            img.src = d.dataset.ampliar;
            img.alt = d.dataset.titulo || '';
            pie.textContent = d.dataset.titulo || '';
            dlg.showModal();
        });
        dlg.querySelector('[data-visor-cerrar]').addEventListener('click', () => dlg.close());
        dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
    }

    // Copiar al portapapeles (número de donación)
    document.addEventListener('click', async (e) => {
        const b = e.target.closest('[data-copiar]');
        if (!b) return;
        const original = b.dataset.textoOriginal || (b.dataset.textoOriginal = b.textContent);
        try {
            await navigator.clipboard.writeText(b.dataset.copiar);
            b.textContent = '¡Copiado!';
        } catch {
            b.textContent = b.dataset.copiar;   // sin permiso: al menos se ve el número completo
        }
        clearTimeout(b._t);
        b._t = setTimeout(() => { b.textContent = original; }, 2000);
    });
})();
