document.addEventListener('DOMContentLoaded', () => {
    // Menú móvil
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            const open = mainNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', String(open));
        });
    }

    // Calendario de citas (del socio o de administración)
    const calEl = document.querySelector('[data-calendar]');
    if (calEl) {
        let eventos;
        try {
            eventos = JSON.parse(calEl.dataset.eventos || '[]');
        } catch (error) {
            console.error('No se pudieron cargar las citas del calendario.', error);
            eventos = [];
        }
        const titleEl = document.getElementById('calTitle');
        const detailEl = document.getElementById('calDetail');
        const prevBtn = document.getElementById('calPrev');
        const nextBtn = document.getElementById('calNext');

        let viewDate = new Date();
        if (eventos.length > 0 && eventos[0].fecha) {
            const parts = eventos[0].fecha.split('-');
            viewDate = new Date(Number(parts[0]), Number(parts[1]) - 1, 1);
        } else {
            viewDate = new Date(viewDate.getFullYear(), viewDate.getMonth(), 1);
        }

        const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        const dow = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];

        function pad(n) { return String(n).padStart(2, '0'); }

        function renderCalendar() {
            const year = viewDate.getFullYear();
            const month = viewDate.getMonth();
            titleEl.textContent = `${meses[month]} ${year}`;
            calEl.innerHTML = '';

            dow.forEach(d => {
                const h = document.createElement('div');
                h.className = 'cal-dow';
                h.textContent = d;
                calEl.appendChild(h);
            });

            const firstDay = new Date(year, month, 1);
            const startOffset = (firstDay.getDay() + 6) % 7; // Lunes = 0
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < startOffset; i++) {
                const empty = document.createElement('div');
                empty.className = 'cal-day empty';
                calEl.appendChild(empty);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const iso = `${year}-${pad(month + 1)}-${pad(day)}`;
                const dayEvs = eventos.filter(ev => ev && ev.fecha === iso);

                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'cal-day' + (dayEvs.length ? ' has-cita' : '');
                const dayLabel = document.createElement('span');
                dayLabel.textContent = String(day);
                cell.appendChild(dayLabel);
                if (dayEvs.length) {
                    const count = document.createElement('span');
                    count.className = 'cal-dot';
                    count.textContent = `${dayEvs.length} cita(s)`;
                    cell.appendChild(count);
                }

                cell.addEventListener('click', () => {
                    document.querySelectorAll('.cal-day').forEach(el => el.classList.remove('selected'));
                    cell.classList.add('selected');
                    detailEl.replaceChildren();
                    const heading = document.createElement('strong');
                    if (!dayEvs.length) {
                        heading.textContent = `${pad(day)}/${pad(month + 1)}/${year}:`;
                        detailEl.append(heading, document.createTextNode(' Sin citas programadas.'));
                    } else {
                        heading.textContent = `Citas del ${pad(day)}/${pad(month + 1)}/${year}:`;
                        const list = document.createElement('ul');
                        list.className = 'mt-sm';
                        dayEvs.forEach(event => {
                            const item = document.createElement('li');
                            const service = document.createElement('strong');
                            service.textContent = String(event.servicio || 'Servicio');
                            item.append(service, document.createTextNode(` — Fecha: ${event.fecha} · Hora: ${event.hora}`));
                            if (event.socio) {
                                item.append(document.createTextNode(` · Socio: ${event.socio} (@${event.usuario || ''})`));
                            }
                            item.append(document.createTextNode(` (${event.estado || 'Programada'})`));
                            list.appendChild(item);
                        });
                        detailEl.append(heading, list);
                    }
                });

                calEl.appendChild(cell);
            }
        }

        prevBtn?.addEventListener('click', () => { viewDate.setMonth(viewDate.getMonth() - 1); renderCalendar(); });
        nextBtn?.addEventListener('click', () => { viewDate.setMonth(viewDate.getMonth() + 1); renderCalendar(); });
        renderCalendar();
    }

    // Filtro y carrito cliente en Productos (Socio)
    const filtroInput = document.getElementById('filtroProducto');
    const prodCards = document.querySelectorAll('.prod-card');
    if (filtroInput && prodCards.length) {
        filtroInput.addEventListener('input', () => {
            const q = filtroInput.value.trim().toLowerCase();
            prodCards.forEach(card => {
                const hay = (card.dataset.nombre || '').includes(q);
                card.style.display = hay ? '' : 'none';
            });
        });
    }

    const cartItemsEl = document.getElementById('carritoItems');
    const cartTotalEl = document.getElementById('carritoTotal');
    const vaciarBtn = document.getElementById('vaciarCarrito');
    if (cartItemsEl && cartTotalEl) {
        let carrito = [];
        try {
            const guardado = JSON.parse(sessionStorage.getItem('club_carrito') || '[]');
            if (Array.isArray(guardado)) {
                carrito = guardado.filter(item =>
                    item && /^\d+$/.test(String(item.id)) && typeof item.nombre === 'string' &&
                    Number.isFinite(Number(item.precio)) && Number(item.precio) >= 0 &&
                    Number.isInteger(Number(item.cant)) && Number(item.cant) > 0
                ).map(item => ({
                    id: String(item.id),
                    nombre: item.nombre,
                    precio: Number(item.precio),
                    cant: Number(item.cant)
                }));
            }
        } catch (error) {
            console.error('No se pudo recuperar el carrito guardado.', error);
        }

        function renderCart() {
            sessionStorage.setItem('club_carrito', JSON.stringify(carrito));
            if (!carrito.length) {
                cartItemsEl.replaceChildren(document.createTextNode('Tu carrito está vacío.'));
                cartTotalEl.textContent = '0,00 €';
                return;
            }
            let total = 0;
            const list = document.createElement('ul');
            list.className = 'news-list';
            carrito.forEach((item, idx) => {
                const sub = item.precio * item.cant;
                total += sub;
                const row = document.createElement('li');
                row.className = 'news-item cart-item';
                const description = document.createElement('span');
                const name = document.createElement('strong');
                name.textContent = item.nombre;
                description.append(name, document.createTextNode(` × ${item.cant} (${sub.toFixed(2).replace('.', ',')} €)`));
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'btn btn-secondary btn-sm';
                remove.dataset.remove = String(idx);
                remove.textContent = 'Quitar';
                row.append(description, remove);
                list.appendChild(row);
            });

            cartItemsEl.replaceChildren(list);
            cartTotalEl.textContent = `${total.toFixed(2).replace('.', ',')} €`;

            cartItemsEl.querySelectorAll('[data-remove]').forEach(btn => {
                btn.addEventListener('click', () => {
                    carrito.splice(Number(btn.dataset.remove), 1);
                    renderCart();
                });
            });
        }

        document.querySelectorAll('.btn-add-cart').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const nombre = btn.dataset.nombre || '';
                const precio = Number(btn.dataset.precio);
                if (!/^\d+$/.test(id || '') || !Number.isFinite(precio) || precio < 0) return;
                const existing = carrito.find(i => i.id === id);
                if (existing) {
                    existing.cant += 1;
                } else {
                    carrito.push({ id, nombre, precio, cant: 1 });
                }
                renderCart();
            });
        });

        vaciarBtn?.addEventListener('click', () => {
            carrito = [];
            renderCart();
        });

        renderCart();
    }
});
