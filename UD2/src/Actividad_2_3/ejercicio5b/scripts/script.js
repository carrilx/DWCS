const productos = [
    {
        "precio": 500,
        "id": 1,
        "title": "Café",
        "thumbnailUrl": "https://picsum.photos/id/0/600"
    },
    {
        "precio": 300,
        "id": 2,
        "title": "Pizza",
        "thumbnailUrl": "https://picsum.photos/id/10/600"
    },
    {
        "precio": 100,
        "id": 3,
        "title": "Agua",
        "thumbnailUrl": "https://picsum.photos/id/20/600"
    },
    {
        "precio": 50,
        "id": 4,
        "title": "Sandía",
        "thumbnailUrl": "https://picsum.photos/id/30/600"
    },
    {
        "precio": 10,
        "id": 5,
        "title": "Mango",
        "thumbnailUrl": "https://picsum.photos/id/40/600"
    },
    {
        "precio": 150,
        "id": 6,
        "title": "Chela",
        "thumbnailUrl": "https://picsum.photos/id/50/600"
    }
]
const $d = document,
$lista_productos = $d.querySelector('#lista-productos'),
$tabla_carrito = $d.querySelector('#body-carrito')
const $footer_carrito = $d.querySelector('#footer-carrito')
let carrito = [];

//Primero creamos el evento de DOM que lleva a cabo las funciones.
$d.addEventListener('DOMContentLoaded', async (ev)=>{
    await recuperarCarrito();
    renderProductos(productos);
    renderCarrito(carrito);
})
//Evento que recoge el click dentro de cualquier parte del contenedor
$lista_productos.addEventListener('click', (ev)=>{
    ev.preventDefault();
    const id = ev.target.dataset.productoId;
    //console.log(id);

    if(id){
        //Si el producto ya existe en el carrito find devuelve el objeto si no undefined
        const productoCarrito= carrito.find(
            el=>el.productoId == id
        )
        if(productoCarrito){
            productoCarrito.cantidad++
        }else{
            carrito.push({
                id: Number(id),
                productoId: Number(id),
                cantidad: 1
            })
        }
        //console.log(carrito)
        renderCarrito(carrito)
        guardarCarrito()
    }
    
})

//Evento para los botones +- de la tabla
$tabla_carrito.addEventListener('click', (ev)=>{
    ev.preventDefault()
    const id = ev.target.dataset.productoCarritoId
    //console.log(id)
    if(id){
        const productoCarrito = carrito.find(
            el=>el.id == id
        )        
        if(ev.target.classList.contains('btn-outline-primary')){
            productoCarrito.cantidad++
        }else if (ev.target.classList.contains('btn-danger')){
            productoCarrito.cantidad--
            //Si llega a 0, se busca en el array su posicion y se elimina
            if(productoCarrito.cantidad === 0){
                const index = carrito.findIndex(
                    el=>el.id == id
                )
                carrito.splice(index, 1)
            }
        }

        renderCarrito(carrito)      
        guardarCarrito()  
    }
})

//Pasamos a crear las funciones
//La primera renderiza cada carta con cada producto mediante map()
function renderProductos(productos){
    $lista_productos.innerHTML = productos.map(producto => `
            <div class="col-12 col-sm-4 col-md-3 col-lg-2 mb-3 d-flex justify-content-center">
                <div class="card">
                    <img src="${producto.thumbnailUrl}" class="card-img-top" alt="item-producto">
                    <div class="card-body">
                        <h5 class="card-title">${producto.title}</h5>
                        <p class="card-text">${producto.precio}</p>
                        <a href="#" class="btn btn-dark" data-producto-id="${producto.id}">Comprar</a>
                    </div>
                </div>
            </div>

        `).join("")

}

//Renderizamos la tabla del carrito donde se acumulan y gestionan los productos
function renderCarrito(carrito){
    let totalProductos = 0;
    let totalPrecio = 0;

    $tabla_carrito.innerHTML = carrito.map((actual, indice)=> {
        const producto = productos.find(
            el => el.id == actual.productoId
        )

        const subtotal = producto.precio * actual.cantidad
        totalProductos += actual.cantidad
        totalPrecio += subtotal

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
        `

    }).join("")
    renderFooterCarrito(carrito.length, totalProductos, totalPrecio)
}

//Renderizamos el pie de la tabla del carrito
function renderFooterCarrito(lleno, cantidad, precio) {
    if(lleno){
        $footer_carrito.innerHTML = `
        <tr>
            <th colspan="2">Total productos</th>
            <td>${cantidad}</td>
            <td></td>
            <td>${precio} €</td>
        </tr>
    `;
    }else{
        $footer_carrito.innerHTML = `
            <tr id="footer-carrito">
            <th scope="row" colspan="5">Carrito vacío - comienza a comprar.</th>
            </tr>
        `
    }
}

//Enviamos el carrito al servidor para recoger con php
async function guardarCarrito(){
    const respuesta = await fetch("guardarCarrito.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(carrito)
    });

    //console.log("Estado HTTP:", respuesta.status);
    //console.log("Carrito guardado:", await respuesta.text());
}

async function recuperarCarrito(){
    const respuesta = await fetch("recuperarCarrito.php")

    if (!respuesta.ok) {
        throw new Error("No se pudo recuperar el carrito");
    }
    carrito = await respuesta.json()
}