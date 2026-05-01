<!--FOOTER-->
<footer class="site-footer">
    <div class="container footer-grid">

        <!-- Brand -->
        <div class="footer-brand">

            <div class="brand-top">
                <img src="assets/images/logo.png" alt="TastyGo Logo" class="footer-brand-logo">
                <div class="footer-logo">TastyGo</div>
            </div>

            <p class="footer-desc">
                TastyGo is your trusted online food destination offering delicious meals,
                fast delivery, and a smooth ordering experience anytime you crave your
                favorite dishes.
            </p>

        </div>

        <!-- Quick Links -->
        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="<?= BASE_URL ?>/index.php">Home</a></li>
                <li><a href="<?= BASE_URL ?>/products.php">Menu</a></li>
                <li><a href="<?= BASE_URL ?>/cart.php">Cart</a></li>
                <li><a href="<?= BASE_URL ?>/profile.php">My Orders</a></li>
            </ul>
        </div>

        <!-- Categories -->
        <div class="footer-links">
            <h4>Categories</h4>
            <ul>
                <li><a href="<?= BASE_URL ?>/products.php?cat=burgers">Burgers</a></li>
                <li><a href="<?= BASE_URL ?>/products.php?cat=pizza">Pizza</a></li>
                <li><a href="<?= BASE_URL ?>/products.php?cat=desserts">Desserts</a></li>
                <li><a href="<?= BASE_URL ?>/products.php?cat=juice">Juice</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-contact">
            <h4>Contact</h4>
            <p>📍 Tunisia</p>
            <p>📞 +216 20 202 020</p>
            <p>✉️ support@tastygo.com</p>
            <p>🕐 Open Daily 10:00-23:00</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> TastyGo. All rights reserved.</p>
    </div>
</footer>

<div id="toast" class="toast hidden"></div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>