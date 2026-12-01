        <!-- 5.1. QUẢN LÝ SẢN PHẨM -->
        <section id="admin-product" class="section-view <?= $activeTab === 'admin-product' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Quản Lý Sản Phẩm &amp; Tồn Kho</h2>
                    <p style="font-size:13px; color:#64748b;">Tự động chuyển sang trạng thái 'Tạm hết' khi tồn kho về 0</p>
                </div>
                <button class="btn btn-dark" onclick="openProductModal('add')">+ Thêm Sản Phẩm</button>
            </div>

            <div class="search-filter-bar">
                <div class="search-input-wrap">
                    <input type="text" id="searchAdminProduct" oninput="filterAdminTable('searchAdminProduct', 'tbodyAdminProduct')" 
                           placeholder="Tìm sản phẩm theo Tên sản phẩm hoặc Mã SP (VD: SP01, Prada)...">
                </div>
            </div>

            <div class="card scrollable-list">
                <table>
                    <thead>
                        <tr>
                            <th>Mã SP</th>
                            <th>Bộ Ảnh</th>
                            <th>Tên Sản Phẩm</th>
                            <th>Thương Hiệu</th>
                            <th>Thông Số Gọng</th>
                            <th>Giá Bán</th>
                            <th>Tồn Kho / Đã Bán</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyAdminProduct">
                        <?php foreach ($dsSanPham as $sp): 
                            $rowSearch = $sp['maSanPham'] . ' ' . $sp['tenSanPham'] . ' ' . ($sp['tenThuongHieu'] ?? '');
                        ?>
                        <tr data-search="<?= htmlspecialchars($rowSearch) ?>">
                            <td data-label="Mã SP"><strong><?= $sp['maSanPham'] ?></strong></td>
                            <td data-label="Bộ Ảnh">
                                <?php if (!empty($sp['dsAnh'])): ?>
                                    <div class="admin-img-stack">
                                        <?php foreach (array_slice($sp['dsAnh'], 0, 2) as $anh): ?>
                                            <img src="images/anh_sp/<?= htmlspecialchars($anh['hinhAnh']) ?>" class="thumb-img" alt="">
                                        <?php endforeach; ?>
                                        <?php if (count($sp['dsAnh']) > 2): ?>
                                            <span class="admin-img-count">+<?= count($sp['dsAnh']) - 2 ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="font-size:12px;color:#94a3b8;">Chưa có ảnh</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Tên SP"><strong><?= htmlspecialchars($sp['tenSanPham']) ?></strong></td>
                            <td data-label="Thương Hiệu"><?= htmlspecialchars($sp['tenThuongHieu'] ?? '') ?></td>
                            <td data-label="Thông Số" style="font-size:12px; color:#475569;">
                                Size: <?= htmlspecialchars($sp['kichThuoc'] ?? '-') ?> | Màu: <?= htmlspecialchars($sp['mauSac'] ?? '-') ?><br>
                                <?= htmlspecialchars($sp['vatLieu'] ?? '-') ?> (<?= htmlspecialchars($sp['gioiTinh'] ?? '-') ?>)
                            </td>
                            <td data-label="Giá Bán"><strong><?= number_format($sp['gia'], 0, ',', '.') ?>đ</strong></td>
                            <td data-label="Tồn Kho">
                                Tồn: <strong><?= $sp['soLuong'] ?></strong><br> Giữ: <strong><?= $sp['soLuongDat'] ?></strong><br>
                                <small style="color:#059669;">Đã bán: <?= (int)$sp['daBan'] ?></small>
                            </td>
                            <td data-label="Trạng Thái">
                                <span class="status-badge <?= $sp['trangThai'] === 'Đang bán' ? 'status-active' : ($sp['trangThai'] === 'Ngừng bán' ? 'status-stopped' : 'status-warning') ?>">
                                    <?= htmlspecialchars($sp['trangThai']) ?>
                                </span>
                            </td>
                            <td data-label="Thao Tác">
                                <div class="action-group">
                                    <button class="btn btn-outline btn-sm" onclick='openProductModal("edit", <?= json_encode($sp, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Sửa</button>
                                    <?php if (isAdmin()): ?>
                                        <a href="xuly/sanpham_action.php?action=delete&id=<?= $sp['maSanPham'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm <?= $sp['maSanPham'] ?>?')">Xóa</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
