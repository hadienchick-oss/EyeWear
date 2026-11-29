<?php
// =========================================================================
// VIỆT MAC - CỔNG GIAO DIỆN TRUNG TÂM (ĐÃ TÁCH MODULE GỌN GÀNG)
// =========================================================================
require_once 'includes/init.php';
require_once 'includes/header.php';
?>

        <!-- 1. PHÂN HỆ KHÁCH HÀNG -->
        <?php require_once 'views/customer/shop.php'; ?>
        <?php require_once 'views/customer/voucher_wallet.php'; ?>
        <?php require_once 'views/customer/cart.php'; ?>
        <?php require_once 'views/customer/orders.php'; ?>

        <!-- 2. PHÂN HỆ QUẢN TRỊ (NHÂN VIÊN & ADMIN) -->
        <?php if (isStaffOrAdmin()): ?>
            <?php require_once 'views/admin/products.php'; ?>
            <?php require_once 'views/admin/brands.php'; ?>
            <?php require_once 'views/admin/orders.php'; ?>
            <?php require_once 'views/admin/pos.php'; ?>
            <?php require_once 'views/admin/complaints.php'; ?>
            <?php require_once 'views/admin/vouchers.php'; ?>
        <?php endif; ?>

        <!-- 3. QUẢN LÝ KHÁCH HÀNG & NHÂN VIÊN (CHỈ ADMIN VT01) -->
        <?php if (isAdmin()): ?>
            <?php require_once 'views/admin/customers.php'; ?>
            <?php require_once 'views/admin/staff.php'; ?>
        <?php endif; ?>

<?php require_once 'includes/admin_sidebar.php'; ?>

    <!-- 4. CÁC POPUP / MODAL DÙNG CHUNG -->
    <?php require_once 'modals/product_detail_modal.php'; ?>
    <?php require_once 'modals/lens_wizard_modal.php'; ?>
    <?php require_once 'modals/checkout_modals.php'; ?>
    <?php require_once 'modals/order_complaint_modals.php'; ?>
    <?php require_once 'modals/auth_profile_modals.php'; ?>
    <?php require_once 'modals/admin_crud_modals.php'; ?>
    <?php require_once 'modals/cart_edit_modal.php'; ?>

<?php require_once 'includes/footer.php'; ?>
