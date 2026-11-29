        <!-- 5.5. QUẢN LÝ & PHẢN HỒI KHIẾU NẠI -->
        <section id="admin-complaints" class="section-view <?= $activeTab === 'admin-complaints' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Quản Lý Khiếu Nại Khách Hàng</h2>
                    <p style="font-size:13px; color:#64748b;">Nhân viên và Admin tiếp nhận, kiểm tra ảnh minh chứng và phản hồi giải quyết khiếu nại</p>
                </div>
            </div>

            <div class="search-filter-bar">
                <div class="search-input-wrap">
                    <input type="text" id="searchAdminComplaint" oninput="filterAdminTable('searchAdminComplaint', 'tbodyAdminComplaint')" 
                           placeholder="Tìm khiếu nại theo Mã KN, Mã đơn hàng, Tên khách hoặc Tiêu đề...">
                </div>
            </div>

            <div class="card scrollable-list">
                <table>
                    <thead>
                        <tr>
                            <th>Mã KN</th>
                            <th>Khách Hàng</th>
                            <th>Đơn Liên Quan</th>
                            <th>Loại &amp; Tiêu Đề</th>
                            <th>Ảnh Minh Chứng</th>
                            <th>Trạng Thái</th>
                            <th>Phản Hồi</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyAdminComplaint">
                        <?php if (empty($dsKhieuNaiQuanTri)): ?>
                            <tr><td colspan="8" style="text-align:center;">Chưa có khiếu nại nào từ khách hàng.</td></tr>
                        <?php else: ?>
                            <?php foreach ($dsKhieuNaiQuanTri as $kn): 
                                $searchKn = $kn['maKhieuNai'] . ' ' . ($kn['maDonHang'] ?? '') . ' ' . $kn['tenKhachHang'] . ' ' . $kn['tieuDe'];
                            ?>
                            <tr data-search="<?= htmlspecialchars($searchKn) ?>">
                                <td data-label="Mã KN"><strong><?= $kn['maKhieuNai'] ?></strong></td>
                                <td data-label="Khách Hàng">
                                    <strong><?= htmlspecialchars($kn['tenKhachHang']) ?></strong><br>
                                    <small><?= htmlspecialchars($kn['soDienThoai']) ?></small>
                                </td>
                                <td data-label="Đơn Hàng"><?= htmlspecialchars($kn['maDonHang'] ?? '-') ?></td>
                                <td data-label="Nội Dung">
                                    <span class="role-tag"><?= htmlspecialchars($kn['loaiKhieuNai']) ?></span><br>
                                    <strong><?= htmlspecialchars($kn['tieuDe']) ?></strong>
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
                                <td data-label="Phản Hồi" style="font-size:12.5px; max-width:200px;">
                                    <?= htmlspecialchars($kn['phanHoi'] ?? 'Chưa phản hồi') ?>
                                </td>
                                <td data-label="Thao Tác">
                                    <button type="button" class="btn btn-dark btn-sm" 
                                            onclick='openReplyComplaintModal(<?= json_encode($kn, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Phản hồi</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
