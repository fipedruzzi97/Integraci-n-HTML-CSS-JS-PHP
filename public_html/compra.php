<?php

if (!empty($_POST['color']) && !empty($_POST['cantidad']) && !empty($_POST['total'])) {
    header("refresh:5; url=producto.php");
    
    $color_elegido = $_POST['color'];
    $cantidad_elegida = $_POST['cantidad'];
    $total_calculado = $_POST['total'];
} else {
    header("refresh:5; url=index.php");
}

require("encabezado.php"); 
?>

<main class="container mt-5 mb-5">
    <section class="row justify-content-center">
        <article class="col-sm-12 col-md-6 text-center">
            
            <?php
            if (!empty($_POST['color']) && !empty($_POST['cantidad']) && !empty($_POST['total'])) {
                echo '<section class="alert alert-success border-0 shadow-sm rounded-4 p-4">';
                echo '  <h2 class="h3 fw-bold text-dark">Procesando tu pedido...</h2>';
                echo '  <hr>';
                echo '  <p class="fs-5">Valor del Color: ' . $color_elegido . '</p>';
                echo '  <p class="fs-5">Cantidad: ' . $cantidad_elegida . ' unidad/es</p>';
                echo '  <p class="fs-5">Monto a facturar: ' . $total_calculado . '</p>';
                echo '  <p class="mt-4 fw-bold text-success">Serás redirigido a tu comprobante en 5 segundos...</p>';
                echo '</section>';
            } else {
                echo '<section class="alert alert-danger border-0 shadow-sm rounded-4 p-4">';
                echo '  <h2 class="h3 text-danger">Error</h2>';
                echo '  <p>Faltan datos en el formulario. Serás redirigido al inicio...</p>';
                echo '</section>';
            }
            ?>
            
        </article>
    </section>
</main>

<?php 
require("pie.php"); 
?>
    