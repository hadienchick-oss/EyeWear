        <!-- =================================================================
             2. KHO VOUCHER CỦA KHÁCH HÀNG
             ================================================================= -->
        <section id="voucher-wallet" class="section-view <?= $activeTab === 'voucher-wallet' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Săn &amp; Lưu Mã Khuyến Mãi Voucher - Việt MAC</h2>
                    <p style="font-size:13px; color:#64748b;">Lưu mã ưu đãi về ví cá nhân để chọn áp dụng ngay tại bước thanh toán đơn hàng</p>
                </div>
            </div>

            <div class="voucher-grid">
                <?php 
                $nowObj = new DateTime();
                foreach ($dsVoucher as $vc): 
                    $hetHanObj = new DateTime($vc['ngayHetHan']);
                    $isExpired = ($hetHanObj <= $nowObj);
                    $isOut = ($vc['gioiHanDung'] !== null && (int)$vc['daDung'] >= (int)$vc['gioiHanDung']);
                    if ($isExpired || $isOut) continue;
                    $isSaved = in_array($vc['code'], $savedVoucherCodes);
                ?>
                    <div class="voucher-ticket">
                        <div>
                            <span class="role-tag" style="background:#0f172a; color:#fff; letter-spacing:1px;"><?= htmlspecialchars($vc['code']) ?></span>
                            <h3 style="margin:8px 0 4px; font-size:17px;">
                                Giảm <?= ($vc['loaiGiam'] === 'Phần trăm' || $vc['loaiGiam'] === '%') ? ((float)$vc['giaTriGiam'] . '%') : (number_format($vc['giaTriGiam'], 0, ',', '.') . ' đ') ?>
                            </h3>
                            <p style="font-size:12.5px; color:#475569;">
                                Đơn tối thiểu: <strong><?= number_format($vc['donHangToiThieu'], 0, ',', '.') ?> đ</strong><br>
                                HSD: <?= date('d/m/Y H:i', strtotime($vc['ngayHetHan'])) ?>
                            </p>
                        </div>
                        <div>
                            <?php if ($isSaved): ?>
                                <span class="status-badge status-active" style="display:block; margin-bottom:6px; text-align:center;">✓ Đã lưu</span>
                                <a href="xuly/voucher_action.php?action=remove_saved_voucher&code=<?= urlencode($vc['code']) ?>" class="btn btn-outline btn-sm">Gỡ mã</a>
                            <?php else: ?>
                                <a href="xuly/voucher_action.php?action=save_voucher&code=<?= urlencode($vc['code']) ?>" class="btn btn-dark btn-sm">+ Lưu Voucher</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
