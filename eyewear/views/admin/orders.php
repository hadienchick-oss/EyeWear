        <!-- 5.3. QUẢN LÝ ĐƠN HÀNG (DUYỆT QR, DUYỆT YÊU CẦU HỦY, ĐƠN PHƯƠNG HỦY, SỬA THÔNG TIN ĐƠN) -->
        <section id="admin-orders" class="section-view <?= $activeTab === 'admin-orders' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Quản Lý Đơn Hàng Khách Hàng</h2>
                    <p style="font-size:13px; color:#64748b;">Xác nhận thanh toán QR, sửa thông tin đơn hàng, duyệt yêu cầu hủy hoặc đơn phương hủy đơn</p>
                </div>
                <button class="btn btn-dark" onclick="switchTab('admin-pos')">+ Tạo Đơn Tại Quầy</button>
            </div>

            <div class="search-filter-bar">
                <div class="search-input-wrap">
                    <input type="text" id="searchAdminOrder" oninput="filterAdminTable('searchAdminOrder', 'tbodyAdminOrder')" 
                           placeholder="Tìm đơn theo Mã đơn (DH01), Tên khách nhận, Số điện thoại hoặc Trạng thái...">
                </div>
            </div>

            <div class="card scrollable-list">
                <table>
                    <thead>
                        <tr>
                            <th>Mã Đơn</th>
                            <th>Khách Nhận Hàng</th>
                            <th>Sản Phẩm &amp; Tròng</th>
                            <th>Tổng Tiền</th>
                            <th>Phương Thức</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác Quản Trị</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyAdminOrder">
                        <?php if (empty($dsDonHangQuanTri)): ?>
                            <tr><td colspan="7" style="text-align:center;">Chưa có đơn hàng nào.</td></tr>
                        <?php else: ?>
                            <?php foreach ($dsDonHangQuanTri as $od): 
                                $st = $od['trangThaiDon'] ?? 'Đang xử lý';
                                $isPendingQR = ($st === 'Chờ xác nhận thanh toán');
                                $isPendingCancel = ($st === 'Chờ xác nhận hủy');
                                $isCancelled = ($st === 'Đã hủy');
                                $searchOd = $od['maDonHang'] . ' ' . $od['tenNN'] . ' ' . $od['soDienThoai'] . ' ' . $st;
                            ?>
                            <tr class="order-row-clickable" data-search="<?= htmlspecialchars($searchOd) ?>" onclick='openOrderDetailModal(<?= json_encode($od, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <td data-label="Mã Đơn">
                                    <strong><?= $od['maDonHang'] ?></strong><br>
                                    <small style="color:#64748b;"><?= date('d/m H:i', strtotime($od['ngayDat'])) ?></small>
                                </td>
                                <td data-label="Khách Nhận">
                                    <strong><?= htmlspecialchars($od['tenNN']) ?></strong> (<?= htmlspecialchars($od['soDienThoai']) ?>)<br>
                                    <small style="color:#64748b;"><?= htmlspecialchars($od['diaChi']) ?></small>
                                </td>
                                <td data-label="Chi Tiết">
                                    <?php foreach ($od['chiTiet'] as $ct): ?>
                                        <div style="font-size:12px;">
                                            • <strong><?= htmlspecialchars($ct['tenSanPham']) ?></strong>
                                            <?= $ct['loaiTrong'] ? ' + ' . htmlspecialchars($ct['loaiTrong']) . ' (' . $ct['chietSuat'] . ')' : '' ?>
                                        </div>
                                    <?php endforeach; ?>
                                </td>
                                <td data-label="Tổng Tiền">
                                    <strong><?= number_format($od['tongTien'], 0, ',', '.') ?> đ</strong>
                                    <?= !empty($od['maCodeVoucher']) ? '<br><small style="color:#065f46;">Mã: ' . htmlspecialchars($od['maCodeVoucher']) . '</small>' : '' ?>
                                </td>
                                <td data-label="Thanh Toán"><?= htmlspecialchars($od['phuongThuc'] ?? 'COD') ?></td>
                                <td data-label="Trạng Thái">
                                    <span class="status-badge <?= $isCancelled ? 'status-stopped' : ($st === 'Đã giao' ? 'status-active' : 'status-processing') ?>">
                                        <?= htmlspecialchars($st) ?>
                                    </span>
                                </td>
                                <td data-label="Thao Tác" onclick="event.stopPropagation()">
                                    <div style="display:flex; flex-direction:column; gap:6px;">
                                        <?php if ($isPendingQR): ?>
                                            <a href="xuly/donhang_action.php?action=confirm_payment&id=<?= $od['maDonHang'] ?>" 
                                               class="btn btn-success btn-sm"
                                               onclick="return confirm('Xác nhận khách đã chuyển khoản QR cho đơn <?= $od['maDonHang'] ?>?')">
                                               ✓ Xác nhận thanh toán QR
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($isPendingCancel): ?>
                                            <div style="display:flex; gap:4px;">
                                                <a href="xuly/donhang_action.php?action=approve_cancel&id=<?= $od['maDonHang'] ?>" 
                                                   class="btn btn-danger btn-sm" style="flex:1;"
                                                   onclick="return confirm('Duyệt yêu cầu hủy đơn <?= $od['maDonHang'] ?> và hoàn kho?')">
                                                   ✓ Duyệt hủy
                                                </a>
                                                <a href="xuly/donhang_action.php?action=reject_cancel&id=<?= $od['maDonHang'] ?>" 
                                                   class="btn btn-outline btn-sm" style="flex:1;">
                                                   Từ chối
                                                </a>
                                            </div>
                                        <?php endif; ?>

                                        <div class="action-group">
                                            <button type="button" class="btn btn-outline btn-sm"
                                                    onclick='openEditOrderModal(<?= json_encode($od, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                                ✏️ Sửa đơn
                                            </button>

                                            <?php if (!$isCancelled && !$isPendingCancel && !in_array($st, ['Đang mài lắp', 'Đang giao hàng', 'Đã giao'])): ?>
                                                <a href="xuly/donhang_action.php?action=admin_cancel&id=<?= $od['maDonHang'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Bạn chắc chắn muốn đơn phương HỦY đơn hàng <?= $od['maDonHang'] ?>? Tồn kho sẽ tự động được hoàn lại.')">
                                                   ✕ Hủy đơn
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
