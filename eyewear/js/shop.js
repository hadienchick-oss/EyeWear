// =========================================================
// 1. TÌM KIẾM THÔNG MINH, BỘ LỌC & PHÂN TRANG CỬA HÀNG
// =========================================================
// =========================================================
let selectedColorChip = '';
const SHOP_PAGE_SIZE = 4;
let currentShopPage = 1;

function selectColorChip(colorVal, chipEl) {
    selectedColorChip = colorVal.toLowerCase();
    document.querySelectorAll('.color-chip').forEach(c => c.classList.remove('active'));
    if (chipEl) chipEl.classList.add('active');
    filterShopProducts(true);
}

function filterShopProducts(resetPage = true) {
    if (resetPage) {
        currentShopPage = 1;
    }

    const rawQuery = (document.getElementById('shopSearchInput')?.value || '').toLowerCase().trim();
    const brandFilter = (document.getElementById('shopBrandFilter')?.value || '').toLowerCase().trim();

    const stopWords = ['kính', 'mắt', 'gọng', 'màu', 'hãng', 'thương', 'hiệu', 'loại', 'mẫu', 'của', 'cho', 'và'];
    const tokens = rawQuery
        .split(/\s+/)
        .filter(w => w.length > 0 && !stopWords.includes(w));

    const cards = Array.from(document.querySelectorAll('#shopProductGrid .product-card'));
    const matchedCards = [];

    cards.forEach(card => {
        const searchBlob = (card.dataset.search || '').toLowerCase();
        const cardBrand = (card.dataset.brand || '').toLowerCase();
        const cardColor = (card.dataset.color || '').toLowerCase();

        const matchTokens = tokens.every(tok => searchBlob.includes(tok));
        const matchBrand = !brandFilter || cardBrand === brandFilter;
        const matchColor = !selectedColorChip || cardColor.includes(selectedColorChip);

        card.style.display = 'none';
        if (matchTokens && matchBrand && matchColor) {
            matchedCards.push(card);
        }
    });

    const totalItems = matchedCards.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / SHOP_PAGE_SIZE));
    if (currentShopPage > totalPages) currentShopPage = totalPages;
    if (currentShopPage < 1) currentShopPage = 1;

    const startIdx = (currentShopPage - 1) * SHOP_PAGE_SIZE;
    const endIdx = startIdx + SHOP_PAGE_SIZE;
    matchedCards.slice(startIdx, endIdx).forEach(card => {
        card.style.display = 'flex';
    });

    const bestsellerSec = document.getElementById('bestsellerSection');
    if (bestsellerSec) {
        bestsellerSec.style.display = 'block';
    }

    const emptyNotice = document.getElementById('shopEmptySearch');
    if (emptyNotice) {
        emptyNotice.style.display = totalItems === 0 ? 'block' : 'none';
    }

    renderShopPagination(totalItems, totalPages, startIdx, Math.min(endIdx, totalItems));
}

function renderShopPagination(totalItems, totalPages, startIdx, endItem) {
    const wrap = document.getElementById('shopPaginationWrap');
    const infoEl = document.getElementById('shopPaginationInfo');
    const btnsEl = document.getElementById('shopPaginationButtons');
    if (!wrap || !infoEl || !btnsEl) return;

    if (totalItems === 0) {
        wrap.style.display = 'none';
        return;
    }

    wrap.style.display = 'flex';
    infoEl.innerHTML = `Hiển thị <strong>${startIdx + 1}–${endItem}</strong> trong tổng số <strong>${totalItems}</strong> sản phẩm (Trang ${currentShopPage}/${totalPages})`;

    let html = '';
    html += `<button type="button" class="page-btn" ${currentShopPage <= 1 ? 'disabled' : ''} onclick="goToShopPage(${currentShopPage - 1})">« Trước</button>`;

    const pagesToShow = [];
    for (let p = 1; p <= totalPages; p++) {
        if (p === 1 || p === totalPages || Math.abs(p - currentShopPage) <= 1) {
            pagesToShow.push(p);
        } else if (pagesToShow[pagesToShow.length - 1] !== '...') {
            pagesToShow.push('...');
        }
    }

    pagesToShow.forEach(item => {
        if (item === '...') {
            html += `<span class="page-ellipsis">...</span>`;
        } else {
            html += `<button type="button" class="page-btn ${item === currentShopPage ? 'active' : ''}" onclick="goToShopPage(${item})">${item}</button>`;
        }
    });

    html += `<button type="button" class="page-btn" ${currentShopPage >= totalPages ? 'disabled' : ''} onclick="goToShopPage(${currentShopPage + 1})">Sau »</button>`;
    btnsEl.innerHTML = html;
}

function goToShopPage(page) {
    currentShopPage = page;
    filterShopProducts(false);
    const heading = document.getElementById('allProductsHeading');
    if (heading) {
        heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('shopProductGrid')) {
        filterShopProducts(true);
    }
});

function filterByBrandFromDetail(brandName) {
    closeModal('productDetailModal');
    switchTab('shop-view');
    const brandSelect = document.getElementById('shopBrandFilter');
    if (brandSelect) {
        brandSelect.value = (brandName || '').toLowerCase().trim();
    }
    const searchInput = document.getElementById('shopSearchInput');
    if (searchInput) {
        searchInput.value = '';
    }
    selectedColorChip = '';
    document.querySelectorAll('.color-chip').forEach((c, idx) => c.classList.toggle('active', idx === 0));
    filterShopProducts();

    const gridTitle = document.getElementById('allProductsHeading');
    if (gridTitle) {
        gridTitle.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// =========================================================
// 2. CHI TIẾT SẢN PHẨM, THUMBNAIL & ĐÁNH GIÁ
// =========================================================
function openProductDetail(maSP) {
    const sp = (window.PRODUCTS_MAP && window.PRODUCTS_MAP[maSP]) ? window.PRODUCTS_MAP[maSP] : null;
    if (!sp) return;

    const brandName = sp.tenThuongHieu || 'Việt MAC';
    document.getElementById('detailBrand').innerText = brandName;
    document.getElementById('detailName').innerText = sp.tenSanPham + ' (' + sp.maSanPham + ')';

    const brandIconBtn = document.getElementById('detailBrandIconBtn');
    const brandLogoEl = document.getElementById('detailBrandLogo');
    const brandFallbackEl = document.getElementById('detailBrandFallback');
    const brandDescEl = document.getElementById('detailBrandDesc');

    if (brandDescEl) {
        brandDescEl.innerText = 'Thương hiệu ' + brandName + ': ' + (sp.moTaThuongHieu || 'Mắt kính chính hãng phân phối tại Việt MAC.');
    }
    if (brandLogoEl && brandFallbackEl) {
        if (sp.logoThuongHieu) {
            brandLogoEl.src = 'images/logo_thuonghieu/' + sp.logoThuongHieu;
            brandLogoEl.style.display = 'block';
            brandFallbackEl.style.display = 'none';
        } else {
            brandLogoEl.style.display = 'none';
            brandFallbackEl.style.display = 'inline-block';
            brandFallbackEl.innerText = brandName.slice(0, 3);
        }
    }
    // Chỉ khi ấn vào icon Logo thương hiệu mới lọc các sản phẩm của hãng đó
    if (brandIconBtn) {
        brandIconBtn.onclick = function(e) {
            e.stopPropagation();
            filterByBrandFromDetail(brandName);
        };
    }
    document.getElementById('detailRating').innerText = '★ ' + (sp.diemTrungBinh || '5.0') + ' (' + (sp.dsDanhGia ? sp.dsDanhGia.length : 0) + ' đánh giá) • Đã bán: ' + (sp.daBan || 0);
    document.getElementById('detailPrice').innerText = parseFloat(sp.gia).toLocaleString('vi-VN') + ' đ';

    const tonKhaDung = parseInt(sp.soLuong || 0) - parseInt(sp.soLuongDat || 0);
    const coTheMua = (sp.trangThai === 'Đang bán' && tonKhaDung > 0);
    const stockBadge = document.getElementById('detailStockBadge');
    stockBadge.innerText = coTheMua ? ('Còn hàng (' + tonKhaDung + ' chiếc)') : 'Tạm hết hàng';
    stockBadge.className = 'status-badge ' + (coTheMua ? 'status-active' : 'status-warning');

    const mainImg = document.getElementById('detailMainImg');
    const thumbList = document.getElementById('detailThumbs');
    thumbList.innerHTML = '';

    if (sp.dsAnh && sp.dsAnh.length > 0) {
        mainImg.src = 'images/anh_sp/' + sp.dsAnh[0].hinhAnh;
        sp.dsAnh.forEach((img, idx) => {
            const t = document.createElement('img');
            t.src = 'images/anh_sp/' + img.hinhAnh;
            t.className = 'product-thumb-item' + (idx === 0 ? ' active-thumb' : '');
            t.onclick = function() {
                mainImg.src = t.src;
                thumbList.querySelectorAll('.product-thumb-item').forEach(el => el.classList.remove('active-thumb'));
                t.classList.add('active-thumb');
            };
            thumbList.appendChild(t);
        });
    } else {
        mainImg.src = 'https://via.placeholder.com/340x200?text=Viet+MAC';
    }

    // Bảng thông số kỹ thuật chi tiết (CHITIETSANPHAM)
    document.getElementById('specMaSP').innerText = sp.maSanPham;
    document.getElementById('specBrand').innerText = sp.tenThuongHieu || 'Việt MAC';
    document.getElementById('specSize').innerText = sp.kichThuoc || 'M';
    document.getElementById('specColor').innerText = sp.mauSac || 'Đen';
    document.getElementById('specMaterial').innerText = sp.vatLieu || 'Acetate / Titanium';
    document.getElementById('specGender').innerText = sp.gioiTinh || 'Unisex';
    document.getElementById('specFrameWidth').innerText = (sp.chieuRongKhung || '140') + ' mm';
    document.getElementById('specBridgeWidth').innerText = (sp.chieuRongCau || '18') + ' mm';
    document.getElementById('specLensWidth').innerText = (sp.chieuRongThauKinh || '52') + ' mm';
    document.getElementById('specLensHeight').innerText = (sp.chieuCaoOngKinh || '42') + ' mm';
    document.getElementById('specTempleLength').innerText = (sp.chieuDaiThaiDuong || '145') + ' mm';
    document.getElementById('detailDesc').innerText = sp.moTa || 'Thiết kế tinh tế, nhẹ nhàng ôm sát sống mũi, phù hợp lắp mọi loại tròng cận/loạn.';

    const frameMaSPInput = document.getElementById('detailFrameOnlyMaSP');
    if (frameMaSPInput) frameMaSPInput.value = sp.maSanPham;

    // Kiểm tra tồn tại của #reviewMaSP trước khi gán (tránh lỗi khi khách chưa đăng nhập)
    const reviewMaSPInput = document.getElementById('reviewMaSP');
    if (reviewMaSPInput) reviewMaSPInput.value = sp.maSanPham;

    const btnFrameOnly = document.getElementById('btnDetailAddFrame');
    const btnSelectLens = document.getElementById('btnDetailSelectLens');

    if (coTheMua) {
        btnFrameOnly.disabled = false;
        btnFrameOnly.classList.remove('btn-disabled');
        btnSelectLens.disabled = false;
        btnSelectLens.classList.remove('btn-disabled');
        btnSelectLens.onclick = function() {
            closeModal('productDetailModal');
            openLensWizard(sp.maSanPham, sp.tenSanPham, sp.gia);
        };
    } else {
        btnFrameOnly.disabled = true;
        btnFrameOnly.classList.add('btn-disabled');
        btnSelectLens.disabled = true;
        btnSelectLens.classList.add('btn-disabled');
    }

    const revList = document.getElementById('detailReviewList');
    revList.innerHTML = '';
    if (sp.dsDanhGia && sp.dsDanhGia.length > 0) {
        sp.dsDanhGia.forEach(dg => {
            const isOwner = (window.CURRENT_MA_KH && dg.maKhachHang === window.CURRENT_MA_KH);
            const div = document.createElement('div');
            div.style.cssText = 'padding:10px; border-bottom:1px solid #f1f5f9; font-size:13px;';
            const ownerControls = isOwner ? `
                <div style="display:flex; gap:6px;">
                    <button type="button" class="btn btn-outline btn-sm" onclick="toggleEditReviewForm('${dg.maDanhGia}')">Sửa</button>
                    <a href="xuly/donhang_action.php?action=delete_review&id=${dg.maDanhGia}" class="btn btn-danger btn-sm" onclick="return confirm('Xóa đánh giá này?')">Xóa</a>
                </div>
            ` : '';

            const editFormHtml = isOwner ? `
                <form id="edit-rev-form-${dg.maDanhGia}" action="xuly/donhang_action.php" method="POST" style="display:none; margin-top:8px; gap:6px; flex-wrap:wrap;">
                    <input type="hidden" name="action" value="edit_review">
                    <input type="hidden" name="maDanhGia" value="${dg.maDanhGia}">
                    <select name="sao" style="padding:5px 8px; border:1px solid #cbd5e1; border-radius:6px;">
                        <option value="5" ${parseInt(dg.sao)===5?'selected':''}>5 ★</option>
                        <option value="4" ${parseInt(dg.sao)===4?'selected':''}>4 ★</option>
                        <option value="3" ${parseInt(dg.sao)===3?'selected':''}>3 ★</option>
                        <option value="2" ${parseInt(dg.sao)===2?'selected':''}>2 ★</option>
                        <option value="1" ${parseInt(dg.sao)===1?'selected':''}>1 ★</option>
                    </select>
                    <input type="text" name="binhLuan" value="${(dg.binhLuan || '').replace(/"/g, '&quot;')}" style="flex:1; min-width:160px; padding:5px 8px; border:1px solid #cbd5e1; border-radius:6px;" required>
                    <button type="submit" class="btn btn-dark btn-sm">Lưu</button>
                </form>
            ` : '';

            div.innerHTML = `
                <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                    <div><strong>${dg.hoTen}</strong> <span style="color:#f59e0b;">${'★'.repeat(dg.sao)}</span></div>
                    ${ownerControls}
                </div>
                <p style="color:#475569; margin-top:4px;">${dg.binhLuan || ''}</p>
                ${editFormHtml}
            `;
            revList.appendChild(div);
        });
    } else {
        revList.innerHTML = '<p style="font-size:12.5px; color:#94a3b8;">Chưa có đánh giá nào cho sản phẩm này.</p>';
    }

    // autoFocus = false để modal luôn nằm ở đầu trang, không tự cuộn xuống form đánh giá ở đáy
    openModal('productDetailModal', false);
}

function changeProductCardImage(maSP, imgSrc, thumbEl, e) {
    if (e) e.stopPropagation();
    const mainImg = document.getElementById('main-img-' + maSP);
    if (mainImg) mainImg.src = imgSrc;
    const parentThumbs = thumbEl.parentElement.querySelectorAll('.product-thumb-item');
    parentThumbs.forEach(t => t.classList.remove('active-thumb'));
    thumbEl.classList.add('active-thumb');
}


function toggleEditReviewForm(maDanhGia) {
    const f = document.getElementById('edit-rev-form-' + maDanhGia);
    if (f) {
        f.style.display = (f.style.display === 'none' || f.style.display === '') ? 'flex' : 'none';
    }
}


// Chạy khởi tạo phân trang ngay lập tức khi tải xong trang
if (document.getElementById('shopProductGrid')) {
    filterShopProducts(true);
}
