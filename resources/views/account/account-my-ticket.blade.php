{{--
 * wrong-name.blade.php
 * หน้าแสดงรายการบัตรของฉัน
 * @Author 67160000 สมชาย ใจดี
 * @Create Date 28/12/2569
--}}

<div>
    <h1>บัตรของฉัน</h1>
    @foreach ($tickets as $t)
        <p>{{ $t->seat_code }}</p>
    @endforeach
</div>
