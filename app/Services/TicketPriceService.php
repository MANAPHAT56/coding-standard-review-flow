<?php

/**
 * TicketPriceService
 * บริการคำนวณราคารวม ส่วนลด และภาษีมูลค่าเพิ่มสำหรับบัตรคอนเสิร์ต
 * Author : 67160000 สมชาย ใจดี
 * Created : 28/12/2569
 * Updated : 28/12/2569 67160000 สมชาย ใจดี
 */

namespace App\Services;

use InvalidArgumentException;

class TicketPriceService
{
    private const VAT_RATE = 0.07;

    private const MAX_DISCOUNT_PERCENT = 50.0;

    private const PERCENT_DIVISOR = 100.0;

    /**
     * calculateTotalPrice($tickets, $discountPercent)
     * คำนวณยอดชำระสุทธิจากรายการบัตรคอนเสิร์ตหลังหักส่วนลดและรวมภาษี
     *
     * @param array<int, array{price: float|int}> $tickets รายการบัตรที่ต้องการคำนวณราคา
     * @param float $discountPercent เปอร์เซ็นต์ส่วนลด (0 ถึง 50)
     * @return float ยอดชำระสุทธิที่ปัดเศษทศนิยม 2 ตำแหน่ง
     * @throws InvalidArgumentException เมื่อส่วนลดอยู่นอกช่วงที่อนุญาตหรือราคาบัตรติดลบ
     */
    public function calculateTotalPrice(array $tickets, float $discountPercent = 0.0): float
    {
        /* --- Start: Ticket Price Calculation --- */
        $this->validateDiscountPercent($discountPercent);

        $subtotalAmount = $this->calculateSubtotal($tickets);
        $discountAmount = $subtotalAmount * ($discountPercent / self::PERCENT_DIVISOR);
        $priceAfterDiscount = $subtotalAmount - $discountAmount;
        $vatAmount = $priceAfterDiscount * self::VAT_RATE;

        return round($priceAfterDiscount + $vatAmount, 2);
        /* --- End: Ticket Price Calculation --- */
    }

    /**
     * calculateSubtotal($tickets)
     * รวมราคาบัตรทั้งหมดก่อนหักส่วนลดและภาษีมูลค่าเพิ่ม
     *
     * @param array<int, array{price: float|int}> $tickets รายการบัตรทั้งหมด
     * @return float ราคารวมก่อนส่วนลด
     * @throws InvalidArgumentException เมื่อพบราคาบัตรที่มีค่าติดลบ
     */
    private function calculateSubtotal(array $tickets): float
    {
        $subtotalAmount = 0.0;

        foreach ($tickets as $ticket) {
            $ticketPrice = (float) ($ticket['price'] ?? 0);

            if ($ticketPrice < 0) {
                throw new InvalidArgumentException('ราคาบัตรคอนเสิร์ตต้องไม่น้อยกว่า 0 บาท');
            }

            $subtotalAmount += $ticketPrice;
        }

        return $subtotalAmount;
    }

    /**
     * validateDiscountPercent($discountPercent)
     * ตรวจสอบว่าเปอร์เซ็นต์ส่วนลดอยู่ในช่วงที่ระบบอนุญาต
     *
     * @param float $discountPercent เปอร์เซ็นต์ส่วนลดที่ต้องการตรวจสอบ
     * @return void
     * @throws InvalidArgumentException เมื่อเปอร์เซ็นต์ส่วนลดไม่อยู่ในช่วง 0 ถึง 50
     */
    private function validateDiscountPercent(float $discountPercent): void
    {
        if ($discountPercent < 0 || $discountPercent > self::MAX_DISCOUNT_PERCENT) {
            throw new InvalidArgumentException(
                'เปอร์เซ็นต์ส่วนลดต้องอยู่ระหว่าง 0 ถึง ' . self::MAX_DISCOUNT_PERCENT
            );
        }
    }
}
