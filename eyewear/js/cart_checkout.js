// =========================================================
// 1. POPUP CHỌN TRÒNG KÍNH 3 BƯỚC -> THÊM VÀO GIỎ HÀNG
// =========================================================
let wizardFramePrice = 0;
let wizardLensPrice = 0;
let wizardHasPrescription = false;

function openLensWizard(maSP, tenSP, giaGong) {
    wizardFramePrice = parseFloat(giaGong);
    wizardLensPrice = 0;
    wizardHasPrescription = false;

    document.getElementById('wizardMaSP').value = maSP;
    document.getElementById('wizardProductName').innerText = tenSP + ' (' + maSP + ')';
    document.getElementById('wizardSphOD').value = '';
    document.getElementById('wizardSphOS').value = '';
    document.getElementById('wizardCylAxis').value = '';
    document.getElementById('wizardPD').value = '';

    const firstLensBox = document.querySelector('#step3 .option-box');
    if (firstLensBox) {
        firstLensBox.click();
    } else {
        updateWizardTotal();
    }

    goToStep(1, false);
    openModal('lensWizardModal', false);
}

function goToStep(step, hasRx = null) {
    if (hasRx !== null) {
        wizardHasPrescription = hasRx;
    }
    document.querySelectorAll('.lens-step').forEach((el, idx) => {
        el.classList.toggle('active', idx + 1 === step);
    });
    document.querySelectorAll('.step-dot').forEach((el, idx) => {
        el.classList.toggle('active', idx + 1 === step);
    });
}

function selectLensOption(maTrongKinh, price, el) {
    wizardLensPrice = parseFloat(price);
    document.getElementById('wizardMaTrongKinh').value = maTrongKinh;
    document.querySelectorAll('#step3 .option-box').forEach(box => box.classList.remove('selected'));
    el.classList.add('selected');
    updateWizardTotal();
}

function updateWizardTotal() {
    const total = wizardFramePrice + wizardLensPrice;
    document.getElementById('wizardTotalPrice').innerText = total.toLocaleString('vi-VN') + ' đ';
}

function prepareWizardSubmit() {
    if (wizardHasPrescription) {
        const od = document.getElementById('wizardSphOD').value.trim() || '0.00';
        const os = document.getElementById('wizardSphOS').value.trim() || '0.00';
        const cyl = document.getElementById('wizardCylAxis').value.trim() || 'Không loạn';
        const pd = document.getElementById('wizardPD').value.trim() || '62';
        document.getElementById('wizardGhiChuDoMat').value = `OD(Phải): ${od} | OS(Trái): ${os} | Loạn/Trục: ${cyl} | PD: ${pd}mm`;
    } else {
        document.getElementById('wizardGhiChuDoMat').value = 'Kính không độ';
    }
    return true;
}


// =========================================================
// 2. CHỈNH SỬA TRÒNG KÍNH / ĐỘ MẮT TRONG GIỎ HÀNG
// =========================================================
let cartEditFramePrice = 0;

function openCartItemEditModal(item) {
    cartEditFramePrice = parseFloat(item.giaGong || 0);
    document.getElementById('editCartOldKey').value = item.cartKey;
    document.getElementById('editCartTitle').innerText = 'Tùy Chỉnh Gọng & Tròng: ' + item.tenSanPham;
    document.getElementById('editCartFramePriceText').innerText = 'Giá gọng kính: ' + cartEditFramePrice.toLocaleString('vi-VN') + ' đ';

    const rxNote = item.ghiChuDoMat || '';
    let mode = 'frame_only';
    if (item.maTrongKinh) {
        mode = (rxNote && rxNote !== 'Kính không độ') ? 'with_rx' : 'no_rx';
    }

    const radio = document.querySelector(`input[name="loaiNhuCau"][value="${mode}"]`);
    if (radio) radio.checked = true;

    const lensSelect = document.getElementById('editCartLensSelect');
    if (lensSelect && item.maTrongKinh) {
        lensSelect.value = item.maTrongKinh;
    }

    // Parse existing SPH / CYL / PD if present
    document.getElementById('editCartSphOD').value = '';
    document.getElementById('editCartSphOS').value = '';
    document.getElementById('editCartCylAxis').value = '';
    document.getElementById('editCartPD').value = '';

    if (mode === 'with_rx' && rxNote.includes('OD(Phải):')) {
        const mOD = rxNote.match(/OD\(Phải\):\s*([^|]+)/);
        const mOS = rxNote.match(/OS\(Trái\):\s*([^|]+)/);
        const mCyl = rxNote.match(/Loạn\/Trục:\s*([^|]+)/);
        const mPD = rxNote.match(/PD:\s*(\d+)/);
        if (mOD) document.getElementById('editCartSphOD').value = mOD[1].trim();
        if (mOS) document.getElementById('editCartSphOS').value = mOS[1].trim();
        if (mCyl) document.getElementById('editCartCylAxis').value = mCyl[1].trim();
        if (mPD) document.getElementById('editCartPD').value = mPD[1].trim();
    }

    toggleCartEditMode();
    openModal('editCartItemModal', false);
}

function toggleCartEditMode() {
    const mode = document.querySelector('input[name="loaiNhuCau"]:checked')?.value || 'frame_only';
    const rxBox = document.getElementById('editCartRxBox');
    const lensBox = document.getElementById('editCartLensBox');

    if (mode === 'frame_only') {
        if (rxBox) rxBox.style.display = 'none';
        if (lensBox) lensBox.style.display = 'none';
    } else if (mode === 'no_rx') {
        if (rxBox) rxBox.style.display = 'none';
        if (lensBox) lensBox.style.display = 'block';
    } else {
        if (rxBox) rxBox.style.display = 'block';
        if (lensBox) lensBox.style.display = 'block';
    }
    recalcCartEditPrice();
}

function recalcCartEditPrice() {
    const mode = document.querySelector('input[name="loaiNhuCau"]:checked')?.value || 'frame_only';
    let lensPrice = 0;
    if (mode !== 'frame_only') {
        const lensSelect = document.getElementById('editCartLensSelect');
        if (lensSelect && lensSelect.selectedIndex >= 0) {
            lensPrice = parseFloat(lensSelect.options[lensSelect.selectedIndex]?.dataset?.price || 0);
        }
    }
    const total = cartEditFramePrice + lensPrice;
    const totalEl = document.getElementById('editCartNewUnitTotal');
    if (totalEl) totalEl.innerText = total.toLocaleString('vi-VN') + ' đ';
}


// =========================================================
// 3. POPUP THANH TOÁN (COD DUYỆT LUÔN + QR TECHCOMBANK)
// =========================================================
let checkoutRawTotal = 0;
let checkoutDiscount = 0;
let checkoutTimerInterval = null;

function openCheckoutModal(rawTotal) {
    checkoutRawTotal = parseFloat(rawTotal);
    checkoutDiscount = 0;

    fetch('xuly/giohang_action.php?action=lock_stock')
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                alert(data.message);
                return;
            }
            updateCheckoutTotals();
            togglePaymentMethodUI();
            startCheckoutCountdown(15 * 60);
            openModal('checkoutModal', false);
        })
        .catch(() => {
            updateCheckoutTotals();
            togglePaymentMethodUI();
            openModal('checkoutModal', false);
        });
}

function cancelCheckoutModal() {
    if (checkoutTimerInterval) clearInterval(checkoutTimerInterval);
    fetch('xuly/giohang_action.php?action=release_stock');
    closeModal('checkoutModal');
}

function startCheckoutCountdown(seconds) {
    if (checkoutTimerInterval) clearInterval(checkoutTimerInterval);
    let remaining = seconds;
    const displayEl = document.getElementById('checkoutTimerDisplay');

    checkoutTimerInterval = setInterval(() => {
        remaining--;
        if (remaining <= 0) {
            clearInterval(checkoutTimerInterval);
            fetch('xuly/giohang_action.php?action=release_stock');
            alert('Đã hết thời gian 15 phút giữ hàng thanh toán. Số lượng hàng đã được hoàn trả về kho!');
            closeModal('checkoutModal');
            return;
        }
        const m = String(Math.floor(remaining / 60)).padStart(2, '0');
        const s = String(remaining % 60).padStart(2, '0');
        if (displayEl) displayEl.innerText = m + ':' + s;
    }, 1000);
}

function selectSavedVoucherInCheckout(code) {
    const input = document.getElementById('checkoutVoucherInput');
    if (input) {
        input.value = code;
        applyVoucherInCheckout();
    }
}

function applyVoucherInCheckout() {
    const code = (document.getElementById('checkoutVoucherInput')?.value || '').trim();
    const msgEl = document.getElementById('checkoutVoucherMsg');

    if (!code) {
        checkoutDiscount = 0;
        if (msgEl) msgEl.innerText = '';
        updateCheckoutTotals();
        return;
    }

    const formData = new FormData();
    formData.append('action', 'check_voucher');
    formData.append('code', code);
    formData.append('tongTamTinh', checkoutRawTotal);

    fetch('xuly/voucher_action.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            checkoutDiscount = parseFloat(data.soTienGiam);
            if (msgEl) {
                msgEl.style.color = '#065f46';
                msgEl.innerText = data.message;
            }
        } else {
            checkoutDiscount = 0;
            if (msgEl) {
                msgEl.style.color = '#991b1b';
                msgEl.innerText = data.message;
            }
        }
        updateCheckoutTotals();
    });
}

function updateCheckoutTotals() {
    const finalTotal = Math.max(0, checkoutRawTotal - checkoutDiscount);
    const formatted = finalTotal.toLocaleString('vi-VN') + ' đ';

    const subEl = document.getElementById('checkoutSubTotal');
    const discEl = document.getElementById('checkoutDiscountTotal');
    const finalEl = document.getElementById('checkoutFinalTotal');
    const qrAmountEl = document.getElementById('qrTransferAmount');

    if (subEl) subEl.innerText = checkoutRawTotal.toLocaleString('vi-VN') + ' đ';
    if (discEl) discEl.innerText = '-' + checkoutDiscount.toLocaleString('vi-VN') + ' đ';
    if (finalEl) finalEl.innerText = formatted;
    if (qrAmountEl) qrAmountEl.innerText = formatted;
}

function togglePaymentMethodUI() {
    const method = document.querySelector('input[name="phuongThuc"]:checked')?.value || 'Chuyển khoản QR';
    const qrBox = document.getElementById('qrTechcombankBox');
    const submitBtn = document.getElementById('btnSubmitCheckout');

    if (method === 'Chuyển khoản QR') {
        if (qrBox) qrBox.style.display = 'block';
        if (submitBtn) submitBtn.innerText = 'Tôi Đã Chuyển Khoản - Chờ Xác Nhận';
    } else {
        if (qrBox) qrBox.style.display = 'none';
        if (submitBtn) submitBtn.innerText = 'Xác Nhận Đặt Hàng COD (Duyệt Ngay)';
    }
}

