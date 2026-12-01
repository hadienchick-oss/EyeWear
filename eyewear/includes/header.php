<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Việt MAC - Hệ Thống Cửa Hàng Mắt Kính</title>
    <link rel="stylesheet" href="css/style.css?v=<?= @filemtime('css/style.css') ?: time() ?>">
</head>
<body>

    <!-- =================================================================
         THANH ĐIỀU HƯỚNG GỌN GÀNG + GOM MENU QUẢN TRỊ THÀNH 1 MENU DUY NHẤT
         ================================================================= -->
    <nav class="navbar">
        <div class="navbar-left">
            <button class="menu-toggle" onclick="toggleMobileMenu()" aria-label="Mở menu">☰</button>
            <a href="index.php" class="brand-logo">Việt MAC</a>
        </div>

        <ul class="nav-links">
            <li><a class="<?= $activeTab === 'shop-view' ? 'active' : '' ?>" onclick="switchTab('shop-view', this)">Cửa Hàng</a></li>
            <li><a class="<?= $activeTab === 'voucher-wallet' ? 'active' : '' ?>" onclick="switchTab('voucher-wallet', this)">Kho Voucher</a></li>
            <li><a class="<?= $activeTab === 'customer-orders' ? 'active' : '' ?>" onclick="switchTab('customer-orders', this)">Đơn Hàng &amp; Khiếu Nại</a></li>
        </ul>

        <div class="user-Area">
            <button class="btn btn-outline btn-sm" onclick="switchTab('cart-view')">
                🛒 Giỏ (<strong><?= $cartCount ?></strong>)
            </button>

            <?php if (isLogged()): ?>
                <div class="user-dropdown" id="userDropdown">
                    <button type="button" class="user-trigger" onclick="toggleUserDropdown(event)">
                        <span><?= htmlspecialchars($_SESSION['user']['hoTen']) ?></span>
                        <span style="font-size:11px;">▾</span>
                    </button>
                    <div class="user-dropdown-menu" id="userDropdownMenu">
                        <div class="user-dropdown-header">
                            Vai trò: <span class="role-tag"><?= htmlspecialchars($_SESSION['user']['tenVaiTro']) ?></span>
                        </div>
                        <button type="button" class="user-dropdown-item" onclick="openModal('profileModal')">
                            ✏️ Sửa thông tin cá nhân
                        </button>
                        <a href="xuly/auth_action.php?action=logout" class="user-dropdown-item danger">
                            🚪 Đăng xuất
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <button class="btn btn-outline btn-sm" onclick="openModal('registerModal')">Đăng ký</button>
                <button class="btn btn-dark btn-sm" onclick="openModal('loginModal')">Đăng nhập</button>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container <?= isStaffOrAdmin() ? 'has-right-sidebar' : '' ?>">
        <main class="main-content-area">
        <!-- HIỂN THỊ THÔNG BÁO HỆ THỐNG -->
        <?php if (!empty($_SESSION['msg'])): ?>
            <div class="alert alert-success"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['err'])): ?>
            <div class="alert alert-error"><?= $_SESSION['err']; unset($_SESSION['err']); ?></div>
        <?php endif; ?>

        <!-- THÔNG BÁO VẬN HÀNH: SỐ ĐỎ = ĐƠN MỚI CẦN XỬ LÝ CẮT TRÒNG | CHẤM CAM = ĐƠN ĐANG MÀI LẮP / ĐANG GIAO -->
        <?php if (isStaffOrAdmin() && ($tbQuanTri['donMoiCanXuLy'] > 0 || $tbQuanTri['donDangMaiGiao'] > 0 || $tbQuanTri['choKhieuNai'] > 0)): ?>
            <div class="alert alert-warning-banner">
                <div>
                    🔔 <strong>Thông báo đơn hàng Việt MAC:</strong>
                    <?php if ($tbQuanTri['donMoiCanXuLy'] > 0): ?>
                        Có <span class="notif-dot"><?= $tbQuanTri['donMoiCanXuLy'] ?></span> đơn mới cần xử lý cắt tròng / duyệt đơn.
                    <?php endif; ?>
                    <?php if ($tbQuanTri['donDangMaiGiao'] > 0): ?>
                        <span class="notif-dot-orange" style="margin-left:6px; vertical-align:middle;"></span> Có <strong><?= $tbQuanTri['donDangMaiGiao'] ?></strong> đơn đang mài lắp hoặc đang giao hàng.
                    <?php endif; ?>
                    <?php if ($tbQuanTri['choKhieuNai'] > 0): ?>
                        <span style="margin-left:6px;">| Có <strong><?= $tbQuanTri['choKhieuNai'] ?></strong> khiếu nại mới chờ phản hồi.</span>
                    <?php endif; ?>
                </div>
                <div style="display:flex; gap:8px;">
                    <?php if ($tbQuanTri['donMoiCanXuLy'] > 0 || $tbQuanTri['donDangMaiGiao'] > 0): ?>
                        <button class="btn btn-dark btn-sm" onclick="switchTab('admin-orders')">Xử Lý Đơn Hàng</button>
                    <?php endif; ?>
                    <?php if ($tbQuanTri['choKhieuNai'] > 0): ?>
                        <button class="btn btn-outline btn-sm" onclick="switchTab('admin-complaints')">Xem Khiếu Nại</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
