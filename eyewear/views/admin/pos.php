        <!-- 5.4. TẠO ĐƠN TẠI CỬA HÀNG (POS) - HIỆN DANH SÁCH VOUCHER + TỰ LƯU TÀI KHOẢN KHÁCH MỚI -->
        <section id="admin-pos" class="section-view <?= $activeTab === 'admin-pos' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Tạo Đơn Hàng Tại Cửa Hàng (POS - Việt MAC)</h2>
                    <p style="font-size:13px; color:#64748b;">Tự động lưu tài khoản khách hàng mới, chọn Voucher khuyến mãi và xác nhận Đã thanh toán ngay</p>
                </div>
            </div>

            <div class="card" style="padding:22px;">
                <form action="xuly/donhang_action.php" method="POST">
                    <input type="hidden" name="action" value="create_pos_order">

                    <div class="form-group">
                        <label>1. Đối tượng khách hàng tại quầy:</label>
                        <div style="display:flex; gap:18px; flex-wrap:wrap; margin-top:6px;">
                            <label style="font-weight:600; cursor:pointer;">
                                <input type="radio" name="loaiKhach" value="member" checked onchange="togglePosCustomerType()"> Khách thành viên đã có tài khoản
                            </label>
                            <label style="font-weight:600; cursor:pointer;">
                                <input type="radio" name="loaiKhach" value="walkin" onchange="togglePosCustomerType()"> Khách hàng mới (Tự động lưu tài khoản mới)
                            </label>
                        </div>
                    </div>

                    <div id="posMemberBox" class="form-group">
                        <label>Chọn khách hàng thành viên *</label>
                        <select name="maKhachHang">
                            <option value="">-- Chọn khách hàng theo Tên / Số điện thoại --</option>
                            <?php 
                            $allMembers = layDanhSachKhachHang($conn);
                            foreach ($allMembers as $m): 
                            ?>
                                <option value="<?= $m['maKhachHang'] ?>">
                                    <?= htmlspecialchars($m['hoTen']) ?> — SĐT: <?= htmlspecialchars($m['soDienThoai']) ?> (<?= $m['maKhachHang'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div id="posWalkinBox" class="form-grid" style="display:none; background:#f8fafc; padding:14px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:14px;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Họ tên khách hàng mới *</label>
                            <input type="text" name="tenNN" placeholder="Nhập họ tên khách">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Số điện thoại *</label>
                            <input type="text" name="soDienThoai" placeholder="Nhập SĐT liên hệ">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Email đăng nhập (Tự tạo nếu để trống)</label>
                            <input type="email" name="emailKhachMoi" placeholder="VD: khachmoi@gmail.com">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Giới tính</label>
                            <select name="gioiTinhKhachMoi">
                                <option value="Nam">Nam</option>
                                <option value="Nữ">Nữ</option>
                            </select>
                        </div>
                        <div class="form-group full" style="margin-bottom:0;">
                            <label>Địa chỉ khách hàng</label>
                            <input type="text" name="diaChi" placeholder="Nhập địa chỉ khách hàng (hoặc để trống nếu nhận tại quầy)">
                        </div>
                        <p style="grid-column: span 2; font-size:12px; color:#065f46; margin:0;">
                            * Hệ thống sẽ tự động tạo tài khoản thành viên (Mật khẩu mặc định: <strong>123</strong>) và lưu vào danh sách Khách hàng.
                        </p>
                    </div>

                    <div class="form-group">
                        <label>2. Chọn sản phẩm gọng kính &amp; tròng kính kèm theo:</label>
                        <div id="posItemsContainer">
                            <div class="pos-item-row" style="display:grid; grid-template-columns: 2fr 1.8fr 80px 42px; gap:8px; margin-bottom:8px;">
                                <select name="maSanPham[]" onchange="recalcPosTotal()" required>
                                    <option value="" data-price="0">-- Chọn gọng kính --</option>
                                    <?php foreach ($dsSanPham as $sp): 
                                        $avail = (int)$sp['soLuong'] - (int)$sp['soLuongDat'];
                                        if ($sp['trangThai'] === 'Đang bán' && $avail > 0):
                                    ?>
                                        <option value="<?= $sp['maSanPham'] ?>" data-price="<?= $sp['gia'] ?>">
                                            [<?= $sp['maSanPham'] ?>] <?= htmlspecialchars($sp['tenSanPham']) ?> (Còn <?= $avail ?>) — <?= number_format($sp['gia'], 0, ',', '.') ?> đ
                                        </option>
                                    <?php endif; endforeach; ?>
                                </select>

                                <select name="maTrongKinh[]" onchange="recalcPosTotal()">
                                    <option value="" data-price="0">Chỉ lấy gọng (0 đ)</option>
                                    <?php foreach ($dsTrongKinh as $tk): ?>
                                        <option value="<?= $tk['maTrongKinh'] ?>" data-price="<?= $tk['gia'] ?>">
                                            <?= htmlspecialchars($tk['loai']) ?> CS <?= $tk['chietSuat'] ?> (+<?= number_format($tk['gia'], 0, ',', '.') ?> đ)
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <input type="number" name="soLuong[]" value="1" min="1" onchange="recalcPosTotal()" oninput="recalcPosTotal()">
                                <button type="button" class="btn btn-outline btn-sm" onclick="removePosItemRow(this)">✕</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline btn-sm" onclick="addPosItemRow()">+ Thêm dòng sản phẩm</button>
                    </div>

                    <!-- Nhập Độ Mắt (SPH / CYL / AXIS / PD) tại quầy để lưu vào KETQUADOMAT -->
                    <div class="form-group" style="margin-top:14px;">
                        <label>3. Thông số độ mắt của khách (Lưu vào KETQUADOMAT):</label>
                        <div style="display:flex; gap:18px; flex-wrap:wrap; margin-top:6px; margin-bottom:10px;">
                            <label style="font-weight:500; cursor:pointer;">
                                <input type="radio" name="posCoDoMat" value="no_rx" checked onchange="togglePosRxFields()"> Kính không độ / Không nhập độ
                            </label>
                            <label style="font-weight:600; cursor:pointer; color:#1d4ed8;">
                                <input type="radio" name="posCoDoMat" value="with_rx" onchange="togglePosRxFields()"> Nhập độ mắt cắt tròng (SPH / CYL / AXIS / PD)
                            </label>
                        </div>

                        <div id="posRxFieldsBox" class="form-grid" style="display:none; background:#eff6ff; padding:14px; border-radius:10px; border:1px solid #bfdbfe;">
                            <div class="form-group" style="margin-bottom:0;">
                                <label>Mắt Phải (OD) — Độ cận/viễn (SPH)</label>
                                <input type="text" name="posSphOD" placeholder="VD: -2.50">
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label>Mắt Trái (OS) — Độ cận/viễn (SPH)</label>
                                <input type="text" name="posSphOS" placeholder="VD: -2.75">
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label>Độ loạn (CYL) &amp; Trục (AXIS)</label>
                                <input type="text" name="posCylAxis" placeholder="VD: -0.50 / 180">
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label>Khoảng cách đồng tử (PD - mm)</label>
                                <input type="number" name="posPD" placeholder="VD: 62">
                            </div>
                        </div>
                    </div>

                    <div class="form-grid" style="margin-top:14px;">
                        <div class="form-group">
                            <label>4. Chọn mã Voucher khuyến mãi đang hiệu lực:</label>
                            <select id="posVoucherSelect" name="voucherCode" onchange="recalcPosTotal()">
                                <option value="" data-min="0" data-type="" data-val="0">-- Không áp dụng Voucher --</option>
                                <?php 
                                $nowPos = new DateTime();
                                foreach ($dsVoucher as $vcPos): 
                                    $expPos = new DateTime($vcPos['ngayHetHan']);
                                    $outPos = ($vcPos['gioiHanDung'] !== null && (int)$vcPos['daDung'] >= (int)$vcPos['gioiHanDung']);
                                    if ($expPos <= $nowPos || $outPos) continue;
                                    $descGiam = ($vcPos['loaiGiam'] === 'Phần trăm' || $vcPos['loaiGiam'] === '%')
                                        ? ('Giảm ' . (float)$vcPos['giaTriGiam'] . '%')
                                        : ('Giảm ' . number_format($vcPos['giaTriGiam'], 0, ',', '.') . ' đ');
                                ?>
                                    <option value="<?= htmlspecialchars($vcPos['code']) ?>"
                                            data-min="<?= (float)$vcPos['donHangToiThieu'] ?>"
                                            data-type="<?= htmlspecialchars($vcPos['loaiGiam']) ?>"
                                            data-val="<?= (float)$vcPos['giaTriGiam'] ?>">
                                        <?= htmlspecialchars($vcPos['code']) ?> — <?= $descGiam ?> (Đơn tối thiểu <?= number_format($vcPos['donHangToiThieu'], 0, ',', '.') ?> đ)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small id="posVoucherNote" style="display:block; margin-top:4px; font-weight:600;"></small>
                        </div>

                        <div class="form-group">
                            <label>5. Hình thức thu tiền tại quầy:</label>
                            <select name="phuongThuc">
                                <option value="Tiền mặt tại quầy">Tiền mặt tại quầy</option>
                                <option value="Chuyển khoản QR">Chuyển khoản QR Techcombank</option>
                            </select>
                        </div>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding-top:14px; border-top:1px solid #e2e8f0;">
                        <div>
                            <span style="font-size:13px; color:#64748b;">Tổng tiền khách thanh toán:</span>
                            <h3 id="posEstimatedTotal" style="font-size:23px; color:#0f172a;">0 đ</h3>
                        </div>
                        <button type="submit" class="btn btn-success" style="padding:12px 22px;">
                            ✓ Xác Nhận &amp; Hoàn Tất Đơn (Đã Thanh Toán)
                        </button>
                    </div>
                </form>
            </div>
        </section>
