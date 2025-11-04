<?php
$productos = [
    [
        "id" => 1,
        "nombre" => "Camiseta deportiva",
        "descripcion" => "Camiseta ligera y transpirable, ideal para entrenamientos.",
        "precio" => 25.99,
        "imagen" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTDhk0HvGEtFXPJ4KkFBHv97XsK9V3v-f58cQ&s"
    ],
    [
        "id" => 2,
        "nombre" => "Zapatillas running",
        "descripcion" => "Zapatillas cómodas con buena amortiguación para correr.",
        "precio" => 59.99,
        "imagen" => "https://tienda.elchecf.es/wp-content/uploads/2022/07/DH4071-001-PHCFH001.jpg"
    ],
    [
        "id" => 3,
        "nombre" => "Gorra deportiva",
        "descripcion" => "Gorra ajustable que protege del sol durante el entrenamiento.",
        "precio" => 15.50,
        "imagen" => "https://assets.adidas.com/images/w_1880,f_auto,q_auto/8a248908d587403a9ad8af0100fc3378_9366/HT4815_01_standard.jpg"
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Deportiva</title>
    <link rel="stylesheet" href="css/deportivo.css">
</head>
<body>

    <h1>🛍️ Tienda Deportiva</h1>

    <div class="productos">
        <?php foreach ($productos as $producto): ?>
            <div class="producto">
                <img src="<?= $producto['imagen'] ?>" alt="<?= $producto['nombre'] ?>">
                <h3><?= $producto['nombre'] ?></h3>
                <p><?= $producto['descripcion'] ?></p>
                <div class="precio">$<?= number_format($producto['precio'], 2) ?></div>
                <button onclick="agregarAlCarrito('<?= $producto['nombre'] ?>', <?= $producto['precio'] ?>)">Agregar al carrito</button>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="carrito">
        <h2>🛒 Carrito de Compras</h2>
        <ul id="lista-carrito"></ul>
        <p><strong>Total:</strong> $<span id="total">0.00</span></p>
    </div>
    <script src="script/carrito.js"></script>
</body>
</html>
