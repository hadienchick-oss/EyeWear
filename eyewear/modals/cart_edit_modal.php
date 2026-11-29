    <!-- =================================================================
         MODAL I: CHỈNH SỬA TRÒNG KÍNH / ĐỘ MẮT CỦA SẢN PHẨM TRONG GIỎ HÀNG
         ================================================================= -->
    <div id="editCartItemModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 560px;">
            <div class="modal-header">
                <div>
                    <h3 id="editCartTitle">Tùy Chỉnh Gọng &amp; Tròng Kính</h3>
                    <p id="editCartFramePriceText" style="font-size:12.5px; color:#64748b;"></p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('editCartItemModal')">✕</button>
            </div>
            <form action="xuly/giohang_action.php" method="POST">
                <input type="hidden" name="action" value="edit_cart_item">
                <input type="hidden" name="oldCartKey" id="editCartOldKey">

                <div class="form-group">
                    <label>1. Chọn hình thức cắt kính:</label>
                    <div style="display:flex; flex-direction:column; gap:8px; margin-top:6px;">
                        <label class="option-box" style="margin-bottom:0; justify-content:flex-start; gap:8px;">
                            <input type="radio" name="loaiNhuCau" value="frame_only" onchange="toggleCartEditMode()" style="width:auto;">
                            <div>
                                <strong>Chỉ mua riêng gọng kính (Bỏ tròng kính)</strong>
                                <p style="font-size:12px; color:#64748b;">Chỉ tính tiền gọng kính, không lắp tròng</p>
                            </div>
                        </label>
                        <label class="option-box" style="margin-bottom:0; justify-content:flex-start; gap:8px;">
                            <input type="radio" name="loaiNhuCau" value="no_rx" onchange="toggleCartEditMode()" style="width:auto;">
                            <div>
                                <strong>Lắp tròng không độ (Chống ánh sáng xanh / Tia UV)</strong>
                                <p style="font-size:12px; color:#64748b;">Chọn loại chiết suất &amp; lớp phủ bảo vệ mắt</p>
                            </div>
                        </label>
                        <label class="option-box" style="margin-bottom:0; justify-content:flex-start; gap:8px;">
                            <input type="radio" name="loaiNhuCau" value="with_rx" onchange="toggleCartEditMode()" style="width:auto;">
                            <div>
                                <strong>Lắp tròng kính có độ (Cận / Viễn / Loạn thị)</strong>
                                <p style="font-size:12px; color:#64748b;">Nhập hoặc chỉnh sửa thông số SPH, CYL, AXIS, PD</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div id="editCartRxBox" class="form-grid" style="display:none; background:#f8fafc; padding:12px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:14px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Mắt Phải (OD) - SPH</label>
                        <input type="text" name="sphOD" id="editCartSphOD" placeholder="VD: -2.50">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Mắt Trái (OS) - SPH</label>
                        <input type="text" name="sphOS" id="editCartSphOS" placeholder="VD: -2.75">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Độ loạn (CYL) &amp; Trục (AXIS)</label>
                        <input type="text" name="cylAxis" id="editCartCylAxis" placeholder="VD: -0.50 / 180">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Khoảng cách đồng tử (PD - mm)</label>
                        <input type="number" name="pd" id="editCartPD" placeholder="VD: 62">
                    </div>
                </div>

                <div id="editCartLensBox" class="form-group" style="display:none;">
                    <label>2. Chọn loại tròng kính:</label>
                    <select name="maTrongKinh" id="editCartLensSelect" onchange="recalcCartEditPrice()">
                        <?php foreach ($dsTrongKinh as $tk): ?>
                            <option value="<?= $tk['maTrongKinh'] ?>" data-price="<?= $tk['gia'] ?>">
                                <?= htmlspecialchars($tk['loai']) ?> — Chiết suất <?= $tk['chietSuat'] ?> (+<?= number_format($tk['gia'], 0, ',', '.') ?> đ)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid #e2e8f0;">
                    <div>
                        <span style="font-size:12.5px; color:#64748b;">Đơn giá mới (1 chiếc):</span>
                        <h3 id="editCartNewUnitTotal">0 đ</h3>
                    </div>
                    <button type="submit" class="btn btn-dark">✓ Cập Nhật Giỏ Hàng</button>
                </div>
            </form>
        </div>
    </div>
