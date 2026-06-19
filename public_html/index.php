<?php require("encabezado.php"); ?>

<main class="container-fluid">
    <section class="row banner d-flex justify-content-start mb-4">
        <article class="col-5 m-5 p-4">
            <h1 class="display-4 mt-4">La Vie Est Belle</h1>
            <h2>LANCOME</h2>
            <p class="lead">Perfume de mujer </p>
            <article class="d-flex gap-3">
                <article>
                    <img src="assets/img/floral.png" alt="Floral">
                    <h6 class="mt-1">Floral</h6>
                </article>
                <article>
                    <img src="assets/img/dulce.png" alt="Dulce">
                    <h6 class="mt-1">Dulce</h6>
                </article>
                <article>
                    <img src="assets/img/dia.png" alt="Ideal para todos los días">
                    <h6 class="mt-1">Ideal para todos los días</h6>
                </article>
            </article>
        </article>
        <figure class="col-6 producto d-flex align-items-center justify-content-center">
            <img src="assets/img/perfume.avif" alt="Imagen del producto" class="img-fluid">
        </figure>
    </section>

<section class="container mt-5 mb-5" id="especificaciones">
    <h2 class="text-center mb-4">Especificaciones Técnicas</h2>
    <article class="row justify-content-center">
        <section class="col-sm-12 col-md-10 col-lg-8">
            <section class="card border-0 rounded-4 p-4 bg-white shadow-sm">
                <article class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead>
                            <tr class="border-bottom text-secondary">
                                <th class="pb-3 fw-bold text-dark w-50">Característica</th>
                                <th class="pb-3 fw-bold text-dark">Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-bottom">
                                <td class="py-3">
                                    <header class="d-flex align-items-center gap-3">
                                        <p class="fw-bold text-dark mb-0">Familia Olfativa</p>
                                    </header>
                                </td>
                                <td class="py-3 fw-semibold text-secondary">Floral Frutal Gourmand</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-3">
                                    <header class="d-flex align-items-center gap-3">
                                        <p class="fw-bold text-dark mb-0">Notas de Salida</p>
                                    </header>
                                </td>
                                <td class="py-3 fw-semibold text-secondary">Grosellas negras y pera</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-3">
                                    <header class="d-flex align-items-center gap-3">
                                        <p class="fw-bold text-dark mb-0">Notas de Corazón</p>
                                    </header>
                                </td>
                                <td class="py-3 fw-semibold text-secondary">Iris, jazmín y flor de azahar del naranjo</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-3">
                                    <header class="d-flex align-items-center gap-3">
                                        <p class="fw-bold text-dark mb-0">Notas de Fondo</p>
                                    </header>
                                </td>
                                <td class="py-3 fw-semibold text-secondary">Praliné, vainilla, pachulí y haba tonka</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-3">
                                    <header class="d-flex align-items-center gap-3">
                                        <p class="fw-bold text-dark mb-0">Presentación</p>
                                    </header>
                                </td>
                                <td class="py-3 fw-semibold text-secondary">100 ml - Eau de Parfum</td>
                            </tr>
                            <tr>
                                <td class="py-3">
                                    <header class="d-flex align-items-center gap-3">
                                        <p class="fw-bold text-dark mb-0">Año de Lanzamiento</p>
                                    </header>
                                </td>
                                <td class="py-3 fw-semibold text-secondary">2012</td>
                            </tr>
                        </tbody>
                    </table>
                </article>
            </section>

        </section>
    </article>
</section>

<section class="container mt-5 mb-5">
    <article class="row align-items-center">
        
        <section class="col-sm-12 col-md-6">
            <form action="#" method="POST">
                <fieldset class="p-4 border rounded-4 bg-white shadow-sm">
                    <legend class="fw-bold h4 mb-4 text-dark">Elige tu presentación</legend>

                    <article class="form-check mb-3">
                        <input class="form-check-input border-dark" type="radio" name="variante" id="opcionClasico" value="Clasico" checked 
                               onchange="document.getElementById('opciones').src='assets/img/productoclasico.webp'">
                        <label class="form-check-label fw-semibold text-secondary" for="opcionClasico">
                            La Vie Est Belle - Clásico (100ml)
                        </label>
                    </article>

                    <article class="form-check mb-3">
                        <input class="form-check-input border-dark" type="radio" name="variante" id="opcionIntense" value="Intense" 
                               onchange="document.getElementById('opciones').src='assets/img/productointense.jpg'">
                        <label class="form-check-label fw-semibold text-secondary" for="opcionIntense">
                            La Vie Est Belle - Intense (100ml)
                        </label>
                    </article>

                    <article class="form-check mb-4">
                        <input class="form-check-input border-dark" type="radio" name="variante" id="opcionRose" value="Rose" 
                               onchange="document.getElementById('opciones').src='assets/img/productoenrose.webp'">
                        <label class="form-check-label fw-semibold text-secondary" for="opcionRose">
                            La Vie Est Belle - En Rose (100ml)
                        </label>
                    </article>
                    
                    <input type="button" value="COMPRAR AHORA" class="btn btn-dark w-100 py-2 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalCompra">
                </fieldset>
            </form>
        </section>

        <section class="col-sm-12 col-md-6 text-center mt-4 mt-md-0">
            <figure class="m-0">
                <img id="opciones" src="assets/img/productoclasico.webp" alt="Vista del perfume seleccionado" class="img-fluid imagen-selector">
            </figure>
        </section>

    </article>
</section>


<section class="modal fade" id="modalCompra" tabindex="-1" aria-labelledby="modalTitulo" aria-hidden="true">
    <section class="modal-dialog">
        <article class="modal-content p-3 rounded-4 border-0 shadow">
            
            <header class="modal-header border-bottom-0 pb-0">
                <h2 class="modal-title h5 fw-bold text-dark" id="modalTitulo">Comprar producto</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </header>
            
            <section class="modal-body">
                <form action="compra.php" method="POST">
                    
                    <section class="mb-3">
                        <label for="color" class="form-label fw-semibold text-secondary">Color:</label>
                        <select class="form-select border-dark" name="color" id="color" 
                                onchange="document.getElementById('total').value = '$' + (parseInt(this.value) * parseInt(document.getElementById('cantidad').value))">
                            <option value="30000" selected>Clásico - $30.000</option>
                            <option value="32000">Intense - $32.000</option>
                            <option value="35000">En Rose - $35.000</option>
                        </select>
                    </section>
                    
                    <section class="mb-3">
                        <label for="cantidad" class="form-label fw-semibold text-secondary">Cantidad:</label>
                        <input type="number" class="form-control border-dark" name="cantidad" id="cantidad" value="1">
                    </section>
                    
                    <section class="mb-4">
                        <label for="total" class="form-label fw-semibold text-secondary mb-0">Total:</label>
                        <input type="text" class="form-control-plaintext fs-4 fw-bold text-danger pt-0" name="total" id="total" value="$30000">
                    </section>
                    
                    <button type="submit" class="btn btn-dark w-100 py-2 rounded-pill fw-bold">CONFIRMAR COMPRA</button>
                </form>
            </section>
            
        </article>
    </section>
</section>

<footer class="bg-dark text-white text-center p-3 mt-5">
    <p class="m-0">© 2026 - Pedruzzi Fiamma</p>
</footer>

<?php require("pie.php"); ?>