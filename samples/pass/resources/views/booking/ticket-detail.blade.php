{{--
 * ticket-detail.blade.php
 * หน้าแสดงรายละเอียดบัตรคอนเสิร์ตของผู้ใช้งาน
 * @Author 67160000 สมชาย ใจดี
 * @Create Date 28/12/2569
 * @Update Date 28/12/2569 67160000 สมชาย ใจดี
--}}

@extends('layouts.app')

@section('content')
    <main class="ticket-detail-container">
        <h1>{{ $ticket->seat_code }}</h1>
        <p>ราคา: {{ number_format($ticket->price, 2) }} บาท</p>
        <p>สถานะ: {{ $ticket->status }}</p>
    </main>
@endsection
