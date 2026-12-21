<x-mail::message>
# รหัส OTP ของคุณ

กรุณาใช้รหัส OTP ด้านล่างเพื่อรีเซ็ตรหัสผ่าน:

<x-mail::panel>
<div style="text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 8px;">
{{ $otp }}
</div>
</x-mail::panel>

รหัสนี้จะหมดอายุใน **10 นาที**

หากคุณไม่ได้ร้องขอการรีเซ็ตรหัสผ่าน กรุณาเพิกเฉยอีเมลนี้

ขอบคุณครับ,<br>
{{ config('app.name') }}
</x-mail::message>
