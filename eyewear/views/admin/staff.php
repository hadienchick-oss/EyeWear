        <section id="admin-staff" class="section-view <?= $activeTab === 'admin-staff' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Quản Lý Nhân Viên - Việt MAC</h2>
                    <p style="font-size:13px; color:#64748b;">Quản trị tài khoản phân quyền nhân viên bán hàng &amp; kho (VT02)</p>
                </div>
                <button class="btn btn-dark" onclick="openStaffModal('add')">+ Thêm Nhân Viên</button>
            </div>

            <div class="search-filter-bar">
                <div class="search-input-wrap">
                    <input type="text" id="searchAdminStaff" oninput="filterAdminTable('searchAdminStaff', 'tbodyAdminStaff')" 
                           placeholder="Tìm nhân viên theo Mã ND, Họ tên hoặc Email...">
                </div>
            </div>

            <div class="card scrollable-list">
                <table>
                    <thead>
                        <tr>
                            <th>Mã ND</th>
                            <th>Họ và Tên</th>
                            <th>Email</th>
                            <th>Vai Trò</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyAdminStaff">
                        <?php foreach ($dsNhanVien as $nv): ?>
                        <tr class="entity-row-clickable" title="Nhấn để xem chi tiết đơn đã tạo & khiếu nại nhân viên đã xử lý"
                            data-search="<?= htmlspecialchars($nv['maNguoiDung'] . ' ' . $nv['hoTen'] . ' ' . $nv['email']) ?>" 
                            onclick='openStaffDetailModal(<?= json_encode($nv, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                            <td data-label="Mã ND"><strong><?= $nv['maNguoiDung'] ?></strong></td>
                            <td data-label="Họ Tên"><?= htmlspecialchars($nv['hoTen']) ?></td>
                            <td data-label="Email"><?= htmlspecialchars($nv['email']) ?></td>
                            <td data-label="Vai Trò"><span class="role-tag">Nhân Viên (VT02)</span></td>
                            <td data-label="Thao Tác" onclick="event.stopPropagation()">
                                <div class="action-group">
                                    <button class="btn btn-outline btn-sm" onclick='openStaffModal("edit", <?= json_encode($nv, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Sửa</button>
                                    <a href="xuly/nhanvien_action.php?action=delete&id=<?= $nv['maNguoiDung'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa nhân viên <?= htmlspecialchars($nv['hoTen']) ?>?')">Xóa</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
