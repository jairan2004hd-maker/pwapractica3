let total = 0;
        const listaCarrito = document.getElementById("lista-carrito");
        const totalElemento = document.getElementById("total");

        function agregarAlCarrito(nombre, precio) {
            const li = document.createElement("li");
            li.textContent = `${nombre} - $${precio.toFixed(2)}`;
            listaCarrito.appendChild(li);

            total += precio;
            totalElemento.textContent = total.toFixed(2);
        }