    <script>
        window.PRODUCTS_MAP = <?= json_encode($productsMap, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
        window.CURRENT_MA_KH = <?= json_encode($maKhachHienTai) ?>;
        window.ALL_ADMIN_ORDERS = <?= json_encode($dsDonHangQuanTri, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    </script>
    <script src="js/main.js"></script>
</body>
</html>
