// =========================================================
// 1. CHI TIẾT ĐƠN HÀNG & PHIẾU KỸ THUẬT
// =========================================================
function openOrderDetailModal(od) {
    document.getElementById('odModalTitle').innerText = 'Chi Tiết Đơn Hàng & Phiếu Kỹ Thuật #' + od.maDonHang;
    document.getElementById('odCustomerInfo').innerHTML = `
        <p><strong>Khách nhận hàng:</strong> ${od.tenNN} — <strong>SĐT:</strong> ${od.soDienThoai}</p>
        <p><strong>Địa chỉ giao:</strong> ${od.diaChi}</p>
        <p><strong>Ngày đặt:</strong> ${od.ngayDat} | <strong>Phương thức TT:</strong> ${od.phuongThuc || 'COD'}</p>
        <p><strong>Trạng thái đơn:</strong> <span class="status-badge status-info">${od.trangThaiDon || 'Đang xử lý'}</span></p>
    `;

    const tbody = document.getElementById('odItemsBody');
    tbody.innerHTML = '';
    if (od.chiTiet && od.chiTiet.length > 0) {
        od.chiTiet.forEach(item => {
            const lensInfo = item.loaiTrong
                ? `<strong>${item.loaiTrong}</strong> — Chiết suất <strong>${item.chietSuat}</strong> (${item.tinhNang || ''})`
                : 'Chỉ lấy gọng kính (Không tròng)';

            let rxHtml = '';
            if (item.thongSoDoMat) {
                rxHtml = `
                    <div class="rx-detail-grid">
                        <div style="grid-column: span 2; font-weight:800; color:#0f172a;">👓 THÔNG SỐ ĐỘ MẮT (SPH / CYL / AXIS / PD):</div>
                        <div style="grid-column: span 2;">${item.thongSoDoMat}</div>
                    </div>
                `;
            } else if (item.loaiTrong) {
                rxHtml = `<div style="font-size:12px; color:#64748b; margin-top:4px;">Độ mắt: Kính không độ (SPH: 0.00 | CYL: 0.00 | PD: Tiêu chuẩn)</div>`;
            }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${item.tenSanPham}</strong><br><small style="color:#64748b;">Mã SP: ${item.maSanPham}</small></td>
                <td>
                    <div>${lensInfo}</div>
                    ${rxHtml}
                </td>
                <td><strong>${parseFloat(item.donGia).toLocaleString('vi-VN')} đ</strong></td>
            `;
            tbody.appendChild(tr);
        });
    }
    document.getElementById('odTotalAmount').innerText = parseFloat(od.tongTien).toLocaleString('vi-VN') + ' đ';
    openModal('orderDetailModal', false);
}


// =========================================================
// 2. CẬP NHẬT ĐƠN HÀNG & KHIẾU NẠI
// =========================================================
function openEditOrderModal(od) {
    document.getElementById('editOdMaDonHang').value = od.maDonHang;
    document.getElementById('editOdTitle').innerText = 'Sửa Thông Tin Đơn Hàng #' + od.maDonHang;
    document.getElementById('editOdTenNN').value = od.tenNN || '';
    document.getElementById('editOdSdt').value = od.soDienThoai || '';
    document.getElementById('editOdDiaChi').value = od.diaChi || '';
    document.getElementById('editOdPhuongThuc').value = od.phuongThuc || 'COD';
    document.getElementById('editOdTrangThai').value = od.trangThaiDon || 'Đang xử lý';
    openModal('editOrderModal');
}


function openComplaintModal(maDonHang) {
    document.getElementById('complaintMaDonHang').value = maDonHang;
    document.getElementById('complaintOrderBadge').innerText = 'Đơn hàng liên quan: #' + maDonHang;
    openModal('complaintModal');
}

function openReplyComplaintModal(kn) {
    document.getElementById('replyMaKhieuNai').value = kn.maKhieuNai;
    document.getElementById('replyComplaintTitle').innerText = 'Phản Hồi Khiếu Nại #' + kn.maKhieuNai;
    document.getElementById('replyComplaintInfo').innerHTML = `
        <p><strong>Khách hàng:</strong> ${kn.tenKhachHang} (${kn.soDienThoai}) | <strong>Đơn:</strong> ${kn.maDonHang || 'Không gắn đơn'}</p>
        <p><strong>Loại:</strong> ${kn.loaiKhieuNai} — <strong>Tiêu đề:</strong> ${kn.tieuDe}</p>
        <p style="background:#f8fafc; padding:10px; border-radius:6px; margin-top:6px;">${kn.noiDung}</p>
        ${kn.hinhAnh ? `<div style="margin-top:8px;"><img src="images/anh_khieunai/${kn.hinhAnh}" style="max-height:140px; border-radius:8px; border:1px solid #cbd5e1;"></div>` : ''}
    `;
    document.getElementById('replyTrangThai').value = kn.trangThai;
    document.getElementById('replyPhanHoi').value = kn.phanHoi || '';
    openModal('replyComplaintModal');
}

