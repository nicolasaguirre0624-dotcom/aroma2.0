<?php
/*

// ============================================================================
// PARTE 1 - ESTRUCTURAS DE CONTROL Y LÓGICA COGNITIVA
// ============================================================================*/

echo "<h3 style='color:blue;'>PARTE 1 - ESTRUCTURAS DE CONTROL Y LÓGICA COGNITIVA</h3>";

/* EJERCICIO 1 */
echo "<strong>Ejercicio 1</strong><br>";
$edad = 18;

if($edad >= 18){
    echo "Es mayor de edad<br><br>";
}else{
    echo "Es menor de edad<br><br>";
}


/* EJERCICIO 2 */
echo "<strong>Ejercicio 2</strong><br>";
$usuario = "admin";
$clave = "1234";
 
if($usuario == "admin" && $clave == "1234"){
    echo "Acceso permitido<br><br>";
}else{
    echo "Acceso denegado<br><br>";
}


/* EJERCICIO 3 */
echo "<strong>Ejercicio 3</strong><br>";
$encendido = true;

if($encendido){
    echo "El sistema está encendido<br><br>";
}else{
    echo "El sistema está apagado<br><br>";
}


/* EJERCICIO 4 */
echo "<strong>Ejercicio 4</strong><br>";
$nombreCarlos = "Carlos";
$edadCarlos = 20;

var_dump($nombreCarlos);
echo "<br>";
var_dump($edadCarlos);
echo "<br><br>";


/* EJERCICIO 5 */
echo "<strong>Ejercicio 5</strong><br>";
$numero1 = 10;
$numero2 = "10";

if($numero1 == $numero2){
    echo "Los números son iguales<br><br>";
}else{
    echo "Los números son diferentes<br><br>";
}


/* EJERCICIO 6 */
echo "<strong>Ejercicio 6</strong><br>";
$numero1 = 10;
$numero2 = "10";

if($numero1 === $numero2){
    echo "Son identicos<br><br>";
}else{
    echo "No son identicos<br><br>";
}


/* EJERCICIO 7 */
echo "<strong>Ejercicio 7</strong><br>";
$notaMinima = 60;
$notaObtenida = 55;

if ($notaObtenida >= $notaMinima) {
    echo "Aprobado<br><br>";
} else {
    echo "Reprobado<br><br>";
}


/* EJERCICIO 8 */
echo "<strong>Ejercicio 8</strong><br>";
$stockProducto = 5;

if ($stockProducto > 0) {
    echo "Disponible en tienda<br><br>";
} else {
    echo "Agotado temporalmente<br><br>";
}
//========================================================

echo "<h3 style='color:blue;'>Estructuras de control</h3>";

//1. Estructura condicional if y else//
echo "<h2>1. Estructura condicional if y else</h2>";
echo "<br>";

$edad = 18;

if($edad >= 18){
    echo "Es mayor de edad";
}else{
     echo "Es menor de edad";
}
echo "<br>";
echo "<br>";



//2. Operadores lógicos (&&, ||, !)//
echo "<h2>2. Operadores lógicos (&&, ||, !)</h2>";
echo "<br>";

$usuario = "admin";
$clave = "1234";
 
if($usuario == "admin" && $clave == "1234"){
   echo "Acceso permitido";
}else{
   echo "Acceso denegado";
}
echo "<br>";
echo "<br>";



//3. Valores booleanos (true y false)//
echo "<h2>3. Valores booleanos (true y false)</h2>";
echo "<br>";

$encendido = true;

if($encendido){
   echo "El sistema está encendido";
}else{
   echo "El sistema está apagado";
}
echo "<br>";
echo "<br>";



//4. Uso de var_dump()//
echo "<h2>4. Uso de var_dump()</h2>";
echo "<br>";

$nombre = "Carlos";
$edad = 20;

var_dump($nombre);
var_dump($edad);

echo "<br>";
echo "<br>";



//5. Comparación simple (==)//
echo "<h2>5. Comparación simple (==)</h2>";
echo "<br>";

$numero1 = 10;
$numero2 = "10";

if($numero1 == $numero2){
   echo "Los números son iguales";
}else{
   echo "Los números son diferentes";
}
echo "<br>";
echo "<br>";



//6. Comparación estricta (===)//
echo "<h2>6. Comparación estricta (===)</h2>";
echo "<br>";

$numero1 = 10;
$numero2 = "10";

if($numero1 === $numero2){
   echo "Son identicos";
}else{
   echo "No son identicos";
}


// ============================================================================
// PARTE 3 - INTRODUCCIÓN BÁSICA A PHP
// ============================================================================
echo "<h3 style='color:blue;'>PARTE 3 - INTRODUCCIÓN BÁSICA A PHP</h3>";

/* EJERCICIO 9 */
echo "<strong>Ejercicio 9</strong><br>";
$nombre = "Erick Nicolas Aguirre Beltran";
$edad = 20;
$ciudad = "Puerto Salgar";

echo "Nombre: " . $nombre . "<br>";
echo "Edad: " . $edad . " años<br>";
echo "Ciudad: " . $ciudad . "<br><br>";


/* EJERCICIO 10 */
echo "<strong>Ejercicio 10</strong><br>";
$itemProducto = "Perfume Elegance 100ml";
$itemPrecio = 150000;
$itemCantidad = 15;

echo "Producto: " . $itemProducto . "<br>";
echo "Precio: $" . $itemPrecio . "<br>";
echo "Cantidad: " . $itemCantidad . "<br><br>";


/* EJERCICIO 11 */
echo "<strong>Ejercicio 11</strong><br>";
$estudiante = "Nicolas Aguirre";
$programa = "Análisis y Desarrollo de Software (ADSO)";
$ficha = "3230905";

echo "Estudiante: " . $estudiante . "<br>";
echo "Programa de formación: " . $programa . "<br>";
echo "Ficha: " . $ficha . "<br><br>";


/* EJERCICIO 12 */
echo "<strong>Ejercicio 12</strong><br>";
$usuario = "nicolas_ab17";
$correo = "nicolas@correo.com";
$telefono = "3119876543";

echo "Usuario: " . $usuario . "<br>";
echo "Correo electrónico: " . $correo . "<br>";
echo "Teléfono: " . $telefono . "<br><br>";


// ============================================================================
// PARTE 4 - OPERACIONES BÁSICAS EN PHP
// ============================================================================
echo "<h3 style='color:blue;'>PARTE 4 - OPERACIONES BÁSICAS EN PHP</h3>";

/* EJERCICIO 13 */
echo "<strong>Ejercicio 13</strong><br>";
$numSuma1 = 10;
$numSuma2 = 5;
$suma = $numSuma1 + $numSuma2;

echo "Resultado de la suma: " . $suma . "<br><br>";


/* EJERCICIO 14 */
echo "<strong>Ejercicio 14</strong><br>";
$notaA = 85;
$notaB = 90;
$notaC = 78;
$promedioNotas = ($notaA + $notaB + $notaC) / 3;

echo "El promedio es: " . round($promedioNotas, 1) . "<br><br>";


/* EJERCICIO 15 */
echo "<strong>Ejercicio 15</strong><br>";
$precioProductoUnitario = 45000;
$cantidadComprada = 3;
$valorTotalCompra = $precioProductoUnitario * $cantidadComprada;

echo "Valor total: $" . $valorTotalCompra . "<br><br>";


/* EJERCICIO 16 */
echo "<strong>Ejercicio 16</strong><br>";
$valorCompraBase = 120000;
$ivaCalculado = $valorCompraBase * 0.19;
$totalFinalCompra = $valorCompraBase + $ivaCalculado;

echo "Subtotal: $" . $valorCompraBase . "<br>";
echo "IVA: $" . $ivaCalculado . "<br>";
echo "Total final: $" . $totalFinalCompra . "<br><br>";


// ============================================================================
// PARTE 5 - VALIDACIONES BÁSICAS EN PHP
// ============================================================================
echo "<h3 style='color:blue;'>PARTE 5 - VALIDACIONES BÁSICAS EN PHP</h3>";

/* EJERCICIO 17 */
echo "<strong>Ejercicio 17</strong><br>";
$nota = 3.5;

if ($nota >= 3.0) {
    echo "Resultado: Aprobó<br><br>";
} else {
    echo "Resultado: Reprobó<br><br>";
}


/* EJERCICIO 18 */
echo "<strong>Ejercicio 18</strong><br>";
$edad_usuario = 17;

if ($edad_usuario >= 18) {
    echo "Edad: " . $edad_usuario . " años.<br>";
    echo "Resultado: El usuario es mayor de edad.<br><br>";
} else {
    echo "Edad: " . $edad_usuario . " años.<br>";
    echo "Resultado: El usuario es menor de edad.<br><br>";
}


/* EJERCICIO 19 */
echo "<strong>Ejercicio 19</strong><br>";
$valorCompra = 250000;

if ($valorCompra > 200000) {
    $descuento = $valorCompra * 0.10;
    $total = $valorCompra - $descuento;
    echo "¡Tienes un descuento! Total a pagar: $" . $total . "<br><br>";
} else {
    echo "Total a pagar: $" . $valorCompra . "<br><br>";
}


/* EJERCICIO 20 */
echo "<strong>Ejercicio 20</strong><br>";
$cantidadDisponible = 0;

if ($cantidadDisponible > 0) {
    echo "Estado: Producto disponible (" . $cantidadDisponible . " unidades)<br><br>";
} else {
    echo "Estado: Producto agotado<br><br>";
}
?>