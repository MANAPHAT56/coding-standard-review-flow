<?php

/**
 * Ticket
 * ข้อมูลบัตรคอนเสิร์ตในระบบจองบัตร
 * Author : 67160000 สมชาย ใจดี
 * Created : 28/12/2569
 * Updated : 28/12/2569 67160000 สมชาย ใจดี
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    /**
     * สถานะบัตรที่เปิดให้จอง
     */
    public const STATUS_AVAILABLE = 'available';

    /**
     * สถานะบัตรที่ถูกจองแล้ว
     */
    public const STATUS_BOOKED = 'booked';

    /**
     * ชื่อตารางฐานข้อมูลที่เชื่อมกับโมเดลนี้
     */
    protected $table = 'tickets';

    /**
     * ฟิลด์ที่อนุญาตให้บันทึกข้อมูลแบบ Mass Assignment
     */
    protected $fillable = [
        'concert_id',
        'seat_code',
        'price',
        'status',
    ];

    /**
     * isAvailable()
     * ตรวจสอบว่าบัตรใบนี้ยังว่างและสามารถจองได้หรือไม่
     *
     * @return bool คืนค่า true เมื่อสถานะบัตรยังว่าง
     */
    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    /**
     * markAsBooked()
     * เปลี่ยนสถานะบัตรเป็นถูกจองแล้วและบันทึกข้อมูลลงฐานข้อมูล
     *
     * @return bool คืนค่า true เมื่อบันทึกสถานะสำเร็จ
     * @throws \RuntimeException เมื่อบัตรถูกจองไปแล้ว
     */
    public function markAsBooked(): bool
    {
        if (! $this->isAvailable()) {
            throw new \RuntimeException('ไม่สามารถจองได้ เนื่องจากบัตรถูกจองไปแล้ว');
        }

        // เปลี่ยนสถานะก่อนบันทึกลงฐานข้อมูล
        $this->status = self::STATUS_BOOKED;

        return $this->save();
    }
}
