<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmaceutica</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
    <h1>Inventario General</h1>

    <div class="contenedor-tarjetas">
        <div class="tarjeta">
            <p class="textotitulo">STOCK TOTAL</p>
            <p class="textonum azul">12,482</p> 
            <div class="tarjeta-icon">
                <img src="img/estadistica.svg" alt="" class="estadistica">
                <p class="text azul">+52% este mes</p>
            </div>
            
        </div>
        <div class="tarjeta">
            <p class="textotitulo">VENCIMIENTOS (30D)</p>
            <P class="textonum rojo">142</P>
            <div class="tarjeta-icon">
                <img src="img/peligro.svg" alt="" class="estadistica">
                <p class="text rojo">Acción Requerida</p>
            </div>
        </div>
        <div class="tarjeta">
            <p class="textotitulo">NUEVOS INGRESOS</p>
            <P class="textonum">28</P>
            <p class="text">Últimas 24 horas</p>
        </div>
        <div class="tarjeta-azul">
            <p class="textotitulo blanco">ESTADO DE PEDIDOS</p>
            <P class="textonum blanco">Activo</P>
            <p class="text blanco">92% eficiencia logística</p>
        </div>
    </div>

    <br>

    <div class="farmaceutica">
        <div class="containe">
            <div class="encabezado">
                <div class="container-icon">
                    <div class="icon">
                        <img src="img/medicamento.svg" alt="">
                    </div>
                    <h3>Medicamentos</h3>
                </div>
                
                <div class="acciones">
                    <button id="btnAgregar" class="btn-accion"><img src="img/agregar.svg" alt=""></button>
                    <button class="btn-accion"><img src="img/editar.svg" alt=""></button>
                    <button class="btn-accion"><img src="img/eliminar.svg" alt=""></button>
                </div>
            </div>
        <table id="farmaceuticaTable">
            <thead>
                <tr>
                    <th>Código Único</th>
                    <th>Nombre Comercial</th>
                    <th>Nombre Generico</th>
                    <th>Forma</th>
                    <th>Conc.</th>
                    <th>Receta</th>
                </tr>
            </thead>
            <tbody id="datamedicamentos">

            </tbody>
        </table>
        </div>

        <div class="containe">
            <div class="encabezado">
                <div class="container-icon">
                    <div class="icon">
                        <img src="img/categorias.svg" alt="">
                    </div>
                    <h3>Categorías</h3>
                </div>
                
                <div class="acciones">
                    <button id="btnAgregar2" class="btn-accion"><img src="img/agregar.svg" alt=""></button>
                    <button class="btn-accion"><img src="img/editar.svg" alt=""></button>
                    <button class="btn-accion"><img src="img/eliminar.svg" alt=""></button>
                </div>
            </div>
        <table>
            <thead>
                <tr>
                    <th><br></th>
                    <th>Nombre de la Categoría</th>
                </tr>
            </thead>
            <tbody id="datacategorias">

            </tbody>
        </table>
        </div>
    </div>

    <br>

    <div class="containe">
        <div class="encabezado">
            <div class="container-icon">
                <div class="icon">
                    <img src="img/lote.svg" alt="">
                </div>
                <h3>Trazabilidad de Lotes</h3>
            </div>

            <div class="group-botones">
                <button id="btnAgregar3" class="btn-botones agregar">Agregar Lote</button>
                <button id="btn-Editar" class="btn-botones">Editar</button>
                <button id="btn-Eliminar" class="btn-botones">Eliminar</button>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>N° Lote</th>
                    <th>Ingreso</th>
                    <th>Caducidad</th>
                    <th>Stock</th>
                    <th>Ubicación</th>
                    <th>P. Compra</th>
                    <th>P. Venta</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody id="datalotes">

            </tbody>
        </table>
    </div>
    <dialog id="modalMedicamentos">
        <div class="formulario">
            <div class="tema">
                <h2>Medicamentos</h2>
            </div>
            <form id="formFarmaceutica">

                <label for="">Código Único:</label>
                <input type="text" id="codigo" name="codigo" class="form-control" required>

                <label for="">Nombre Comercial:</label>
                <input type="text" id="nombrecomercial" name="nombrecomercial" class="form-control" required>

                <label for="">Nombre Generico:</label>
                <input type="text" id="nombregenerico" name="nombregenerico" class="form-control" required>

                <label for="">Concentración:</label>
                <input type="text" id="concentracion" name="concentracion" class="form-control" required>

                <label for="">Receta:</label>
                <input type="text" id="receta" name="receta" class="form-control" required>

                <div class="containerbuttons">
                    <button type="submit" id="btn" class="botones">Guardar</button>
                    <button type="button" id="btnCancelar" class="botones">Cancelar</button>
                </div>
            </form>
        </div>
    </dialog>
    <dialog id="modalCategorias">
        <div class="formulario">
            <div class="tema">
                <h2>Categorias:</h2>
            </div>
            <form id="formFarmaceutica">
                <label for="">Nombre de Categoria:</label>
                <input type="text" id="nombrecategoria" name="nombrecategoria" class="form-control" required>

                <div class="containerbuttons">
                    <button type="submit" id="btn" class="botones">Guardar</button>
                    <button type="button" id="btnCancelar" class="botones">Cancelar</button>
                </div>
            </form>
        </div>
    </dialog>
    <dialog id="modalLotes">
        <div class="formulario">
            <div class="tema">
                <h2>Inventario Lotes:</h2>
            </div>
            <form id="formFarmaceutica">
                <label for="">Número de Lote:</label>
                <input type="text" id="numerolote" name="numerolote" class="form-control" required>
                <div class="fechalote">
                    <label for="">Fecha de Ingreso:</label>
                    <input type="date" id="fechaingreso" name="fechaingreso" class="form-control" required>

                    <label for="">Fecha de caducidad:</label>
                    <input type="date" id="fechacaducidad" name="fechacaducidad" class="form-control" required>
                </div>

                <label for="">Existencias:</label>
                <input type="text" id="existencias" name="existencias" class="form-control" required>

                <label for="">Ubicación:</label>
                <input type="text" id="ubicacion" name="ubicacion" class="form-control" required>

                <div>
                    <label for="">Precio de Compra:</label>
                    <input type="number" stat="0.01" id="preciocompra" name="preciocompra" class="form-control" required>

                    <label for="">Precio de Venta:</label>
                    <input type="number" stat="0.01" id="precioventa" name="precioventa" class="form-control" required>
                </div>

                <div class="containerbuttons">
                    <button type="submit" id="btn" class="botones">Guardar</button>
                    <button type="button" id="btnCancelar" class="botones">Cancelar</button>
                </div>
            </form>
        </div>
    </dialog>

    <script src="js/app.js"></script>
    </main>

    <!-- 
    <main class=""container>
        <section class="grid">
            <article class="card span-2"></article>
            <article class="card sapn-2"></article>
            <article class="card span-2"></article>
            <article class="card span-2"></article>
            <article class="card span-2"></article>
            <article class="card span-5"></article>
            <article class="card span-3"></article>
            <article class="card span-full"></article>
        </section>
    </main>
    -->
    
</body>
</html>