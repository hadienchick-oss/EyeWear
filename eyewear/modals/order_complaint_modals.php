    <!-- =================================================================
         MODAL D: QUẢN TRỊ VIÊN SỬA THÔNG TIN ĐƠN HÀNG CỦA KHÁCH
         ================================================================= -->
    <div id="editOrderModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 520px;">
            <div class="modal-header">
                <h3 id="editOdTitle">Sửa Thông Tin Đơn Hàng</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('editOrderModal')">✕</button>
            </div>
            <form action="xuly/donhang_action.php" method="POST">
                <input type="hidden" name="action" value="edit_order">
                <input type="hidden" name="maDonHang" id="editOdMaDonHang">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Tên người nhận hàng *</label>
                        <input type="text" name="tenNN" id="editOdTenNN" required>
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại nhận hàng *</label>
                        <input type="text" name="soDienThoai" id="editOdSdt" required>
                    </div>
                    <div class="form-group full">
                        <label>Địa chỉ giao hàng *</label>
                        <input type="text" name="diaChi" id="editOdDiaChi" required>
                    </div>
                    <div class="form-group">
                        <label>Phương thức thanh toán</label>
                        <select name="phuongThuc" id="editOdPhuongThuc">
                            <option value="COD">COD</option>
                            <option value="Chuyển khoản QR">Chuyển khoản QR</option>
                            <option value="Tiền mặt tại quầy">Tiền mặt tại quầy</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Trạng thái đơn hàng</label>
                        <select name="trangThaiDon" id="editOdTrangThai">
                            <option value="Chờ xác nhận thanh toán">Chờ xác nhận thanh toán</option>
                            <option value="Đã xác nhận (COD)">Đã xác nhận (COD)</option>
                            <option value="Đã thanh toán">Đã thanh toán</option>
                            <option value="Đang xử lý">Đang xử lý</option>
                            <option value="Đang mài lắp">Đang mài lắp</option>
                            <option value="Đang giao hàng">Đang giao hàng</option>
                            <option value="Đã giao">Đã giao</option>
                            <option value="Chờ xác nhận hủy">Chờ xác nhận hủy</option>
                            <option value="Đã hủy">Đã hủy</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark" style="width:100%; margin-top:6px;">Lưu Thay Đổi Đơn Hàng</button>
            </form>
        </div>
    </div>

    <!-- =================================================================
         MODAL F: XEM CHI TIẾT ĐƠN HÀNG & GỬI KHIẾU NẠI KHÁCH HÀNG
         ================================================================= -->
    <div id="orderDetailModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 620px;">
            <div class="modal-header">
                <h3 id="odModalTitle">Chi Tiết Đơn Hàng</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('orderDetailModal')">✕</button>
            </div>
            <div id="odCustomerInfo" style="font-size:13.5px; margin-bottom:14px; line-height:1.7;"></div>
            <table>
                <thead>
                    <tr><th>Sản Phẩm</th><th>Tròng Kính</th><th>Đơn Giá</th></tr>
                </thead>
                <tbody id="odItemsBody"></tbody>
            </table>
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:12px; border-top:1px solid #e2e8f0;">
                <button type="button" class="btn btn-dark btn-sm no-print" onclick="window.print()">
                    🖨️ In Đơn Hàng / Phiếu Kỹ Thuật
                </button>
                <div style="font-size:17px;">
                    Tổng thanh toán: <strong id="odTotalAmount">0 đ</strong>
                </div>
            </div>
        </div>
    </div>

    <div id="complaintModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 520px;">
            <div class="modal-header">
                <div>
                    <h3>Gửi Khiếu Nại Hỗ Trợ</h3>
                    <p id="complaintOrderBadge" style="font-size:12px; color:#64748b;"></p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('complaintModal')">✕</button>
            </div>
            <form action="xuly/khieunai_action.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="maDonHang" id="complaintMaDonHang">

                <div class="form-group">
                    <label>Phân loại khiếu nại *</label>
                    <select name="loaiKhieuNai" required>
                        <option value="đơn hàng">Khiếu nại về đơn hàng / giao vận</option>
                        <option value="thanh toán">Khiếu nại về thanh toán / chuyển khoản</option>
                        <option value="sản phẩm">Khiếu nại về chất lượng gọng / tròng kính</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tiêu đề khiếu nại *</label>
                    <input type="text" name="tieuDe" required placeholder="VD: Gọng kính bị lệch bản lề khi nhận hàng">
                </div>
                <div class="form-group">
                    <label>Nội dung chi tiết *</label>
                    <textarea name="noiDung" rows="3" required placeholder="Mô tả rõ vấn đề bạn gặp phải để Việt MAC hỗ trợ đổi/bảo hành..."></textarea>
                </div>
                <div class="form-group">
                    <label>Ảnh minh chứng (Lưu vào images/anh_khieunai/)</label>
                    <input type="file" name="hinhAnh" accept="image/*">
                </div>
                <button type="submit" class="btn btn-danger" style="width:100%;">Gửi Khiếu Nại</button>
            </form>
        </div>
    </div>

    <div id="replyComplaintModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 540px;">
            <div class="modal-header">
                <h3 id="replyComplaintTitle">Phản Hồi Khiếu Nại</h3>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('replyComplaintModal')">✕</button>
            </div>
            <div id="replyComplaintInfo" style="font-size:13px; margin-bottom:14px;"></div>
            <form action="xuly/khieunai_action.php" method="POST">
                <input type="hidden" name="action" value="reply">
                <input type="hidden" name="maKhieuNai" id="replyMaKhieuNai">

                <div class="form-group">
                    <label>Cập nhật trạng thái xử lý *</label>
                    <select name="trangThai" id="replyTrangThai">
                        <option value="Chờ xử lý">Chờ xử lý</option>
                        <option value="Đang xử lý">Đang xử lý</option>
                        <option value="Đã giải quyết">Đã giải quyết</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nội dung phản hồi tới khách hàng *</label>
                    <textarea name="phanHoi" id="replyPhanHoi" rows="3" required placeholder="Nhập hướng giải quyết từ Việt MAC..."></textarea>
                </div>
                <button type="submit" class="btn btn-dark" style="width:100%;">Lưu Phản Hồi</button>
            </form>
        </div>
    </div>
