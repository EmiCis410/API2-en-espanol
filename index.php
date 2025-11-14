<?php
header('Content-Type: application/json; charset=utf-8');

// URL del servicio externo
$apiUrl = "https://dummyjson.com/products";

// Inicializa cURL
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// Si hay error
if ($error) {
    echo json_encode([
        "éxito" => false,
        "mensaje" => "Error al conectar con la API externa",
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($response, true);

// DummyJSON usa "products"
$products = isset($data['products']) ? $data['products'] : $data;

/* ---------------------------------------------------------
     TABLA DE TRADUCCIÓN
--------------------------------------------------------- */
$traduccionesCategorias = [
    "smartphones" => "teléfonos inteligentes",
    "laptops" => "computadoras portátiles",
    "fragrances" => "fragancias",
    "skincare" => "cuidado de la piel",
    "groceries" => "comestibles",
    "home-decoration" => "decoración del hogar",
    "automotive" => "automotriz",
    "motorcycle" => "motocicletas",
    "lighting" => "iluminación"
];

/* ---------------------------------------------------------
     FUNCIÓN PARA LIMPIAR Y TRADUCIR
--------------------------------------------------------- */
$filtrados = array_map(function ($producto) use ($traduccionesCategorias) {

    // Traducción de categoría
    $categoria = $producto["category"] ?? null;
    if (isset($traduccionesCategorias[$categoria])) {
        $categoria = $traduccionesCategorias[$categoria];
    }

    return [
        "id"            => $producto["id"] ?? null,
        "título"        => $producto["title"] ?? null,
        "descripción"   => $producto["description"] ?? null,
        "categoría"     => $categoria,
        "precio"        => $producto["price"] ?? null,
        "stock"         => $producto["stock"] ?? null,
        "código_barras" => $producto["meta"]["barcode"] ?? null,
        "código_qr"     => $producto["meta"]["qrCode"] ?? null,
        "imágenes"      => $producto["images"] ?? []
    ];
}, $products);

/* ---------------------------------------------------------
     RESPUESTA FINAL
--------------------------------------------------------- */
echo json_encode([
    "éxito" => $httpCode === 200,
    "cantidadProductos" => count($filtrados),
    "productos" => $filtrados
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
