<!DOCTYPE html>
<html>
<head>
    <title>Calculadora</title>
</head>
<body>
    <h2>Calculadora</h2>
    
    <?php
    if ($_POST) {
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $op = $_POST['op'];
        
        echo "Resultado: ";
        
        if ($op == "suma") {
            echo $n1 + $n2;
        }
        
        if ($op == "resta") {
            echo $n1 - $n2;
        }
        
        if ($op == "multiplicacion") {
            echo $n1 * $n2;
        }
        
        if ($op == "division") {
            if ($n2 == 0) {
                echo "No se puede dividir entre 0";
            } else {
                echo $n1 / $n2;
            }
        }
        
        echo "<br><br>";
    }
    ?>
    
    <form method="post">
        Número 1: <input type="number" name="n1" required><br><br>
        Número 2: <input type="number" name="n2" required><br><br>
        
        <input type="radio" name="op" value="suma" required> Sumar<br>
        <input type="radio" name="op" value="resta"> Restar<br>
        <input type="radio" name="op" value="multiplicacion"> Multiplicar<br>
        <input type="radio" name="op" value="division"> Dividir<br><br>
        
        <input type="submit" value="Calcular">
    </form>
    
    <br>
    <a href="">Limpiar</a>
</body>
</html>