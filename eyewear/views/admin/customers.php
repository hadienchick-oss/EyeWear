        <section id="admin-customer" class="section-view <?= $activeTab === 'admin-customer' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Quản Lý Khách Hàng - Việt MAC</h2>
                    <p style="font-size:13px; color:#64748b;">Quản lý hồ sơ khách hàng thành viên và danh sách số điện thoại khách mua vãng lai</p>
                </div>
            </div>

            <div class="search-filter-bar">
                <div class="search-input-wrap">
                    <input type="text" id="searchAdminCustomer" oninput="filterAdminTable('searchAdminCustomer', 'tbodyAdminCustomer')" 
                           placeholder="Tìm khách hàng theo Mã KH, Họ tên, Email hoặc Số điện thoại...">
                </div>
            </div>

            <div class="card scrollable-list" style="margin-bottom:24px;">
                <table>
                    <thead>
                        <tr>
                            <th>Mã KH</th>
                            <th>Họ và Tên</th>
                            <th>Email</th>
                            <th>Số Điện Thoại</th>
                            <th>Địa Chỉ</th>
                            <th>Đơn Đã Đặt</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyAdminCustomer">
                        <?php foreach ($dsKhachHang as $kh): 
                            $searchKh = $kh['maKhachHang'] . ' ' . $kh['hoTen'] . ' ' . $kh['email'] . ' ' . $kh['soDienThoai'];
                        ?>
                        <tr class="entity-row-clickable" title="Nhấn để xem chi tiết khách hàng & các đơn đã mua"
                            data-search="<?= htmlspecialchars($searchKh) ?>" 
                            onclick='openCustomerDetailModal(<?= json_encode($kh, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                            <td data-label="Mã KH"><strong><?= $kh['maKhachHang'] ?></strong></td>
                            <td data-label="Họ Tên"><strong><?= htmlspecialchars($kh['hoTen']) ?></strong></td>
                            <td data-label="Email"><?= htmlspecialchars($kh['email']) ?></td>
                            <td data-label="SĐT"><?= htmlspecialchars($kh['soDienThoai']) ?></td>
                            <td data-label="Địa Chỉ"><?= htmlspecialchars($kh['diaChi'] ?? '-') ?></td>
                            <td data-label="Đơn Đã Đặt"><?= (int)$kh['soDonHang'] ?> đơn (<?= number_format($kh['tongChiTieu'], 0, ',', '.') ?> đ)</td>
                            <td data-label="Thao Tác" onclick="event.stopPropagation()">
                                <div class="action-group">
                                    <button class="btn btn-outline btn-sm" onclick='openCustomerEditModal(<?= json_encode($kh, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Sửa</button>
                                    <a href="xuly/khachhang_action.php?action=delete&id=<?= $kh['maNguoiDung'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa tài khoản khách hàng <?= htmlspecialchars($kh['hoTen']) ?>?')">Xóa</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($dsKhachVangLai)): ?>
            <div class="section-header">
                <div>
                    <h3>Danh Sách Số Điện Thoại Khách Vãng Lai</h3>
                </div>
            </div>
            <div class="card scrollable-list">
                <table>
                    <thead>
                        <tr>
                            <th>Số Điện Thoại</th>
                            <th>Tên Người Nhận</th>
                            <th>Địa Chỉ Gần Nhất</th>
                            <th>Số Đơn</th>
                            <th>Tổng Chi Tiêu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dsKhachVangLai as $vl): ?>
                        <tr>
                            <td data-label="SĐT"><strong><?= htmlspecialchars($vl['soDienThoai']) ?></strong></td>
                            <td data-label="Tên"><?= htmlspecialchars($vl['tenNN']) ?></td>
                            <td data-label="Địa Chỉ"><?= htmlspecialchars($vl['diaChi']) ?></td>
                            <td data-label="Số Đơn"><?= (int)$vl['soDonDat'] ?> đơn</td>
                            <td data-label="Chi Tiêu"><strong><?= number_format($vl['tongChiTieu'], 0, ',', '.') ?> đ</strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </section>
