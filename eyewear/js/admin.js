// =========================================================
// 1. TÌM KIẾM NHANH BẢNG QUẢN TRỊ
// =========================================================
function filterAdminTable(inputId, tableBodyId) {
    const q = (document.getElementById(inputId)?.value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('#' + tableBodyId + ' tr[data-search]');
    rows.forEach(row => {
        const text = (row.dataset.search || '').toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
    });
}


// =========================================================
// 2. MODALS QUẢN TRỊ (THƯƠNG HIỆU, SẢN PHẨM, NV, KH, VOUCHER)
// =========================================================
function openBrandModal(mode, data = null) {
    document.getElementById('brandFormAction').value = mode;
    if (mode === 'add') {
        document.getElementById('brandModalTitle').innerText = 'Thêm Thương Hiệu Mới';
        document.getElementById('brandForm').reset();
        document.getElementById('maThuongHieu').value = '';
    } else {
        document.getElementById('brandModalTitle').innerText = 'Cập Nhật Thương Hiệu: ' + data.maThuongHieu;
        document.getElementById('maThuongHieu').value = data.maThuongHieu;
        document.getElementById('tenThuongHieu').value = data.tenThuongHieu;
        document.getElementById('moTaTH').value = data.moTa || '';
    }
    openModal('brandModal');
}

function openProductModal(mode, data = null) {
    document.getElementById('productFormAction').value = mode;
    const existingBox = document.getElementById('existingImagesSection');
    const existingList = document.getElementById('existingImagesList');
    const uploadModeBox = document.getElementById('uploadModeSection');
    const previewContainer = document.getElementById('newImagesPreview');

    if (previewContainer) previewContainer.innerHTML = '';

    if (mode === 'add') {
        document.getElementById('productModalTitle').innerText = 'Thêm Sản Phẩm Gọng Kính Mới';
        document.getElementById('productForm').reset();
        document.getElementById('maSanPham').value = '';
        if (existingBox) existingBox.style.display = 'none';
        if (uploadModeBox) uploadModeBox.style.display = 'none';
    } else {
        document.getElementById('productModalTitle').innerText = 'Sửa Sản Phẩm: ' + data.maSanPham;
        document.getElementById('maSanPham').value = data.maSanPham;
        document.getElementById('tenSanPham').value = data.tenSanPham;
        document.getElementById('maThuongHieuSP').value = data.maThuongHieu;
        document.getElementById('gia').value = data.gia;
        document.getElementById('soLuong').value = data.soLuong;
        document.getElementById('trangThai').value = data.trangThai;
        document.getElementById('mauSac').value = data.mauSac || '';
        document.getElementById('kichThuoc').value = data.kichThuoc || 'M';
        document.getElementById('gioiTinh').value = data.gioiTinh || 'Unisex';
        document.getElementById('vatLieu').value = data.vatLieu || '';
        document.getElementById('chieuRongKhung').value = data.chieuRongKhung || '';
        document.getElementById('chieuRongCau').value = data.chieuRongCau || '';
        document.getElementById('chieuRongThauKinh').value = data.chieuRongThauKinh || '';
        document.getElementById('chieuCaoOngKinh').value = data.chieuCaoOngKinh || '';
        document.getElementById('chieuDaiThaiDuong').value = data.chieuDaiThaiDuong || '';
        document.getElementById('moTaSP').value = data.moTa || '';

        if (uploadModeBox) uploadModeBox.style.display = 'block';

        if (existingBox && existingList) {
            existingList.innerHTML = '';
            if (data.dsAnh && data.dsAnh.length > 0) {
                existingBox.style.display = 'block';
                data.dsAnh.forEach(img => {
                    const isMain = parseInt(img.anhChinh) === 1;
                    const div = document.createElement('div');
                    div.className = 'existing-img-item' + (isMain ? ' is-main' : '');
                    div.innerHTML = `
                        <img src="images/anh_sp/${img.hinhAnh}" alt="">
                        <div style="font-size:10px; font-weight:700; color:${isMain ? '#0f172a' : '#64748b'}; margin-bottom:4px;">
                            ${isMain ? '★ Ảnh chính' : 'Ảnh phụ'}
                        </div>
                        <div class="existing-img-actions">
                            ${!isMain ? `<a href="xuly/sanpham_action.php?action=set_main_img&maAnh=${img.maAnh}&maSP=${data.maSanPham}" style="background:#e2e8f0; color:#0f172a;">Đặt chính</a>` : ''}
                            <a href="xuly/sanpham_action.php?action=delete_img&maAnh=${img.maAnh}&maSP=${data.maSanPham}" style="background:#fee2e2; color:#991b1b;" onclick="return confirm('Xóa ảnh này?')">Xóa</a>
                        </div>
                    `;
                    existingList.appendChild(div);
                });
            } else {
                existingBox.style.display = 'none';
            }
        }
    }
    openModal('productModal');
}

function previewMultipleImages(input) {
    const previewContainer = document.getElementById('newImagesPreview');
    if (!previewContainer) return;
    previewContainer.innerHTML = '';

    if (input.files && input.files.length > 0) {
        Array.from(input.files).forEach((file, idx) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'existing-img-item' + (idx === 0 ? ' is-main' : '');
                div.innerHTML = `<img src="${e.target.result}" alt=""><span style="font-size:10px; color:#475569;">Ảnh mới #${idx + 1}</span>`;
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
}

function openStaffModal(mode, data = null) {
    document.getElementById('staffFormAction').value = mode;
    if (mode === 'add') {
        document.getElementById('staffModalTitle').innerText = 'Thêm Nhân Viên Mới';
        document.getElementById('staffForm').reset();
        document.getElementById('maNguoiDungStaff').value = '';
        document.getElementById('matKhauStaff').setAttribute('required', 'required');
    } else {
        document.getElementById('staffModalTitle').innerText = 'Cập Nhật Nhân Viên: ' + data.maNguoiDung;
        document.getElementById('maNguoiDungStaff').value = data.maNguoiDung;
        document.getElementById('hoTenStaff').value = data.hoTen;
        document.getElementById('emailStaff').value = data.email;
        document.getElementById('matKhauStaff').value = '';
        document.getElementById('matKhauStaff').removeAttribute('required');
    }
    openModal('staffModal');
}

function openCustomerEditModal(kh) {
    document.getElementById('editMaKhachHang').value = kh.maKhachHang;
    document.getElementById('editMaNguoiDungKH').value = kh.maNguoiDung;
    document.getElementById('editHoTenKH').value = kh.hoTen;
    document.getElementById('editEmailKH').value = kh.email;
    document.getElementById('editSdtKH').value = kh.soDienThoai;
    document.getElementById('editGioiTinhKH').value = kh.gioiTinh || 'Nam';
    document.getElementById('editNgaySinhKH').value = kh.ngaySinh ? kh.ngaySinh.slice(0, 10) : '';
    document.getElementById('editDiaChiKH').value = kh.diaChi || '';
    document.getElementById('editMatKhauKH').value = '';
    openModal('customerEditModal');
}

function openVoucherModal(mode, data = null) {
    document.getElementById('voucherFormAction').value = mode;
    if (mode === 'add') {
        document.getElementById('voucherModalTitle').innerText = 'Phát Hành Mã Voucher Mới';
        document.getElementById('voucherForm').reset();
        document.getElementById('maVoucher').value = '';
    } else {
        document.getElementById('voucherModalTitle').innerText = 'Cập Nhật Voucher: ' + data.code;
        document.getElementById('maVoucher').value = data.maVoucher;
        document.getElementById('codeVoucher').value = data.code;
        document.getElementById('loaiGiam').value = data.loaiGiam;
        document.getElementById('giaTriGiam').value = data.giaTriGiam;
        document.getElementById('donHangToiThieu').value = data.donHangToiThieu;
        document.getElementById('gioiHanDung').value = data.gioiHanDung !== null ? data.gioiHanDung : '';
        if (data.ngayHetHan) {
            document.getElementById('ngayHetHan').value = data.ngayHetHan.replace(' ', 'T').slice(0, 16);
        }
    }
    openModal('voucherModal');
}


// =========================================================
// 3. XEM CHI TIẾT HỒ SƠ KHÁCH HÀNG & NHÂN VIÊN
// =========================================================
function openCustomerDetailModal(kh) {
    document.getElementById('custDetailTitle').innerText = 'Hồ Sơ Khách Hàng: ' + kh.hoTen + ' (' + kh.maKhachHang + ')';
    document.getElementById('custDetailInfo').innerHTML = `
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px; background:#f8fafc; padding:12px; border-radius:10px; border:1px solid #e2e8f0;">
            <p><strong>Mã khách hàng:</strong> ${kh.maKhachHang}</p>
            <p><strong>Số điện thoại:</strong> ${kh.soDienThoai}</p>
            <p><strong>Họ và tên:</strong> ${kh.hoTen}</p>
            <p><strong>Email:</strong> ${kh.email}</p>
            <p><strong>Giới tính:</strong> ${kh.gioiTinh || 'Chưa cập nhật'}</p>
            <p><strong>Ngày sinh:</strong> ${kh.ngaySinh ? kh.ngaySinh.slice(0, 10) : 'Chưa cập nhật'}</p>
            <p style="grid-column: span 2;"><strong>Địa chỉ mặc định:</strong> ${kh.diaChi || 'Chưa cập nhật'}</p>
            <p><strong>Tổng số đơn đã mua:</strong> <span class="status-badge status-processing">${kh.soDonHang || 0} đơn</span></p>
            <p><strong>Tổng chi tiêu:</strong> <strong style="color:#15803d;">${parseFloat(kh.tongChiTieu || 0).toLocaleString('vi-VN')} đ</strong></p>
        </div>
    `;

    const ordersList = (window.ALL_ADMIN_ORDERS || []).filter(od => 
        od.maKhachHang === kh.maKhachHang || (!od.maKhachHang && od.soDienThoai === kh.soDienThoai)
    );
    const tbody = document.getElementById('custDetailOrdersBody');
    tbody.innerHTML = '';

    if (ordersList.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; color:#64748b;">Khách hàng này chưa có đơn hàng nào.</td></tr>';
    } else {
        ordersList.forEach(od => {
            const st = od.trangThaiDon || 'Đang xử lý';
            const badgeClass = (st === 'Đã hủy') ? 'status-stopped' : (st === 'Đã giao' ? 'status-active' : 'status-processing');
            const itemsSummary = (od.chiTiet || []).map(c => c.tenSanPham).join(', ');
            const tr = document.createElement('tr');
            tr.className = 'order-row-clickable';
            tr.title = 'Nhấn để xem chi tiết đơn hàng & độ mắt cắt kính';
            tr.onclick = function() {
                openOrderDetailModal(od);
            };
            tr.innerHTML = `
                <td><strong>${od.maDonHang}</strong></td>
                <td>${od.ngayDat}</td>
                <td>${itemsSummary || '-'}</td>
                <td><strong>${parseFloat(od.tongTien).toLocaleString('vi-VN')} đ</strong></td>
                <td><span class="status-badge ${badgeClass}">${st}</span></td>
            `;
            tbody.appendChild(tr);
        });
    }

    openModal('customerDetailModal', false);
}

function openStaffDetailModal(nv) {
    document.getElementById('staffDetailTitle').innerText = 'Chi Tiết Hoạt Động Nhân Viên: ' + nv.hoTen + ' (' + nv.maNguoiDung + ')';
    const donTaoList = nv.donDaTao || [];
    const donXuLyList = nv.donDaXuLy || [];
    const knList = nv.khieuNaiXuLy || [];

    document.getElementById('staffDetailInfo').innerHTML = `
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px; background:#f8fafc; padding:12px; border-radius:10px; border:1px solid #e2e8f0;">
            <p><strong>Mã người dùng:</strong> ${nv.maNguoiDung}</p>
            <p><strong>Vai trò:</strong> <span class="role-tag">Nhân Viên (VT02)</span></p>
            <p><strong>Họ và tên:</strong> ${nv.hoTen}</p>
            <p><strong>Email:</strong> ${nv.email}</p>
            <p><strong>Đơn đã tạo (POS):</strong> <strong>${donTaoList.length} đơn</strong></p>
            <p><strong>Đơn đã xử lý / Khiếu nại:</strong> <strong>${donXuLyList.length} đơn</strong> • <strong>${knList.length} khiếu nại</strong></p>
        </div>
    `;

    // 1. Đơn hàng tại quầy đã tạo & bán cho khách hàng nào
    const ordersBody = document.getElementById('staffOrdersBody');
    ordersBody.innerHTML = '';
    if (donTaoList.length === 0) {
        ordersBody.innerHTML = '<tr><td colspan="4" style="text-align:center; color:#64748b;">Nhân viên này chưa tạo đơn tại quầy nào.</td></tr>';
    } else {
        donTaoList.forEach(entry => {
            const matchedOrder = (window.ALL_ADMIN_ORDERS || []).find(o => o.maDonHang === entry.maDoiTuong);
            const tr = document.createElement('tr');
            if (matchedOrder) {
                tr.className = 'order-row-clickable';
                tr.title = 'Nhấn để xem chi tiết đơn hàng';
                tr.onclick = function() {
                    openOrderDetailModal(matchedOrder);
                };
            }
            tr.innerHTML = `
                <td><strong>${entry.maDoiTuong}</strong></td>
                <td>${matchedOrder ? (matchedOrder.tenNN + ' — SĐT: ' + matchedOrder.soDienThoai) : entry.moTa}</td>
                <td>${matchedOrder ? ('<strong>' + parseFloat(matchedOrder.tongTien).toLocaleString('vi-VN') + ' đ</strong>') : '-'}</td>
                <td>${entry.thoiGian}</td>
            `;
            ordersBody.appendChild(tr);
        });
    }

    // 2. Đơn hàng đã xử lý (xác nhận QR, mài lắp, giao hàng, duyệt/từ chối hủy)
    const processedBody = document.getElementById('staffProcessedOrdersBody');
    if (processedBody) {
        processedBody.innerHTML = '';
        if (donXuLyList.length === 0) {
            processedBody.innerHTML = '<tr><td colspan="4" style="text-align:center; color:#64748b;">Nhân viên này chưa xử lý đơn hàng nào.</td></tr>';
        } else {
            donXuLyList.forEach(entry => {
                const matchedOrder = (window.ALL_ADMIN_ORDERS || []).find(o => o.maDonHang === entry.maDoiTuong);
                const tr = document.createElement('tr');
                if (matchedOrder) {
                    tr.className = 'order-row-clickable';
                    tr.title = 'Nhấn để xem chi tiết đơn hàng';
                    tr.onclick = function() {
                        openOrderDetailModal(matchedOrder);
                    };
                }
                tr.innerHTML = `
                    <td><strong>${entry.maDoiTuong}</strong></td>
                    <td>${matchedOrder ? (matchedOrder.tenNN + ' (' + matchedOrder.soDienThoai + ')') : '-'}</td>
                    <td>${entry.moTa}</td>
                    <td>${entry.thoiGian}</td>
                `;
                processedBody.appendChild(tr);
            });
        }
    }

    // 3. Khiếu nại đã xử lý phản hồi
    const knBody = document.getElementById('staffComplaintsBody');
    knBody.innerHTML = '';
    if (knList.length === 0) {
        knBody.innerHTML = '<tr><td colspan="3" style="text-align:center; color:#64748b;">Nhân viên này chưa xử lý phản hồi khiếu nại nào.</td></tr>';
    } else {
        knList.forEach(entry => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${entry.maDoiTuong}</strong></td>
                <td>${entry.moTa}</td>
                <td>${entry.thoiGian}</td>
            `;
            knBody.appendChild(tr);
        });
    }

    openModal('staffDetailModal', false);
}


// =========================================================
// 4. TẠO ĐƠN TẠI CỬA HÀNG (POS) & ÁP DỤNG VOUCHER TRỰC TIẾP
// =========================================================
function togglePosCustomerType() {
    const type = document.querySelector('input[name="loaiKhach"]:checked')?.value || 'member';
    document.getElementById('posMemberBox').style.display = type === 'member' ? 'block' : 'none';
    document.getElementById('posWalkinBox').style.display = type === 'walkin' ? 'grid' : 'none';
}

function addPosItemRow() {
    const container = document.getElementById('posItemsContainer');
    const firstRow = container.querySelector('.pos-item-row');
    if (!firstRow) return;
    const clone = firstRow.cloneNode(true);
    clone.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
    clone.querySelector('input[type="number"]').value = 1;
    container.appendChild(clone);
    recalcPosTotal();
}

function removePosItemRow(btn) {
    const container = document.getElementById('posItemsContainer');
    if (container.querySelectorAll('.pos-item-row').length > 1) {
        btn.closest('.pos-item-row').remove();
        recalcPosTotal();
    }
}

function recalcPosTotal() {
    let rawTotal = 0;
    document.querySelectorAll('#posItemsContainer .pos-item-row').forEach(row => {
        const spSel = row.querySelector('select[name="maSanPham[]"]');
        const tkSel = row.querySelector('select[name="maTrongKinh[]"]');
        const qtyInput = row.querySelector('input[name="soLuong[]"]');

        const spPrice = parseFloat(spSel.options[spSel.selectedIndex]?.dataset?.price || 0);
        const tkPrice = parseFloat(tkSel.options[tkSel.selectedIndex]?.dataset?.price || 0);
        const qty = Math.max(1, parseInt(qtyInput?.value || 1));

        rawTotal += (spPrice + tkPrice) * qty;
    });

    let discount = 0;
    const vcSel = document.getElementById('posVoucherSelect');
    const vcNoteEl = document.getElementById('posVoucherNote');
    if (vcSel && vcSel.value !== '') {
        const opt = vcSel.options[vcSel.selectedIndex];
        const minOrder = parseFloat(opt.dataset.min || 0);
        const type = opt.dataset.type || '';
        const val = parseFloat(opt.dataset.val || 0);

        if (rawTotal >= minOrder) {
            if (type === 'Phần trăm' || type === '%') {
                discount = Math.round(rawTotal * (val / 100));
            } else {
                discount = val;
            }
            if (discount > rawTotal) discount = rawTotal;
            if (vcNoteEl) {
                vcNoteEl.style.color = '#065f46';
                vcNoteEl.innerText = '✓ Hợp lệ! Giảm: -' + discount.toLocaleString('vi-VN') + ' đ';
            }
        } else {
            if (vcNoteEl) {
                vcNoteEl.style.color = '#991b1b';
                vcNoteEl.innerText = '⚠ Đơn hàng cần tối thiểu ' + minOrder.toLocaleString('vi-VN') + ' đ để áp dụng mã này.';
            }
        }
    } else if (vcNoteEl) {
        vcNoteEl.innerText = '';
    }

    const finalTotal = Math.max(0, rawTotal - discount);
    const el = document.getElementById('posEstimatedTotal');
    if (el) el.innerText = finalTotal.toLocaleString('vi-VN') + ' đ';
}


function togglePosRxFields() {
    const mode = document.querySelector('input[name="posCoDoMat"]:checked')?.value || 'no_rx';
    const rxBox = document.getElementById('posRxFieldsBox');
    if (rxBox) {
        rxBox.style.display = (mode === 'with_rx') ? 'grid' : 'none';
    }
}

