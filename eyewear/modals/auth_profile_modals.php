    <!-- =================================================================
         MODAL E: SỬA THÔNG TIN CÁ NHÂN (KHI BẤM VÀO TÊN TRÊN MENU)
         ================================================================= -->
    <?php if (isLogged() && $hoSoHienTai): ?>
    <div id="profileModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 540px;">
            <div class="modal-header">
                <h3>Sửa Thông Tin Cá Nhân</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('profileModal')">✕</button>
            </div>
            <form action="xuly/auth_action.php" method="POST">
                <input type="hidden" name="action" value="update_profile">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Họ và tên *</label>
                        <input type="text" name="hoTen" required value="<?= htmlspecialchars($hoSoHienTai['hoTen']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Email đăng nhập *</label>
                        <input type="email" name="email" required value="<?= htmlspecialchars($hoSoHienTai['email']) ?>">
                    </div>
                    <?php if (!empty($hoSoHienTai['maKhachHang'])): ?>
                    <div class="form-group">
                        <label>Số điện thoại *</label>
                        <input type="text" name="soDienThoai" required value="<?= htmlspecialchars($hoSoHienTai['soDienThoai'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Giới tính</label>
                        <select name="gioiTinh">
                            <option value="Nam" <?= ($hoSoHienTai['gioiTinh'] ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
                            <option value="Nữ" <?= ($hoSoHienTai['gioiTinh'] ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                            <option value="Khác" <?= ($hoSoHienTai['gioiTinh'] ?? '') === 'Khác' ? 'selected' : '' ?>>Khác</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ngày sinh</label>
                        <input type="date" name="ngaySinh" value="<?= !empty($hoSoHienTai['ngaySinh']) ? substr($hoSoHienTai['ngaySinh'], 0, 10) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu mới (để trống nếu không đổi)</label>
                        <input type="password" name="matKhauMoi" placeholder="Nhập mật khẩu mới...">
                    </div>
                    <div class="form-group full">
                        <label>Địa chỉ giao hàng mặc định</label>
                        <input type="text" name="diaChi" value="<?= htmlspecialchars($hoSoHienTai['diaChi'] ?? '') ?>">
                    </div>
                    <?php else: ?>
                    <div class="form-group full">
                        <label>Mật khẩu mới (để trống nếu không đổi)</label>
                        <input type="password" name="matKhauMoi" placeholder="Nhập mật khẩu mới...">
                    </div>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-dark" style="width:100%; margin-top:6px;">Lưu Thay Đổi</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- =================================================================
         MODAL G: ĐĂNG NHẬP & ĐĂNG KÝ
         ================================================================= -->
    <div id="loginModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 410px;">
            <div class="modal-header">
                <h3>Đăng Nhập Việt MAC</h3>
                <button type="button" class="btn btn-outline btn-sm" tabindex="-1" onclick="closeModal('loginModal')">✕</button>
            </div>
            <form action="xuly/auth_action.php" method="POST" autocomplete="on">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label for="loginEmail">Email đăng nhập</label>
                    <input type="email" id="loginEmail" name="email" tabindex="1" placeholder="Nhập địa chỉ email của bạn" autocomplete="email" required>
                    <small id="emailSuggestHint" style="display:none; color:#0f172a; font-size:12px; margin-top:5px;"></small>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Mật khẩu</label>
                    <input type="password" id="loginPassword" name="matKhau" tabindex="2" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                </div>
                <button type="submit" tabindex="3" class="btn btn-dark" style="width:100%; margin-top:4px;">Đăng Nhập</button>
                <div class="auth-switch-text">
                    Chưa có tài khoản thành viên? <a onclick="switchAuthModal('loginModal', 'registerModal')">Đăng ký ngay</a>
                </div>
            </form>
        </div>
    </div>

    <div id="registerModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 550px;">
            <div class="modal-header">
                <div>
                    <h3>Đăng Ký Thành Viên Việt MAC</h3>
                    <p style="font-size:12px; color:#64748b;">Lưu trữ thông tin giao hàng, đơn kính thuốc &amp; nhận ưu đãi Voucher</p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('registerModal')">✕</button>
            </div>
            <form action="xuly/auth_action.php" method="POST" autocomplete="off">
                <input type="hidden" name="action" value="register">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Họ và tên *</label>
                        <input type="text" name="hoTen" autocomplete="off" required placeholder="VD: Nguyễn Văn A">
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại liên lạc *</label>
                        <input type="text" name="soDienThoai" autocomplete="off" required placeholder="VD: 0901234567">
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ Email *</label>
                        <input type="email" name="email" autocomplete="new-email" readonly onfocus="this.removeAttribute('readonly');" required placeholder="khachhang@gmail.com">
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu *</label>
                        <input type="password" name="matKhau" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');" required placeholder="Nhập mật khẩu">
                    </div>
                    <div class="form-group">
                        <label>Giới tính</label>
                        <select name="gioiTinh">
                            <option value="Nam">Nam</option>
                            <option value="Nữ">Nữ</option>
                            <option value="Khác">Khác</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ngày sinh</label>
                        <input type="date" name="ngaySinh">
                    </div>
                    <div class="form-group full">
                        <label>Địa chỉ giao hàng mặc định *</label>
                        <input type="text" name="diaChi" required placeholder="Số nhà, Đường, Phường/Xã, Quận/Huyện, Tỉnh/TP">
                    </div>
                </div>
                <button type="submit" class="btn btn-dark" style="width:100%; margin-top:6px;">Đăng Ký Tài Khoản</button>
                <div class="auth-switch-text">
                    Đã có tài khoản? <a onclick="switchAuthModal('registerModal', 'loginModal')">Đăng nhập ngay</a>
                </div>
            </form>
        </div>
    </div>
