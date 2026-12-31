/**
 * formatTicketPrice(price)
 * แปลงตัวเลขราคาบัตรคอนเสิร์ตให้อยู่ในรูปแบบสกุลเงินบาท
 * Author : 67160000 สมชาย ใจดี
 * Created : 28/12/2569
 * Updated : 28/12/2569 67160000 สมชาย ใจดี
 */

const DEFAULT_CURRENCY = 'THB';
const DECIMAL_PLACES = 2;

export function formatTicketPrice(price) {
    // ตรวจสอบให้แน่ใจว่าค่าที่รับเข้ามาเป็นตัวเลขที่ใช้งานได้
    if (typeof price !== 'number' || Number.isNaN(price) || price < 0) {
        throw new RangeError('ราคาบัตรต้องเป็นตัวเลขที่ไม่น้อยกว่า 0');
    }

    return new Intl.NumberFormat('th-TH', {
        style: 'currency',
        currency: DEFAULT_CURRENCY,
        minimumFractionDigits: DECIMAL_PLACES,
        maximumFractionDigits: DECIMAL_PLACES,
    }).format(price);
}
