let productos = [];

const $d = document
const $productos = $d.querySelector("#lista-productos");
const $carritoBody = $d.querySelector("#body-carrito");
const $carritoFooter = $d.querySelector("#footer-carrito");

//funcion para crear json con los productos del carrito
function guardarCarrito() {
    fetch("index.php?pagina=carrito", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(carrito)
    });
}


$carritoBody.addEventListener("click",ev=>{
  ev.preventDefault()

  let id=ev.target.dataset.productoCarritoId
  if (id) {
    let productoCarrito=carrito.find(el=>el.id==id)
    //console.log(ev.target.textContent)
    //console.log(ev.target.classList.contains("btn-info"))
    if (ev.target.classList.contains("btn-outline-primary")) {
      productoCarrito.cantidad++
    
      
    } else {
      productoCarrito.cantidad--
    
      if (!productoCarrito.cantidad) {
        let index=carrito.findIndex(el=>el.id==id)
        carrito.splice(index,1)
      }
    }
    renderCarrito(carrito)
    guardarCarrito()
  }
})

function renderCarrito(carrito) {
  let totalProductos = 0;
  let totalPrecio = 0;

  const plantilla = $d.querySelector("#template-producto-carrito");
  const filas = $d.createDocumentFragment();

  carrito.forEach((actual, indice) => {
    const producto = productos.find(
      (elemento) => elemento.id === Number(actual.productoId)
    );

    if (!producto) {
      throw new Error(`No se encontró el producto ${actual.productoId}`);
    }

    const subtotal = Number(producto.precio) * actual.cantidad;
    totalProductos += actual.cantidad;
    totalPrecio += subtotal;

    const fila = plantilla.content.cloneNode(true);
    const celdas = fila.querySelectorAll("td");

    celdas[0].textContent = String(indice + 1);
    celdas[1].textContent = producto.title;
    celdas[2].textContent = String(actual.cantidad);

    celdas[3].querySelectorAll("button").forEach((boton) => {
      boton.dataset.productoCarritoId = actual.id;
    });

    celdas[4].textContent = String(subtotal);
    filas.appendChild(fila);
  });

  $carritoBody.replaceChildren(filas);
  renderFooterCarrito(carrito.length, totalProductos, totalPrecio);
}

function renderFooterCarrito(lleno,cantidad,precio) {
  
  if (lleno) {
    $carritoFooter.innerHTML=`
    <th scope="row" colspan="2">Total productos</th>
      <td>${cantidad}</td>
      <td>
        <button class="btn btn-danger btn-sm" id="vaciar-carrito">
          Vaciar Carrito
        </button>
      </td>
      <td class="font-weight-bold"><span>${precio}</span>&euro;</td>
    `
    $carritoFooter.querySelector("button").addEventListener("click",ev=>{
      ev.preventDefault()
      carrito.splice(0, carrito.length)
      renderCarrito(carrito)
      guardarCarrito()
    })
  } else {
    $carritoFooter.innerHTML=`
    <tr id="footer-carrito">
      <th scope="row" colspan="5">Carrito vacío - comience a comprar!</th>
    </tr>
    `
  }
}

$productos.addEventListener("click", (ev) => {
  ev.preventDefault()
  let id = ev.target.dataset.productoId;
  if (id) {
    //console.log(`Has comprado el producto ${id}`);
    let productoCarrito = carrito.find((el) => el.productoId == id);
    if (productoCarrito) {
      productoCarrito.cantidad++;
    } else {
      let productoCarritoId = carrito.length
        ? Math.max(...carrito.map((el) => el.id)) + 1
        : 1;
      productoCarrito = {
        id: productoCarritoId,
        productoId: id,
        cantidad: 1,
      };
      carrito.push(productoCarrito);
    }
    renderCarrito(carrito);
    guardarCarrito()
  }
});

function renderProductos1(productos) {
  const plantilla = $d.querySelector("#template-producto");
  $productos.replaceChildren();

  productos.forEach((producto) => {
    const tarjeta = plantilla.content.cloneNode(true);
    const imagen = tarjeta.querySelector("img");

    imagen.src = producto.thumbnailUrl;
    imagen.alt = producto.title;
    tarjeta.querySelector(".card-title").textContent = producto.title;
    tarjeta.querySelector(".card-text").textContent = `${producto.precio} €`;
    tarjeta.querySelector(".btn").dataset.productoId = producto.id;

    $productos.appendChild(tarjeta);
  });
}

$d.addEventListener("DOMContentLoaded", async () => {
  try {
    const respuesta = await fetch("index.php?pagina=productos");

    if (!respuesta.ok) {
      throw new Error(`Error HTTP ${respuesta.status}`);
    }

    productos = await respuesta.json();

    if (!Array.isArray(productos)) {
      throw new Error("La respuesta no contiene una lista de productos");
    }

    renderProductos1(productos);
    renderCarrito(carrito);
  } catch (error) {
    console.error("No se pudieron cargar los productos:", error);
    $productos.textContent = "No se pudieron cargar los productos.";
  }
});



function renderCarrito2(carrito) {
    let totalProductos = 0;
    let totalPrecio = 0;

    $carritoBody.innerHTML = carrito.map((actual, indice) => {

        const producto = productos.find(
            el => el.id == actual.productoId
        );

        const subtotal = producto.precio * actual.cantidad;

        totalProductos += actual.cantidad;
        totalPrecio += subtotal;

        return `
            <tr>
                <td>${indice + 1}</td>
                <td>${producto.title}</td>
                <td>${actual.cantidad}</td>
                <td>
                    <button class="btn btn-outline-primary btn-sm"
                        data-producto-carrito-id="${actual.id}">+</button>

                    <button class="btn btn-danger btn-sm"
                        data-producto-carrito-id="${actual.id}">-</button>
                </td>
                <td>${subtotal}</td>
            </tr>
        `;
    }).join("");

    renderFooterCarrito(carrito.length, totalProductos, totalPrecio);
}