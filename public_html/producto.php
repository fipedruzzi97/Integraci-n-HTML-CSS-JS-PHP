<?php require("encabezado.php"); ?>

<main class="container mt-5 mb-5">
    <section class="row justify-content-center">
        <article class="col-sm-12 col-md-8">
            
            <section class="card border-0 rounded-4 p-4 bg-white shadow">
                <header class="text-center mb-4">
                    <h2 class="text-success fw-bold">Compra realizada</h2>
                    <p class="lead text-secondary">¡Gracias por tu compra! Tu pedido ha sido recibido correctamente.</p>
                </header>
                
                <hr>
                
                <article class="row align-items-center mt-4">
                    <section class="col-sm-12 col-md-5 text-center mb-4 mb-md-0">
                        <figure class="m-0">
                            <img src="assets/img/productoclasico.webp" alt="La Vie Est Belle Clásico" class="img-fluid rounded-3" style="max-height: 30vh; object-fit: contain;">
                        </figure>
                    </section>
                    
                    <section class="col-sm-12 col-md-7">
                        <ul class="list-group list-group-flush border-0">
                            <li class="list-group-item bg-transparent border-bottom">
                                <p class="text-dark fw-bold">Producto:</p> La Vie Est Belle (Lancôme)
                            </li>
                            <li class="list-group-item bg-transparent border-bottom">
                                <p class="text-dark fw-bold">Variante elegida:</p> Clásico
                            </li>
                            <li class="list-group-item bg-transparent border-bottom">
                                <p class="text-dark fw-bold">Presentación:</p> 100ml
                            </li>
                            
                            <?php
                                $dias_entrega = mt_rand(3, 10);
                            ?>
                            
                            <li class="list-group-item bg-transparent border-bottom">
                                <p class="text-dark fw-bold">Tiempo estimado de entrega:</p> 
                                <p class="text-primary fw-bold">Llegará en <?php echo $dias_entrega; ?> días hábiles.</p>
                            </li>
                        </ul>
                    </section>
                </article>
                
                <footer class="text-center mt-5">
                    <a href="index.php" class="btn btn-dark px-5 py-2 rounded-pill fw-bold">Volver a la tienda</a>
                </footer>
            </section>

        </article>
    </section>
</main>

<?php require("pie.php"); ?>