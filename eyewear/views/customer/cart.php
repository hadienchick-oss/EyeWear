        <!-- =================================================================
             3. GIỎ HÀNG CỦA BẠN
             ================================================================= -->
        <section id="cart-view" class="section-view <?= $activeTab === 'cart-view' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Giỏ Hàng Của Bạn</h2>
                    <p style="font-size:13px; color:#64748b;">Kiểm tra gọng kính, tròng kính cấu hình và nhấn Thanh toán để hoàn tất đơn hàng</p>
                </div>
                <button class="btn btn-outline" onclick="switchTab('shop-view')">← Tiếp tục mua sắm</button>
            </div>

            <?php if (empty($cartItems)): ?>
                <div class="card" style="padding:40px; text-align:center;">
                    <p style="color:#64748b; margin-bottom:14px;">Giỏ hàng của bạn hiện đang trống.</p>
                    <button class="btn btn-dark" onclick="switchTab('shop-view')">Khám Phá Bộ Sưu Tập Kính</button>
                </div>
            <?php else: ?>
                <div class="card" style="margin-bottom:20px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Sản Phẩm</th>
                                <th>Cấu Hình Tròng &amp; Độ Mắt</th>
                                <th>Đơn Giá</th>
                                <th>Số Lượng</th>
                                <th>Thành Tiền</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): 
                                $unitPrice = (float)$item['giaGong'] + (float)$item['giaTrong'];
                                $lineTotal = $unitPrice * (int)$item['soLuong'];
                            ?>
                            <tr>
                                <td data-label="Sản Phẩm">
                                    <div class="cart-item-clickable" style="display:flex; align-items:center; gap:10px;" 
                                         title="Nhấn để chỉnh sửa tròng kính hoặc đổi sang chỉ mua gọng"
                                         onclick='openCartItemEditModal(<?= json_encode($item, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                        <img src="<?= !empty($item['hinhAnh']) ? 'images/anh_sp/' . htmlspecialchars($item['hinhAnh']) : 'https://via.placeholder.com/80x50?text=MAC' ?>" class="thumb-img" alt="">
                                        <div>
                                            <strong><?= htmlspecialchars($item['tenSanPham']) ?></strong> <span style="font-size:11.5px; color:#2563eb; font-weight:600;">(✏️ Đổi tròng)</span><br>
                                            <small style="color:#64748b;">Gọng: <?= number_format($item['giaGong'], 0, ',', '.') ?> đ</small>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Cấu Hình Tròng" style="font-size:12.5px;">
                                    <strong><?= htmlspecialchars($item['tenTrong']) ?></strong><br>
                                    <?php if (!empty($item['ghiChuDoMat'])): ?>
                                        <span style="color:#0369a1;">Thông số: <?= htmlspecialchars($item['ghiChuDoMat']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Đơn Giá"><?= number_format($unitPrice, 0, ',', '.') ?> đ</td>
                                <td data-label="Số Lượng">
                                    <form action="xuly/giohang_action.php" method="POST" style="display:inline-flex; gap:4px; align-items:center;">
                                        <input type="hidden" name="action" value="update_qty">
                                        <input type="hidden" name="cartKey" value="<?= htmlspecialchars($item['cartKey']) ?>">
                                        <input type="number" name="soLuong" value="<?= (int)$item['soLuong'] ?>" min="1" max="50" style="width:62px; padding:5px 8px; border:1px solid #cbd5e1; border-radius:6px;">
                                        <button type="submit" class="btn btn-outline btn-sm">Cập nhật</button>
                                    </form>
                                </td>
                                <td data-label="Thành Tiền"><strong><?= number_format($lineTotal, 0, ',', '.') ?> đ</strong></td>
                                <td data-label="Xóa">
                                    <a href="xuly/giohang_action.php?action=remove_item&key=<?= urlencode($item['cartKey']) ?>" class="btn btn-danger btn-sm">Xóa</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card" style="padding:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                    <div>
                        <span style="font-size:14px; color:#64748b;">Tổng tạm tính giỏ hàng:</span>
                        <h2 style="font-size:24px; color:#0f172a;"><?= number_format($cartRawTotal, 0, ',', '.') ?> đ</h2>
                    </div>
                    <button type="button" class="btn btn-dark" style="padding:12px 24px; font-size:15px;"
                            onclick="openCheckoutModal(<?= $cartRawTotal ?>)">
                        Tiến Hành Thanh Toán →
                    </button>
                </div>
            <?php endif; ?>
        </section>
