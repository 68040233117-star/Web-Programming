<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
        <h1>Hello World!</h1>
        <p>This is Elon musk</p>
        <?php
            echo "<p>Totay : ". date("d/m/y"). "</p>";

            $productName = 'Isacc';
            $productPrice = 500;
            echo "<p>Product name : $productName</p>";
            echo "<p>Product Price : $productPrice Baht</p>";

            $name = 'Mouse';
            echo '$name';
            echo '<br>';
            echo "Monster $name Evit Secret";
            echo '<br>';
            echo 'Product : ' . $name;

            echo '<p>';
            $value = 100;
            var_dump($value);
            echo '<br>';
            $value = 99.50;
            var_dump($value);
            echo '<br>';
            $value = 'PHP';
            var_dump($value);
            echo gettype($value);

            echo '<p>';
            var_dump(5 == '5');
            var_dump(5 === '5');

            echo '<p>';
            $products = ['Keyboard', 'Mouse'];

            $products[] = 'Monitor';
            $products[1] = 'Wireless Mouse';

            echo '<pre>';
            print_r($products);
            echo '</pre>';

            echo '<p>';
            showTitle("Hello Welcome");
            showTitle("Today have a Promotion");
            showTitle("Sale products");
            echo showTitle2("News");
            echo showTitle2("Contract");
            echo showTitle2(250);
            
            function showTitle(String $title){
                echo "<h1>$title</h1>";
            }

            function showTitle2(String $title): String{
                return "<h1>$title</h1>";
            }
            
            echo "<hr>";
            echo "<p> Fahrenheit : " . ongsaCelcius(0) . "F</p>";
            echo "<hr>";
            echo "<p> Celcius : " . ongsaFahrenheit(0) . "C</p>";

            function ongsaCelcius(float $celcius): float {
                return ($celcius * 9/5) + 32;
            }

            function ongsaFahrenheit(float $fahrenheit): float {
                return ($fahrenheit - 32) * 5/9;
            }
        ?>
    </center>
</body>
</html>