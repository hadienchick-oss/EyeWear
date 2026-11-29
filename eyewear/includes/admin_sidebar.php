        </main>

        <!-- =================================================================
             THANH QUẢN TRỊ HỆ THỐNG HIỆN MẶC ĐỊNH BÊN PHẢI
             ================================================================= -->
        <?php if (isStaffOrAdmin()): ?>
        <aside class="admin-right-sidebar" id="adminRightSidebar">
            <div class="sidebar-header">
                <div>
                    <div class="sidebar-title">⚙️ Quản Trị Hệ Thống</div>
                    <div class="sidebar-subtitle"><?= isAdmin() ? 'Tài khoản Quản Trị Viên (Admin)' : 'Tài khoản Nhân Viên' ?></div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <button type="button" class="sidebar-nav-item <?= $activeTab === 'admin-product' ? 'active' : '' ?>" 
                        onclick="switchTab('admin-product', this)">
                    <span>📦 Quản Lý Sản Phẩm</span>
                </button>
                <button type="button" class="sidebar-nav-item <?= $activeTab === 'admin-brand' ? 'active' : '' ?>" 
                        onclick="switchTab('admin-brand', this)">
                    <span>🏷️ Quản Lý Thương Hiệu</span>
                </button>
                <button type="button" class="sidebar-nav-item <?= $activeTab === 'admin-orders' ? 'active' : '' ?>" 
                        onclick="switchTab('admin-orders', this)">
                    <span>📋 Quản Lý Đơn Hàng</span>
                    <span class="notif-group">
                        <?php if ($tbQuanTri['donDangMaiGiao'] > 0): ?>
                            <span class="notif-dot-orange" title="Có đơn đang mài lắp hoặc đang giao hàng"></span>
                        <?php endif; ?>
                        <?php if ($tbQuanTri['donMoiCanXuLy'] > 0): ?>
                            <span class="notif-dot" title="Đơn mới cần xử lý cắt tròng / duyệt đơn"><?= $tbQuanTri['donMoiCanXuLy'] ?></span>
                        <?php endif; ?>
                    </span>
                </button>
                <button type="button" class="sidebar-nav-item <?= $activeTab === 'admin-pos' ? 'active' : '' ?>" 
                        onclick="switchTab('admin-pos', this)">
                    <span>🧾 Tạo Đơn Tại Quầy (POS)</span>
                </button>
                <button type="button" class="sidebar-nav-item <?= $activeTab === 'admin-complaints' ? 'active' : '' ?>" 
                        onclick="switchTab('admin-complaints', this)">
                    <span>💬 Quản Lý Khiếu Nại</span>
                    <?php if ($tbQuanTri['choKhieuNai'] > 0): ?>
                        <span class="notif-dot"><?= $tbQuanTri['choKhieuNai'] ?></span>
                    <?php endif; ?>
                </button>
                <button type="button" class="sidebar-nav-item <?= $activeTab === 'admin-voucher' ? 'active' : '' ?>" 
                        onclick="switchTab('admin-voucher', this)">
                    <span>🎟️ Quản Lý Voucher</span>
                </button>

                <?php if (isAdmin()): ?>
                    <div class="sidebar-divider"></div>
                    <div class="sidebar-group-label">Phân Quyền Admin</div>
                    <button type="button" class="sidebar-nav-item <?= $activeTab === 'admin-customer' ? 'active' : '' ?>" 
                            onclick="switchTab('admin-customer', this)">
                        <span>👥 Quản Lý Khách Hàng</span>
                    </button>
                    <button type="button" class="sidebar-nav-item <?= $activeTab === 'admin-staff' ? 'active' : '' ?>" 
                            onclick="switchTab('admin-staff', this)">
                        <span>🧑‍💼 Quản Lý Nhân Viên</span>
                    </button>
                <?php endif; ?>
            </nav>
        </aside>
        <?php endif; ?>
    </div>
