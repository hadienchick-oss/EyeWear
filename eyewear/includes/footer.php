    <script>
        window.PRODUCTS_MAP = <?= json_encode($productsMap, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
        window.CURRENT_MA_KH = <?= json_encode($maKhachHienTai) ?>;
        window.ALL_ADMIN_ORDERS = <?= json_encode($dsDonHangQuanTri, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    </script>
    <script src="js/core.js?v=<?= @filemtime('js/core.js') ?: time() ?>"></script>
    <script src="js/shop.js?v=<?= @filemtime('js/shop.js') ?: time() ?>"></script>
    <script src="js/cart_checkout.js?v=<?= @filemtime('js/cart_checkout.js') ?: time() ?>"></script>
    <script src="js/orders_complaints.js?v=<?= @filemtime('js/orders_complaints.js') ?: time() ?>"></script>
    <script src="js/admin.js?v=<?= @filemtime('js/admin.js') ?: time() ?>"></script>
</body>
</html>
