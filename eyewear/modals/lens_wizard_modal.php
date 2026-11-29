    <!-- =================================================================
         MODAL B: POPUP CHỌN TRÒNG KÍNH 3 BƯỚC -> THÊM VÀO GIỎ HÀNG
         ================================================================= -->
    <div id="lensWizardModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h3>Cấu Hình Tròng Kính &amp; Độ Mắt - Việt MAC</h3>
                    <p id="wizardProductName" style="font-size:13px; color:#64748b;"></p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('lensWizardModal')">✕</button>
            </div>

            <div class="step-indicator">
                <div class="step-dot active">Bước 1: Nhu cầu</div>
                <div class="step-dot">Bước 2: Độ mắt (SPH/CYL/PD)</div>
                <div class="step-dot">Bước 3: Chọn tròng kính</div>
            </div>

            <!-- BƯỚC 1 -->
            <div id="step1" class="lens-step active">
                <div class="option-box" onclick="goToStep(2, true)">
                    <div>
                        <strong>Kính có độ (Cận / Viễn / Loạn thị)</strong>
                        <p style="font-size:12px; color:#64748b;">Nhập thông số đo mắt cá nhân (Lưu vào KETQUADOMAT)</p>
                    </div>
                    <span>→</span>
                </div>
                <div class="option-box" onclick="goToStep(3, false)">
                    <div>
                        <strong>Kính không độ (Chống ánh sáng xanh / Chống tia UV)</strong>
                        <p style="font-size:12px; color:#64748b;">Chuyển thẳng tới bước chọn tròng bảo vệ mắt</p>
                    </div>
                    <span>→</span>
                </div>
            </div>

            <!-- BƯỚC 2 -->
            <div id="step2" class="lens-step">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Mắt Phải (OD) - Độ cận/viễn (SPH)</label>
                        <input type="text" id="wizardSphOD" placeholder="VD: -2.50">
                    </div>
                    <div class="form-group">
                        <label>Mắt Trái (OS) - Độ cận/viễn (SPH)</label>
                        <input type="text" id="wizardSphOS" placeholder="VD: -2.75">
                    </div>
                    <div class="form-group">
                        <label>Độ loạn (CYL) &amp; Trục (AXIS)</label>
                        <input type="text" id="wizardCylAxis" placeholder="VD: -0.50 / 180">
                    </div>
                    <div class="form-group">
                        <label>Khoảng cách đồng tử (PD - mm)</label>
                        <input type="number" id="wizardPD" placeholder="VD: 62">
                    </div>
                </div>
                <div style="display:flex; justify-content:space-between; margin-top:12px;">
                    <button type="button" class="btn btn-outline" onclick="goToStep(1)">← Quay lại</button>
                    <button type="button" class="btn btn-dark" onclick="goToStep(3)">Tiếp tục chọn tròng →</button>
                </div>
            </div>

            <!-- BƯỚC 3 -->
            <div id="step3" class="lens-step">
                <form action="xuly/giohang_action.php" method="POST" onsubmit="return prepareWizardSubmit()">
                    <input type="hidden" name="action" value="add_to_cart">
                    <input type="hidden" name="maSanPham" id="wizardMaSP">
                    <input type="hidden" name="maTrongKinh" id="wizardMaTrongKinh" value="<?= $dsTrongKinh[0]['maTrongKinh'] ?? '' ?>">
                    <input type="hidden" name="ghiChuDoMat" id="wizardGhiChuDoMat" value="">
                    <input type="hidden" name="soLuong" value="1">

                    <?php foreach ($dsTrongKinh as $idx => $tk): ?>
                        <div class="option-box <?= $idx === 0 ? 'selected' : '' ?>" 
                             onclick="selectLensOption('<?= $tk['maTrongKinh'] ?>', <?= $tk['gia'] ?>, this)">
                            <div>
                                <strong><?= htmlspecialchars($tk['loai']) ?> — Chiết suất <?= $tk['chietSuat'] ?></strong>
                                <p style="font-size:12px; color:#64748b;"><?= htmlspecialchars($tk['tinhNang'] ?? '') ?> (<?= htmlspecialchars($tk['vatLieu'] ?? '') ?>)</p>
                            </div>
                            <strong>+ <?= number_format($tk['gia'], 0, ',', '.') ?> đ</strong>
                        </div>
                    <?php endforeach; ?>

                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-top:18px; padding-top:12px; border-top:1px solid #e2e8f0;">
                        <div>
                            <span style="font-size:13px; color:#64748b;">Tổng cộng (Gọng + Tròng):</span>
                            <h3 id="wizardTotalPrice">0 đ</h3>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <button type="button" class="btn btn-outline" onclick="goToStep(2)">← Quay lại</button>
                            <button type="submit" class="btn btn-dark">🛒 Thêm Vào Giỏ Hàng</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
