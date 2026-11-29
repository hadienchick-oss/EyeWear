    <!-- =================================================================
         MODAL C: POPUP THANH TOÁN (COD DUYỆT LUÔN + QR TECHCOMBANK CHỜ DUYỆT)
         ================================================================= -->
    <div id="checkoutModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 660px;">
            <div class="modal-header">
                <div>
                    <h3>Thanh Toán Đơn Hàng - Việt MAC</h3>
                    <p style="font-size:12.5px; color:#64748b;">Hoàn tất thông tin nhận hàng và hình thức thanh toán</p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" onclick="cancelCheckoutModal()">✕</button>
            </div>

            <div class="countdown-pill">
                <span>⏳ Hệ thống đang tạm khóa tồn kho giữ hàng cho bạn:</span>
                <span id="checkoutTimerDisplay">15:00</span>
            </div>

            <form action="xuly/donhang_action.php" method="POST">
                <input type="hidden" name="action" value="checkout">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Họ tên người nhận hàng *</label>
                        <input type="text" name="tenNN" required value="<?= htmlspecialchars($hoSoHienTai['hoTen'] ?? '') ?>" placeholder="Nhập họ tên người nhận">
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại nhận hàng *</label>
                        <input type="text" name="soDienThoai" required value="<?= htmlspecialchars($hoSoHienTai['soDienThoai'] ?? '') ?>" placeholder="Nhập SĐT liên hệ">
                    </div>
                    <div class="form-group full">
                        <label>Địa chỉ giao hàng tận nơi *</label>
                        <input type="text" name="diaChi" required value="<?= htmlspecialchars($hoSoHienTai['diaChi'] ?? '') ?>" placeholder="Số nhà, Đường, Phường/Xã, Quận/Huyện, Tỉnh/TP">
                    </div>
                </div>

                <!-- Chọn Voucher đã lưu hoặc nhập mã Voucher -->
                <div style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:10px; padding:12px; margin-bottom:14px;">
                    <label style="font-size:13px; font-weight:700; display:block; margin-bottom:6px;">🎟️ Chọn Voucher đã lưu hoặc nhập mã:</label>
                    
                    <?php if (!empty($savedVoucherCodes)): ?>
                        <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:8px;">
                            <span style="font-size:12px; color:#64748b; align-self:center;">Voucher trong ví của bạn:</span>
                            <?php foreach ($savedVoucherCodes as $svCode): ?>
                                <button type="button" class="btn btn-outline btn-sm" onclick="selectSavedVoucherInCheckout('<?= htmlspecialchars($svCode) ?>')">
                                    Dùng mã: <strong><?= htmlspecialchars($svCode) ?></strong>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div style="display:flex; gap:8px;">
                        <input type="text" id="checkoutVoucherInput" name="voucherCode" placeholder="Nhập hoặc chọn mã Voucher..." style="flex:1; padding:8px 10px; border:1px solid #cbd5e1; border-radius:6px; text-transform:uppercase;">
                        <button type="button" class="btn btn-dark btn-sm" onclick="applyVoucherInCheckout()">Áp dụng</button>
                    </div>
                    <p id="checkoutVoucherMsg" style="font-size:12px; margin-top:5px;"></p>
                </div>

                <!-- Chọn 1 trong 2 phương thức thanh toán -->
                <div class="form-group">
                    <label>Chọn phương thức thanh toán *</label>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
                        <label class="option-box" style="margin-bottom:0; justify-content:flex-start; gap:8px;">
                            <input type="radio" name="phuongThuc" value="Chuyển khoản QR" checked onchange="togglePaymentMethodUI()" style="width:auto;">
                            <div>
                                <strong>Chuyển khoản QR Techcombank</strong>
                                <p style="font-size:11.5px; color:#64748b;">Quét mã VietQR &amp; chờ xác nhận</p>
                            </div>
                        </label>
                        <label class="option-box" style="margin-bottom:0; justify-content:flex-start; gap:8px;">
                            <input type="radio" name="phuongThuc" value="COD" onchange="togglePaymentMethodUI()" style="width:auto;">
                            <div>
                                <strong>Thanh toán khi nhận hàng (COD)</strong>
                                <p style="font-size:11.5px; color:#64748b;">Duyệt đơn tự động không cần chờ</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Khung hiển thị mã QR Techcombank -->
                <div id="qrTechcombankBox" class="qr-payment-box">
                    <p style="font-size:13.5px; font-weight:700; color:#92400e;">
                        Quét mã VietQR dưới đây để chuyển khoản số tiền: <span id="qrTransferAmount" style="font-size:16px; color:#dc2626;">0 đ</span>
                    </p>
                    <img src="images/qr_techcombank.jpg" alt="QR Techcombank LY VAN HAI">
                    <p style="font-size:12.5px; color:#78350f;">
                        Chủ TK: <strong>LY VAN HAI</strong> — STK: <strong>6030 3637 38</strong> (Techcombank)<br>
                        Sau khi chuyển khoản xong, bấm nút bên dưới để hệ thống gửi thông báo cho Nhân viên/Admin xác nhận thanh toán.
                    </p>
                </div>

                <!-- Tổng kết thanh toán -->
                <div style="background:#f8fafc; padding:12px 14px; border-radius:8px; margin:14px 0; font-size:13.5px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                        <span>Tạm tính:</span> <strong id="checkoutSubTotal">0 đ</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px; color:#065f46;">
                        <span>Giảm giá Voucher:</span> <strong id="checkoutDiscountTotal">-0 đ</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:17px; border-top:1px solid #e2e8f0; padding-top:6px;">
                        <strong>Tổng thanh toán:</strong> <strong id="checkoutFinalTotal" style="color:#0f172a;">0 đ</strong>
                    </div>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="button" class="btn btn-outline" style="flex:1;" onclick="cancelCheckoutModal()">Hủy &amp; Nhả Giữ Hàng</button>
                    <button type="submit" id="btnSubmitCheckout" class="btn btn-dark" style="flex:2;">Tôi Đã Chuyển Khoản - Chờ Xác Nhận</button>
                </div>
            </form>
        </div>
    </div>

    <!-- =================================================================
         MODAL C2: POPUP MỜI KHÁCH VÃNG LAI TẠO TÀI KHOẢN THEO DÕI KIỆN HÀNG
         (Tự động mở sau khi khách vãng lai đặt hàng xong, điền sẵn Tên, SĐT, Địa chỉ)
         ================================================================= -->
    <?php if ($guestJustOrdered): ?>
    <div id="guestConvertAccountModal" class="modal-overlay open">
        <div class="modal-box" style="max-width: 540px;">
            <div class="modal-header">
                <div>
                    <h3>🎉 Đặt Hàng Thành Công (#<?= htmlspecialchars($guestJustOrdered['maDonHang']) ?>)</h3>
                    <p style="font-size:12.5px; color:#065f46; font-weight:600;">Tạo tài khoản thành viên ngay để theo dõi kiện hàng &amp; nhận ưu đãi!</p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('guestConvertAccountModal')">✕</button>
            </div>
            <p style="font-size:13px; color:#475569; margin-bottom:14px;">
                Hệ thống đã điền sẵn <strong>Tên, Số điện thoại và Địa chỉ</strong> từ đơn hàng bạn vừa đặt. Chỉ cần bổ sung Email và Mật khẩu để liên kết đơn hàng này vào tài khoản của bạn:
            </p>
            <form action="xuly/auth_action.php" method="POST" autocomplete="off">
                <input type="hidden" name="action" value="register">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Họ và tên *</label>
                        <input type="text" name="hoTen" autocomplete="off" required value="<?= htmlspecialchars($guestJustOrdered['tenNN']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại *</label>
                        <input type="text" name="soDienThoai" autocomplete="off" required value="<?= htmlspecialchars($guestJustOrdered['soDienThoai']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Email đăng nhập *</label>
                        <input type="email" name="email" autocomplete="new-email" readonly onfocus="this.removeAttribute('readonly');" required placeholder="Nhập email mới của bạn">
                    </div>
                    <div class="form-group">
                        <label>Tạo mật khẩu *</label>
                        <input type="password" name="matKhau" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');" required placeholder="Tạo mật khẩu mới">
                    </div>
                    <div class="form-group full">
                        <label>Địa chỉ nhận hàng *</label>
                        <input type="text" name="diaChi" required value="<?= htmlspecialchars($guestJustOrdered['diaChi']) ?>">
                    </div>
                </div>
                <div style="display:flex; gap:10px; margin-top:6px;">
                    <button type="button" class="btn btn-outline" style="flex:1;" onclick="closeModal('guestConvertAccountModal')">Để sau</button>
                    <button type="submit" class="btn btn-dark" style="flex:2;">Tạo Tài Khoản &amp; Theo Dõi Đơn</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
