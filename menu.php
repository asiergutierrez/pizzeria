<nav>
    <ul>
        <li><a href="./index.php">Index</a></li>
        <li><a href="./login.php">Login</a></li>
        <li><a href="./logout.php">Logout</a></li>
        <?php
        if ($_SESSION['rol'] = 'admin') {
        ?>
        <li><a href="./adminPizzas.php">Admin Pizzas</a></li>
        <?php
        }
        ?>
    </ul>
</nav>