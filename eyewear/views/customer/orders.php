        <!-- =================================================================
             4. ĐƠN HÀNG CỦA KHÁCH & YÊU CẦU HỦY ĐƠN / KHIẾU NẠI
             ================================================================= -->
        <section id="customer-orders" class="section-view <?= $activeTab === 'customer-orders' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Theo Dõi Đơn Hàng &amp; Khiếu Nại</h2>
                    <p style="font-size:13px; color:#64748b;">Xem chi tiết đơn đã đặt, gửi yêu cầu hủy đơn hoặc gửi khiếu nại hỗ trợ</p>
                </div>
            </div>

            <?php if (!$maKhachHienTai): ?>
                <form method="GET" action="index.php" class="search-filter-bar">
                    <input type="hidden" name="tab" value="customer-orders">
                    <div class="search-input-wrap">
                        <input type="text" name="sdt_tracuu" value="<?= htmlspecialchars($sdtTraCuuKhach) ?>" placeholder="Nhập Số điện thoại đặt hàng để tra cứu đơn của bạn...">
                    </div>
                    <button type="submit" class="btn btn-dark">Tra Cứu Đơn Hàng</button>
                </form>
            <?php endif; ?>

            <div class="card scrollable-list" style="margin-bottom:28px;">
                <table>
                    <thead>
                        <tr>
                            <th>Mã Đơn</th>
                            <th>Ngày Đặt</th>
                            <th>Sản Phẩm</th>
                            <th>Tổng Tiền</th>
                            <th>Thanh Toán</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($dsDonHangKhach)): ?>
                            <tr><td colspan="7" style="text-align:center;">Bạn chưa có đơn hàng nào.</td></tr>
                        <?php else: ?>
                            <?php foreach ($dsDonHangKhach as $od): 
                                $st = $od['trangThaiDon'] ?? 'Đang xử lý';
                                $daXacNhanTT = in_array($st, ['Đã xác nhận (COD)', 'Đã thanh toán', 'Đang mài lắp', 'Đang giao hàng', 'Đã giao']);
                                $coTheYeuCauHuy = !in_array($st, ['Đang mài lắp', 'Đang giao hàng', 'Đã giao', 'Đã hủy', 'Chờ xác nhận hủy']);
                            ?>
                            <tr class="order-row-clickable" onclick='openOrderDetailModal(<?= json_encode($od, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <td data-label="Mã Đơn"><strong><?= $od['maDonHang'] ?></strong></td>
                                <td data-label="Ngày Đặt"><?= date('d/m/Y H:i', strtotime($od['ngayDat'])) ?></td>
                                <td data-label="Sản Phẩm">
                                    <?php foreach ($od['chiTiet'] as $ct): ?>
                                        <div style="font-size:12.5px;">• <?= htmlspecialchars($ct['tenSanPham']) ?></div>
                                    <?php endforeach; ?>
                                </td>
                                <td data-label="Tổng Tiền"><strong><?= number_format($od['tongTien'], 0, ',', '.') ?> đ</strong></td>
                                <td data-label="Thanh Toán"><?= htmlspecialchars($od['phuongThuc'] ?? 'COD') ?></td>
                                <td data-label="Trạng Thái">
                                    <?php if ($st === 'Đã hủy'): ?>
                                        <span class="status-badge status-stopped"><?= htmlspecialchars($st) ?></span>
                                    <?php elseif ($st === 'Đã giao'): ?>
                                        <span class="status-badge status-active"><?= htmlspecialchars($st) ?></span>
                                    <?php else: ?>
                                        <span class="status-badge status-processing"><?= htmlspecialchars($st) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Thao Tác" onclick="event.stopPropagation()">
                                    <div class="action-group">
                                        <button type="button" class="btn btn-outline btn-sm"
                                                onclick='openOrderDetailModal(<?= json_encode($od, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Xem chi tiết</button>

                                        <?php if ($coTheYeuCauHuy): ?>
                                            <a href="xuly/donhang_action.php?action=request_cancel&id=<?= $od['maDonHang'] ?>&sdt=<?= urlencode($od['soDienThoai']) ?>" 
                                               class="btn btn-outline btn-sm" style="color:#dc2626; border-color:#fca5a5;"
                                               onclick="return confirm('Gửi yêu cầu hủy đơn hàng <?= $od['maDonHang'] ?>? Yêu cầu sẽ được chuyển tới Quản trị viên xác nhận.')">
                                               Yêu cầu hủy
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($daXacNhanTT && $maKhachHienTai): ?>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="openComplaintModal('<?= $od['maDonHang'] ?>')">Khiếu nại</button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($maKhachHienTai): ?>
                <div class="section-header">
                    <div>
                        <h3>Lịch Sử Khiếu Nại &amp; Phản Hồi Từ Việt MAC</h3>
                    </div>
                </div>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>Mã KN</th>
                                <th>Đơn Hàng</th>
                                <th>Loại</th>
                                <th>Tiêu Đề &amp; Nội Dung</th>
                                <th>Ảnh Minh Chứng</th>
                                <th>Trạng Thái</th>
                                <th>Phản Hồi Từ Cửa Hàng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dsKhieuNaiKhach)): ?>
                                <tr><td colspan="7" style="text-align:center;">Bạn chưa gửi khiếu nại nào.</td></tr>
                            <?php else: ?>
                                <?php foreach ($dsKhieuNaiKhach as $kn): ?>
                                <tr>
                                    <td data-label="Mã KN"><strong><?= $kn['maKhieuNai'] ?></strong></td>
                                    <td data-label="Đơn Hàng"><?= htmlspecialchars($kn['maDonHang'] ?? '-') ?></td>
                                    <td data-label="Loại"><span class="role-tag"><?= htmlspecialchars($kn['loaiKhieuNai']) ?></span></td>
                                    <td data-label="Nội Dung">
                                        <strong><?= htmlspecialchars($kn['tieuDe']) ?></strong><br>
                                        <span style="font-size:12.5px; color:#475569;"><?= htmlspecialchars($kn['noiDung']) ?></span>
                                    </td>
                                    <td data-label="Ảnh">
                                        <?php if (!empty($kn['hinhAnh'])): ?>
                                            <img src="images/anh_khieunai/<?= htmlspecialchars($kn['hinhAnh']) ?>" class="thumb-img" alt="">
                                        <?php else: ?>
                                            <span style="font-size:12px; color:#94a3b8;">Không có</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Trạng Thái">
                                        <span class="status-badge <?= $kn['trangThai'] === 'Đã giải quyết' ? 'status-active' : 'status-warning' ?>">
                                            <?= htmlspecialchars($kn['trangThai']) ?>
                                        </span>
                                    </td>
                                    <td data-label="Phản Hồi">
                                        <?= !empty($kn['phanHoi']) ? '<strong style="color:#065f46;">' . htmlspecialchars($kn['phanHoi']) . '</strong>' : '<span style="color:#94a3b8;">Đang chờ nhân viên phản hồi...</span>' ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
