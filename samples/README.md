# ไฟล์ตัวอย่างสำหรับทดสอบการตรวจ Coding Standard

โฟลเดอร์นี้มีไว้สำหรับทดลองเปิด Pull Request และดูผลจาก `.github/workflows/ai-code-review.yml` และ `coding-standard.md`

> เมื่อใช้งานจริงบนโปรเจกต์ทีม สามารถลบโฟลเดอร์ `samples/` ทิ้ง หรือเก็บไว้เป็น Reference ก็ได้

## 1. ชุดที่ควรผ่าน (`samples/pass/`)

| ไฟล์ | ประเภท | กฎหลักที่ปฏิบัติตาม |
|---|---|---|
| `samples/pass/app/Models/Ticket.php` | Model | 3.1.2, 3.6.1, 3.6.2, 4.2, 4.6, 4.8 |
| `samples/pass/app/Services/TicketPriceService.php` | Service | 3.2.3, 3.3.1–3.3.2, 3.3.4, 3.4.1, 3.6.1, 3.6.2, 3.6.6, 4.6, 4.8 |
| `samples/pass/resources/views/booking/ticket-detail.blade.php` | Blade | 3.1.3, 3.2.2, 3.6.4 |
| `samples/pass/resources/js/formatTicketPrice.js` | Utility JS | 3.2.1, 3.6.3, 4.6, 4.8 |

## 2. ชุดที่ตั้งใจให้ไม่ผ่าน (`samples/fail/`)

| ไฟล์ | ปัญหาที่ตั้งใจใส่ไว้ (เฉลย) |
|---|---|
| `samples/fail/app/Http/Controllers/ticketController.php` | `3.1.1` ชื่อไฟล์ขึ้นต้นตัวเล็ก, ความสอดคล้องชื่อไฟล์/หัวไฟล์/คลาสไม่ตรงกัน (`ticketController.php` / `WrongHeaderName` / `ConcertTicketController`), `3.6.1` หัวไฟล์ขาด `Author`/`Created`/`Updated`, `3.6.2` ไม่มี PHPDoc ในทุกฟังก์ชัน, `3.3.1–3.3.2` / `4.3` ชื่อฟังก์ชัน `get_list` ไม่เป็น camelCase, `3.4.1` ตัวแปร `$total_price` ไม่เป็น camelCase, `4.2` ชื่อย่อไม่สื่อความ (`$cnt`, `$tmp`, `$x`, `calc`, `$a`, `$b`, `$res`), `3.3.4` ใช้ `$i` และ `$t` แทนเอกพจน์ `$ticket`, `4.6` Magic Number (`0.07`, `500`, `10`), `4.7` คำนวณ VAT ซ้ำ, `4.8` `catch` ว่างเปล่าและ Error message `'err'` ไม่บอกสาเหตุ |
| `samples/fail/resources/views/account/account-my-ticket.blade.php` | `3.1.3` ชื่อไฟล์ซ้ำชื่อโฟลเดอร์ `account/`, `3.6.4` บรรทัดที่ 2 ของหัวไฟล์ไม่ตรงชื่อไฟล์จริงและไม่มี `@Update Date`, `3.3.4` ใช้ `$t` ใน `foreach` |
| `samples/fail/resources/js/FormatHelper.js` | `3.2.1` ชื่อไฟล์ Utility ใช้ PascalCase แทน camelCase, `3.6.3` ไม่มีหัวไฟล์, `4.2` ชื่อฟังก์ชัน `calc_fee` ไม่เป็น camelCase และพารามิเตอร์ `x` ไม่สื่อความ, `4.6` Magic Number (`0.07`, `20`) |

## 3. วิธีลองเล่นบน GitHub

1. **ทดสอบเคสผ่าน**: สร้าง Branch เช่น `feature/test-standard-pass` แล้วเพิ่มเฉพาะไฟล์ใน `samples/pass/` → เปิด PR เข้า `main` หรือ `develop`
2. **ทดสอบเคสไม่ผ่าน**: สร้าง Branch เช่น `feature/test-standard-fail` แล้วเพิ่มเฉพาะไฟล์ใน `samples/fail/` → เปิด PR เข้า `main` หรือ `develop`
3. **ทดสอบ Branch Name ไม่ผ่าน (CI)**: สร้าง Branch ชื่อ `Test_Bad_Branch` → เปิด PR เข้า `main` หรือ `develop` เพื่อดู step `Validate branch name` ใน `ci.yml` แจ้ง Error

## 4. วิธีลองรันสคริปต์ AI Review บนเครื่อง (ไม่บังคับ)

หากมี API key ที่รองรับ OpenAI-compatible Chat Completions API สามารถสร้างไฟล์ diff แล้วรันใน PowerShell ได้:

```powershell
# ตัวอย่างเมื่ออยู่ใน git repo แล้ว
git diff --no-ext-diff --unified=5 main...HEAD | Out-File -Encoding utf8 pr.diff

$env:AI_BASE_URL = "https://api.openai.com/v1"
$env:AI_MODEL = "<ชื่อโมเดล>"
$env:AI_API_KEY = "<api-key>"
$env:DIFF_FILE = "pr.diff"
$env:STANDARD_FILE = "coding-standard.md"
$env:REPORT_FILE = "ai-review.md"
$env:REVIEW_OUTPUT_FILE = "review-output"

python .github/scripts/ai_review.py
Get-Content ai-review.md
```
