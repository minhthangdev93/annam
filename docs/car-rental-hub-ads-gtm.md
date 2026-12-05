# Landing Ads + GTM: Thuê xe hợp đồng

## URL

- Hub: `https://annamdiscovery.vn/thue-xe-hop-dong/`
- Template: `Thuê xe hợp đồng (Hub)`
- Trang loại xe (cùng event form): `/thue-xe-7-cho/`, `/thue-xe-limousine-9-11-cho/`, `/thue-xe-16-cho/`, `/thue-xe-29-cho/`, `/thue-xe-45-cho/`

## Event theme đã bắn (dataLayer)

| Event | Khi nào | Ghi chú |
|-------|---------|---------|
| `car_rental_lead_success` | Form « Nhận báo giá » gửi **thành công** (AJAX OK) | **Primary conversion** Google Ads / Meta |
| `price_table_quote_click` | Bấm CTA từ bảng giá (trang loại xe) | Optional / remarketing |

Call / Zalo site-wide: dùng tracking chung (không cấu trong doc này).

### Payload mẫu `car_rental_lead_success`

```js
{
  event: 'car_rental_lead_success',
  eventCategory: 'car_rental_landing',
  form_id: 'annam-cr-form-hero',       // hoặc annam-cr-form-final
  form_variant: 'hero',                // hero | final
  landing: 'car_rental_hub',
  landing_url: '/thue-xe-hop-dong/',
  vehicle_type: 'limousine-9-11',      // 7-cho | limousine-9-11 | 16-cho | …
  pickup: '…',
  dropoff: '…'
}
```

Theme cũng `gtag('event', 'car_rental_lead_success', …)` nếu `gtag` đã có trên trang, và `CustomEvent` `annam_car_rental_track` trên `document.body`.

---

## GTM — gắn conversion form (bước làm)

### 1. Preview kiểm tra event

1. Mở [GTM Preview](https://tagmanager.google.com/) → Connect `annamdiscovery.vn`.
2. Vào `/thue-xe-hop-dong/`, gửi form thử (SĐT test).
3. Trong GTM Debug: thấy event **`car_rental_lead_success`** sau khi form báo gửi thành công.
4. Mở Data Layer: có `form_id`, `vehicle_type`, `landing_url`.

### 2. Trigger (Custom Event)

- **Type:** Custom Event  
- **Event name:** `car_rental_lead_success`  
- **This trigger fires on:** All Custom Events  
- (Tuỳ chọn) Filter: `Page Path` contains `thue-xe` nếu chỉ đo landing thuê xe.

### 3. Google Ads — Conversion

1. Google Ads → Goals → Conversions → **New conversion** → Website → **Import from GTM** hoặc Manual.  
2. Category gợi ý: **Submit lead form** / Soft conversion.  
3. Count: **One** (hoặc Every nếu muốn đếm mọi lần gửi).  
4. Trong GTM tạo tag:

| Field | Value |
|-------|--------|
| Tag type | Google Ads Conversion Tracking |
| Conversion ID / Label | Lấy từ Ads |
| Trigger | Custom Event `car_rental_lead_success` |

5. Publish container → Ads đợi event / dùng Tag Assistant.

### 4. GA4 (khuyến nghị)

| Field | Value |
|-------|--------|
| Tag type | GA4 Event |
| Event name | `car_rental_lead_success` (hoặc `generate_lead`) |
| Event parameters | `form_id` ← `{{DLV - form_id}}`, `vehicle_type` ← `{{DLV - vehicle_type}}`, `landing_url` ← `{{DLV - landing_url}}` |
| Trigger | Custom Event `car_rental_lead_success` |

Tạo **Data Layer Variables** trước: `form_id`, `form_variant`, `vehicle_type`, `landing_url`, `pickup`, `dropoff`.

### 5. Meta Pixel (nếu chạy FB/IG Ads)

| Field | Value |
|-------|--------|
| Tag type | Meta Pixel / Custom HTML `fbq('track', 'Lead', …)` |
| Standard event | `Lead` (hoặc Custom `CarRentalLead`) |
| Trigger | Custom Event `car_rental_lead_success` |

---

## Anchors sitelinks (Google Ads)

| Sitelink | URL |
|----------|-----|
| Báo giá | `…/thue-xe-hop-dong/#annam-cr-booking` |
| Loại xe | `…/thue-xe-hop-dong/#loai-xe` |
| Bảng giá | `…/thue-xe-hop-dong/#bang-gia` |
| Đội ngũ | `…/thue-xe-hop-dong/#doi-ngu` |
| Uy tín / TK | `…/thue-xe-hop-dong/#uy-tin` |
| FAQ | `…/thue-xe-hop-dong/#faq` |

Final URL chính: hub hoặc trang Limo 9–11 nếu ad group VIP.

---

## QA checklist trước scale

- [ ] GTM Preview thấy `car_rental_lead_success` đúng 1 lần / 1 lần gửi OK  
- [ ] Không fire khi form lỗi / spam / honeypot  
- [ ] Ads conversion status: Recording / Unverified → Active  
- [ ] Form hero + form cuối trang (`final`) đều fire  
- [ ] Call / Zalo conversion riêng (site-wide) không đè nhầm tag form  

## Admin ảnh hub

WP Admin → Trang **Thuê xe hợp đồng** → meta box **Ảnh Landing thuê xe** (hero, why, CTA, QR, gallery uy tín, ảnh thẻ loại xe).  
Đội ngũ: dùng ảnh từ trang `/xe-limousine-ha-noi-ha-long/` (đổi ở admin trang Hạ Long).
