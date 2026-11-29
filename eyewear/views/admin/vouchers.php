        <!-- 5.6. QUẢN LÝ VOUCHER -->
        <section id="admin-voucher" class="section-view <?= $activeTab === 'admin-voucher' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Quản Lý Voucher Khuyến Mãi</h2>
                    <p style="font-size:13px; color:#64748b;">Quản trị mã giảm giá &amp; lịch sử áp dụng</p>
                </div>
                <?php if (isAdmin()): ?>
                    <button class="btn btn-dark" onclick="openVoucherModal('add')">+ Phát Hành Voucher</button>
                <?php endif; ?>
            </div>

            <div class="search-filter-bar">
                <div class="search-input-wrap">
                    <input type="text" id="searchAdminVoucher" oninput="filterAdminTable('searchAdminVoucher', 'tbodyAdminVoucher')" 
                           placeholder="Tìm Voucher theo Mã VC hoặc Chuỗi mã Code (VD: VIETMAC15)...">
                </div>
            </div>

            <div class="card scrollable-list">
                <table>
                    <thead>
                        <tr>
                            <th>Mã VC</th>
                            <th>Mã Code</th>
                            <th>Loại Giảm</th>
                            <th>Giá Trị</th>
                            <th>Đơn Tối Thiểu</th>
                            <th>Lượt Dùng</th>
                            <th>Hết Hạn</th>
                            <?php if (isAdmin()): ?><th>Thao Tác</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="tbodyAdminVoucher">
                        <?php foreach ($dsVoucher as $vc): ?>
                        <tr data-search="<?= htmlspecialchars($vc['maVoucher'] . ' ' . $vc['code']) ?>">
                            <td data-label="Mã VC"><strong><?= $vc['maVoucher'] ?></strong></td>
                            <td data-label="Mã Code"><span class="role-tag" style="background:#0f172a;color:#fff;"><?= htmlspecialchars($vc['code']) ?></span></td>
                            <td data-label="Loại Giảm"><?= htmlspecialchars($vc['loaiGiam']) ?></td>
                            <td data-label="Giá Trị"><strong><?= ($vc['loaiGiam'] === 'Phần trăm' || $vc['loaiGiam'] === '%') ? ((float)$vc['giaTriGiam'] . '%') : (number_format($vc['giaTriGiam'], 0, ',', '.') . ' đ') ?></strong></td>
                            <td data-label="Đơn Tối Thiểu"><?= number_format($vc['donHangToiThieu'], 0, ',', '.') ?> đ</td>
                            <td data-label="Lượt Dùng"><?= (int)$vc['daDung'] ?> / <?= $vc['gioiHanDung'] ?? '∞' ?></td>
                            <td data-label="Hết Hạn"><?= date('d/m/Y H:i', strtotime($vc['ngayHetHan'])) ?></td>
                            <?php if (isAdmin()): ?>
                            <td data-label="Thao Tác">
                                <div class="action-group">
                                    <button class="btn btn-outline btn-sm" onclick='openVoucherModal("edit", <?= json_encode($vc, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Sửa</button>
                                    <a href="xuly/voucher_action.php?action=delete&id=<?= $vc['maVoucher'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa hoặc ngừng hiệu lực mã <?= $vc['code'] ?>?')">Xóa</a>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
