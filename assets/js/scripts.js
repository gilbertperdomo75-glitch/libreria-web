document.addEventListener('DOMContentLoaded', function () {


    const navbar = document.getElementById('navbar-principal');
    if (navbar) {
        window.addEventListener('scroll', function () {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    }


    const inputLibros   = document.getElementById('buscadorLibros');
    const gridLibros    = document.getElementById('grid-libros');
    const sinResultados = document.getElementById('sin-resultados');

    if (inputLibros && gridLibros) {
        inputLibros.addEventListener('input', filtrarLibros);
    }


    const botonesGenero = document.querySelectorAll('.btn-filtro');
    let generoActivo = 'todos';

    botonesGenero.forEach(btn => {
        btn.addEventListener('click', function () {
            botonesGenero.forEach(b => b.classList.remove('activo'));
            this.classList.add('activo');
            generoActivo = this.dataset.genero;
            filtrarLibros();
        });
    });

    function filtrarLibros() {
        if (!gridLibros) return;
        const termino = (inputLibros ? inputLibros.value.toLowerCase().trim() : '');
        const items   = gridLibros.querySelectorAll('.libro-item');
        let   visibles = 0;

        items.forEach(item => {
            const titulo  = item.dataset.titulo  || '';
            const autor   = item.dataset.autor   || '';
            const genero  = item.dataset.genero  || '';

            const coincideBusqueda = !termino ||
                titulo.includes(termino) ||
                autor.includes(termino)  ||
                genero.toLowerCase().includes(termino);

            const coincideGenero = generoActivo === 'todos' || genero === generoActivo;

            if (coincideBusqueda && coincideGenero) {
                item.style.display = '';
                visibles++;
            } else {
                item.style.display = 'none';
            }
        });

        if (sinResultados) {
            sinResultados.classList.toggle('d-none', visibles > 0);
        }
    }

 
    const inputAutores = document.getElementById('buscadorAutores');
    const gridAutores  = document.getElementById('grid-autores');
    const sinAutores   = document.getElementById('sin-autores');

    if (inputAutores && gridAutores) {
        inputAutores.addEventListener('input', function () {
            const termino = this.value.toLowerCase().trim();
            const items   = gridAutores.querySelectorAll('.autor-item');
            let   visibles = 0;

            items.forEach(item => {
                const nombre       = item.dataset.nombre       || '';
                const nacionalidad = item.dataset.nacionalidad || '';
                const coincide     = !termino ||
                    nombre.includes(termino) ||
                    nacionalidad.includes(termino);

                item.style.display = coincide ? '' : 'none';
                if (coincide) visibles++;
            });

            if (sinAutores) {
                sinAutores.classList.toggle('d-none', visibles > 0);
            }
        });
    }


    const formContacto = document.getElementById('form-contacto');
    const btnEnviar    = document.getElementById('btn-enviar');

    if (formContacto && btnEnviar) {
        formContacto.addEventListener('submit', function () {
            btnEnviar.disabled = true;
            btnEnviar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';
        });
    }

  
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const destino = document.querySelector(this.getAttribute('href'));
            if (destino) {
                e.preventDefault();
                destino.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    const observador = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity   = '1';
                entry.target.style.transform = 'translateY(0)';
                observador.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.card-libro, .card-autor, .info-card').forEach(el => {
        el.style.opacity    = '0';
        el.style.transform  = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observador.observe(el);
    });

});
