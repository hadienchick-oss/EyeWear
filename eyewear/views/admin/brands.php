        <!-- 5.2. QUẢN LÝ THƯƠNG HIỆU -->
        <section id="admin-brand" class="section-view <?= $activeTab === 'admin-brand' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Quản Lý Thương Hiệu</h2>
                    <p style="font-size:13px; color:#64748b;">Logo lưu tại <strong>images/logo_thuonghieu/</strong></p>
                </div>
                <button class="btn btn-dark" onclick="openBrandModal('add')">+ Thêm Thương Hiệu</button>
            </div>

            <div class="search-filter-bar">
                <div class="search-input-wrap">
                    <input type="text" id="searchAdminBrand" oninput="filterAdminTable('searchAdminBrand', 'tbodyAdminBrand')" 
                           placeholder="Tìm thương hiệu theo Tên hãng hoặc Mã TH (VD: TH01, Prada)...">
                </div>
            </div>

            <div class="card scrollable-list">
                <table>
                    <thead>
                        <tr>
                            <th>Mã TH</th>
                            <th>Logo</th>
                            <th>Tên Thương Hiệu</th>
                            <th>Mô Tả</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyAdminBrand">
                        <?php foreach ($dsThuongHieu as $th): ?>
                        <tr data-search="<?= htmlspecialchars($th['maThuongHieu'] . ' ' . $th['tenThuongHieu']) ?>">
                            <td data-label="Mã TH"><strong><?= $th['maThuongHieu'] ?></strong></td>
                            <td data-label="Logo">
                                <?php if (!empty($th['logo'])): ?>
                                    <img src="images/logo_thuonghieu/<?= htmlspecialchars($th['logo']) ?>" class="thumb-img" alt="">
                                <?php else: ?>
                                    <span style="font-size:12px;color:#94a3b8;">Không logo</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Tên Hãng"><strong><?= htmlspecialchars($th['tenThuongHieu']) ?></strong></td>
                            <td data-label="Mô Tả"><?= htmlspecialchars($th['moTa'] ?? '') ?></td>
                            <td data-label="Thao Tác">
                                <div class="action-group">
                                    <button class="btn btn-outline btn-sm" onclick='openBrandModal("edit", <?= json_encode($th, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Sửa</button>
                                    <?php if (isAdmin()): ?>
                                        <a href="xuly/thuonghieu_action.php?action=delete&id=<?= $th['maThuongHieu'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa thương hiệu <?= $th['tenThuongHieu'] ?>?')">Xóa</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
