<nav>
    <ul>
        <li><a href="./index.php">Index</a></li>
        <?php
        if (!isset($_SESSION["rol"])) {
        ?>
        <li><a href="./login.php">Login</a></li>
        <?php
        }
        if (isset($_SESSION["rol"])) {
        ?>
        <li><a href="./logout.php">Logout</a></li>
        <?php
        }
        if (isset($_SESSION["rol"]) && $_SESSION["rol"] =="admin") {
        ?>
        <li><a href="./adminPizzas.php">Admin Pizzas</a></li>
        <?php
        }
        ?>
    </ul>
</nav>