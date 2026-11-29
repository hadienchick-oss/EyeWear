    <!-- =================================================================
         MODAL H: CÁC MODAL CRUD QUẢN TRỊ (THƯƠNG HIỆU, SẢN PHẨM, KHÁCH HÀNG, NHÂN VIÊN, VOUCHER)
         ================================================================= -->
    <div id="brandModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 480px;">
            <div class="modal-header">
                <h3 id="brandModalTitle">Thêm Thương Hiệu</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('brandModal')">✕</button>
            </div>
            <form id="brandForm" action="xuly/thuonghieu_action.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="brandFormAction" value="add">
                <input type="hidden" name="maThuongHieu" id="maThuongHieu">
                <div class="form-group"><label>Tên thương hiệu *</label><input type="text" name="tenThuongHieu" id="tenThuongHieu" required></div>
                <div class="form-group"><label>Logo thương hiệu</label><input type="file" name="logo" accept="image/*"></div>
                <div class="form-group"><label>Mô tả thương hiệu</label><textarea name="moTa" id="moTaTH" rows="3"></textarea></div>
                <button type="submit" class="btn btn-dark" style="width:100%;">Lưu Thương Hiệu</button>
            </form>
        </div>
    </div>

    <div id="productModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="productModalTitle">Thêm Sản Phẩm Kính</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('productModal')">✕</button>
            </div>
            <form id="productForm" action="xuly/sanpham_action.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="productFormAction" value="add">
                <input type="hidden" name="maSanPham" id="maSanPham">
                <div class="form-grid">
                    <div class="form-group"><label>Tên sản phẩm *</label><input type="text" name="tenSanPham" id="tenSanPham" required></div>
                    <div class="form-group">
                        <label>Thương hiệu *</label>
                        <select name="maThuongHieu" id="maThuongHieuSP" required>
                            <option value="">-- Chọn thương hiệu --</option>
                            <?php foreach ($dsThuongHieu as $th): ?>
                                <option value="<?= $th['maThuongHieu'] ?>"><?= htmlspecialchars($th['tenThuongHieu']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group"><label>Giá bán niêm yết (VNĐ) *</label><input type="number" name="gia" id="gia" required min="0"></div>
                    <div class="form-group"><label>Số lượng tồn kho (TONKO) *</label><input type="number" name="soLuong" id="soLuong" required min="0" value="10"></div>
                    <div class="form-group"><label>Màu sắc gọng *</label><input type="text" name="mauSac" id="mauSac" required placeholder="Đen nhám, Bạc..."></div>
                    <div class="form-group"><label>Chất liệu (vatLieu)</label><input type="text" name="vatLieu" id="vatLieu" placeholder="Titanium, Acetate..."></div>
                    <div class="form-group">
                        <label>Kích thước</label>
                        <select name="kichThuoc" id="kichThuoc"><option value="S">Size S</option><option value="M" selected>Size M</option><option value="L">Size L</option></select>
                    </div>
                    <div class="form-group">
                        <label>Giới tính</label>
                        <select name="gioiTinh" id="gioiTinh"><option value="Unisex">Unisex</option><option value="Nam">Nam</option><option value="Nữ">Nữ</option></select>
                    </div>
                    <div class="form-group">
                        <label>Khung / Cầu / Thấu kính (mm)</label>
                        <div style="display:flex; gap:6px;">
                            <input type="number" step="0.1" name="chieuRongKhung" id="chieuRongKhung" placeholder="140">
                            <input type="number" step="0.1" name="chieuRongCau" id="chieuRongCau" placeholder="18">
                            <input type="number" step="0.1" name="chieuRongThauKinh" id="chieuRongThauKinh" placeholder="52">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Cao ống kính / Dài càng (mm)</label>
                        <div style="display:flex; gap:6px;">
                            <input type="number" step="0.1" name="chieuCaoOngKinh" id="chieuCaoOngKinh" placeholder="42">
                            <input type="number" step="0.1" name="chieuDaiThaiDuong" id="chieuDaiThaiDuong" placeholder="145">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="trangThai" id="trangThai">
                            <option value="Đang bán">Đang bán</option>
                            <option value="Tạm hết">Tạm hết</option>
                            <option value="Tạm ngưng bán">Tạm ngưng bán</option>
                            <option value="Ngừng bán">Ngừng bán</option>
                        </select>
                    </div>
                    <div class="form-group" id="uploadModeSection" style="display:none;">
                        <label>Chế độ cập nhật ảnh</label>
                        <select name="cheDoAnh">
                            <option value="append">Giữ ảnh cũ &amp; Thêm ảnh mới</option>
                            <option value="replace">Thay toàn bộ bằng ảnh mới</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Tải lên nhiều ảnh sản phẩm (multiple)</label>
                        <input type="file" name="hinhAnh[]" accept="image/*" multiple onchange="previewMultipleImages(this)">
                        <div id="newImagesPreview" class="existing-images-grid"></div>
                    </div>
                    <div class="form-group full" id="existingImagesSection" style="display:none;">
                        <label>Bộ ảnh hiện tại:</label>
                        <div id="existingImagesList" class="existing-images-grid"></div>
                    </div>
                    <div class="form-group full"><label>Mô tả sản phẩm</label><textarea name="moTa" id="moTaSP" rows="2"></textarea></div>
                </div>
                <button type="submit" class="btn btn-dark" style="width:100%;">Lưu Sản Phẩm</button>
            </form>
        </div>
    </div>

    <div id="customerEditModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 520px;">
            <div class="modal-header">
                <h3>Cập Nhật Hồ Sơ Khách Hàng</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('customerEditModal')">✕</button>
            </div>
            <form action="xuly/khachhang_action.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="maKhachHang" id="editMaKhachHang">
                <input type="hidden" name="maNguoiDung" id="editMaNguoiDungKH">
                <div class="form-grid">
                    <div class="form-group"><label>Họ và tên *</label><input type="text" name="hoTen" id="editHoTenKH" required></div>
                    <div class="form-group"><label>Email *</label><input type="email" name="email" id="editEmailKH" required></div>
                    <div class="form-group"><label>Số điện thoại *</label><input type="text" name="soDienThoai" id="editSdtKH" required></div>
                    <div class="form-group">
                        <label>Giới tính</label>
                        <select name="gioiTinh" id="editGioiTinhKH"><option value="Nam">Nam</option><option value="Nữ">Nữ</option><option value="Khác">Khác</option></select>
                    </div>
                    <div class="form-group"><label>Ngày sinh</label><input type="date" name="ngaySinh" id="editNgaySinhKH"></div>
                    <div class="form-group"><label>Mật khẩu mới (nếu đổi)</label><input type="password" name="matKhau" id="editMatKhauKH"></div>
                    <div class="form-group full"><label>Địa chỉ mặc định</label><input type="text" name="diaChi" id="editDiaChiKH"></div>
                </div>
                <button type="submit" class="btn btn-dark" style="width:100%;">Lưu Hồ Sơ Khách Hàng</button>
            </form>
        </div>
    </div>

    <div id="staffModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 460px;">
            <div class="modal-header">
                <h3 id="staffModalTitle">Thêm Nhân Viên</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('staffModal')">✕</button>
            </div>
            <form id="staffForm" action="xuly/nhanvien_action.php" method="POST">
                <input type="hidden" name="action" id="staffFormAction" value="add">
                <input type="hidden" name="maNguoiDung" id="maNguoiDungStaff">
                <div class="form-group"><label>Họ và tên nhân viên *</label><input type="text" name="hoTen" id="hoTenStaff" required></div>
                <div class="form-group"><label>Email đăng nhập *</label><input type="email" name="email" id="emailStaff" required></div>
                <div class="form-group"><label>Mật khẩu *</label><input type="password" name="matKhau" id="matKhauStaff"></div>
                <button type="submit" class="btn btn-dark" style="width:100%;">Lưu Nhân Viên</button>
            </form>
        </div>
    </div>

    <div id="voucherModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 540px;">
            <div class="modal-header">
                <h3 id="voucherModalTitle">Phát Hành Voucher</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('voucherModal')">✕</button>
            </div>
            <form id="voucherForm" action="xuly/voucher_action.php" method="POST">
                <input type="hidden" name="action" id="voucherFormAction" value="add">
                <input type="hidden" name="maVoucher" id="maVoucher">
                <div class="form-grid">
                    <div class="form-group"><label>Mã Code *</label><input type="text" name="code" id="codeVoucher" required style="text-transform:uppercase;"></div>
                    <div class="form-group">
                        <label>Loại giảm *</label>
                        <select name="loaiGiam" id="loaiGiam"><option value="Tiền mặt">Tiền mặt (VNĐ)</option><option value="Phần trăm">Phần trăm (%)</option></select>
                    </div>
                    <div class="form-group"><label>Giá trị giảm *</label><input type="number" step="0.01" min="1" name="giaTriGiam" id="giaTriGiam" required></div>
                    <div class="form-group"><label>Đơn tối thiểu (VNĐ)</label><input type="number" step="1000" min="0" name="donHangToiThieu" id="donHangToiThieu" value="0"></div>
                    <div class="form-group"><label>Giới hạn lượt dùng</label><input type="number" min="1" name="gioiHanDung" id="gioiHanDung"></div>
                    <div class="form-group"><label>Ngày hết hạn *</label><input type="datetime-local" name="ngayHetHan" id="ngayHetHan" required></div>
                </div>
                <button type="submit" class="btn btn-dark" style="width:100%;">Lưu Voucher</button>
            </form>
        </div>
    </div>

    <!-- =================================================================
         MODAL J: CHI TIẾT KHÁCH HÀNG & DANH SÁCH ĐƠN HÀNG ĐÃ MUA
         ================================================================= -->
    <div id="customerDetailModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 760px;">
            <div class="modal-header">
                <h3 id="custDetailTitle">Chi Tiết Khách Hàng</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('customerDetailModal')">✕</button>
            </div>
            <div id="custDetailInfo" style="font-size:13.5px; margin-bottom:16px;"></div>
            <h4 style="margin-bottom:8px;">📦 Lịch Sử Đơn Hàng Đã Mua (Nhấn vào đơn để xem chi tiết &amp; độ mắt)</h4>
            <div class="card scrollable-list" style="max-height:280px;">
                <table>
                    <thead>
                        <tr>
                            <th>Mã Đơn</th>
                            <th>Ngày Đặt</th>
                            <th>Sản Phẩm</th>
                            <th>Tổng Tiền</th>
                            <th>Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody id="custDetailOrdersBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- =================================================================
         MODAL K: CHI TIẾT HOẠT ĐỘNG NHÂN VIÊN (ĐƠN ĐÃ TẠO & KHIẾU NẠI XỬ LÝ)
         ================================================================= -->
    <div id="staffDetailModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 780px;">
            <div class="modal-header">
                <h3 id="staffDetailTitle">Chi Tiết Hoạt Động Nhân Viên</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('staffDetailModal')">✕</button>
            </div>
            <div id="staffDetailInfo" style="font-size:13.5px; margin-bottom:16px;"></div>

            <h4 style="margin-bottom:8px;">🧾 Đơn Hàng Đã Tạo Tại Quầy &amp; Khách Hàng Đã Bán (Nhấn vào đơn để xem chi tiết)</h4>
            <div class="card scrollable-list" style="max-height:190px; margin-bottom:16px;">
                <table>
                    <thead>
                        <tr>
                            <th>Mã Đơn</th>
                            <th>Bán Cho Khách Hàng</th>
                            <th>Tổng Tiền</th>
                            <th>Thời Gian Tạo</th>
                        </tr>
                    </thead>
                    <tbody id="staffOrdersBody"></tbody>
                </table>
            </div>

            <h4 style="margin-bottom:8px;">📦 Đơn Hàng Đã Xử Lý (Xác Nhận Thanh Toán / Mài Lắp / Giao Hàng / Duyệt Hủy)</h4>
            <div class="card scrollable-list" style="max-height:190px; margin-bottom:16px;">
                <table>
                    <thead>
                        <tr>
                            <th>Mã Đơn</th>
                            <th>Khách Hàng</th>
                            <th>Thao Tác Xử Lý</th>
                            <th>Thời Gian</th>
                        </tr>
                    </thead>
                    <tbody id="staffProcessedOrdersBody"></tbody>
                </table>
            </div>

            <h4 style="margin-bottom:8px;">💬 Danh Sách Khiếu Nại Đã Phản Hồi Xử Lý</h4>
            <div class="card scrollable-list" style="max-height:200px;">
                <table>
                    <thead>
                        <tr>
                            <th>Mã KN</th>
                            <th>Nội Dung Xử Lý</th>
                            <th>Thời Gian</th>
                        </tr>
                    </thead>
                    <tbody id="staffComplaintsBody"></tbody>
                </table>
            </div>
        </div>
    </div>
