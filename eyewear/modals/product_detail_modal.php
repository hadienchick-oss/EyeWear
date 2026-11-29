    <!-- =================================================================
         MODAL A: BẢN CHI TIẾT SẢN PHẨM KHI ẤN VÀO SẢN PHẨM
         ================================================================= -->
    <div id="productDetailModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 850px;">
            <div class="modal-header">
                <div>
                    <span id="detailBrand" class="product-brand">Việt MAC</span>
                    <h3 id="detailName" style="font-size:20px;">Tên sản phẩm</h3>
                </div>
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('productDetailModal')">✕</button>
            </div>

            <div class="detail-grid">
                <div>
                    <img id="detailMainImg" src="" style="width:100%; height:250px; object-fit:contain; border:1px solid #e2e8f0; border-radius:10px; background:#f8fafc; padding:10px;" alt="">
                    <div id="detailThumbs" class="product-thumbs" style="margin-top:10px; justify-content:flex-start; flex-wrap:wrap;"></div>
                </div>

                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; margin-bottom:8px;">
                        <span id="detailRating" style="font-weight:700; color:#d97706; font-size:13.5px;">★ 5.0</span>
                        <span id="detailStockBadge" class="status-badge status-active">Còn hàng</span>
                    </div>
                    <div class="detail-price-brand-row">
                        <h2 id="detailPrice" style="font-size:24px; color:#0f172a; margin:0;">0 đ</h2>
                        <button type="button" id="detailBrandIconBtn" class="brand-icon-trigger" title="Nhấn vào logo để xem tất cả kính của thương hiệu này">
                            <img id="detailBrandLogo" src="" alt="Logo">
                            <span id="detailBrandFallback" class="brand-icon-fallback" style="display:none;">MAC</span>
                        </button>
                    </div>
                    <p id="detailBrandDesc" style="font-size:12px; color:#64748b; margin-bottom:8px;"></p>

                    <p id="detailDesc" style="font-size:13px; color:#475569; margin-bottom:12px;"></p>

                    <h4 style="font-size:13px; text-transform:uppercase; color:#334155; margin-bottom:6px;">📋 Bảng Thông Số Kỹ Thuật Chi Tiết</h4>
                    <table class="detail-spec-table">
                        <tr><td><strong>Mã sản phẩm:</strong></td><td id="specMaSP">-</td><td><strong>Thương hiệu:</strong></td><td id="specBrand">-</td></tr>
                        <tr><td><strong>Kích thước khung:</strong></td><td id="specSize">M</td><td><strong>Màu sắc:</strong></td><td id="specColor">Đen</td></tr>
                        <tr><td><strong>Chất liệu:</strong></td><td id="specMaterial">Titanium</td><td><strong>Giới tính:</strong></td><td id="specGender">Unisex</td></tr>
                        <tr><td><strong>Rộng khung:</strong></td><td id="specFrameWidth">140 mm</td><td><strong>Rộng cầu mũi:</strong></td><td id="specBridgeWidth">18 mm</td></tr>
                        <tr><td><strong>Rộng thấu kính:</strong></td><td id="specLensWidth">52 mm</td><td><strong>Cao ống kính:</strong></td><td id="specLensHeight">42 mm</td></tr>
                        <tr><td><strong>Dài càng kính:</strong></td><td colspan="3" id="specTempleLength">145 mm</td></tr>
                    </table>

                    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:14px;">
                        <form action="xuly/giohang_action.php" method="POST" style="flex:1; min-width:170px;">
                            <input type="hidden" name="action" value="add_to_cart">
                            <input type="hidden" name="maSanPham" id="detailFrameOnlyMaSP">
                            <input type="hidden" name="maTrongKinh" value="">
                            <input type="hidden" name="soLuong" value="1">
                            <button type="submit" id="btnDetailAddFrame" class="btn btn-outline" style="width:100%;">
                                🛒 Mua Riêng Gọng Kính
                            </button>
                        </form>

                        <button type="button" id="btnDetailSelectLens" class="btn btn-dark" style="flex:1.2; min-width:190px;">
                            👓 Chọn Tròng Kính Có Độ
                        </button>
                    </div>
                </div>
            </div>

            <!-- Khu vực Đánh giá sản phẩm (DANHGIA) -->
            <div style="margin-top:20px; padding-top:16px; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:10px;">Đánh Giá Từ Khách Hàng</h4>
                <div id="detailReviewList" style="max-height:150px; overflow-y:auto; margin-bottom:12px;"></div>

                <?php if ($maKhachHienTai): ?>
                <form action="xuly/donhang_action.php" method="POST" style="display:flex; gap:8px; flex-wrap:wrap;">
                    <input type="hidden" name="action" value="submit_review">
                    <input type="hidden" name="maSanPham" id="reviewMaSP">
                    <select name="sao" style="padding:8px; border:1px solid #cbd5e1; border-radius:8px;">
                        <option value="5">5 ★ (Tuyệt vời)</option>
                        <option value="4">4 ★ (Tốt)</option>
                        <option value="3">3 ★ (Bình thường)</option>
                        <option value="2">2 ★ (Tệ)</option>
                        <option value="1">1 ★ (Rất tệ)</option>
                    </select>
                    <input type="text" name="binhLuan" placeholder="Viết nhận xét của bạn về mẫu kính này..." style="flex:1; min-width:200px; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px;" required>
                    <button type="submit" class="btn btn-dark btn-sm">Gửi Đánh Giá</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
