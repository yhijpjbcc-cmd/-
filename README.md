# مزاجي 2026 — نسخة جاهزة للنشر على Railway

## تشغيل Railway

هذه النسخة مضبوطة لتشغيل تطبيق Flask باستخدام Gunicorn (WSGI)، وليس Uvicorn (ASGI).

- ملف `requirements.txt` يحتوي المكتبات المطلوبة، ومنها `gunicorn`.
- ملف `railpack.json` يحدد مزوّد Python وأمر التشغيل `python railway_start.py` ضمن إعدادات Railpack الحالية.
- ملف `railway.json` موجود أيضاً للتوافق مع خدمة Railway الحالية التي كانت تستخدم إعداد التشغيل القديم؛ يفرض أمر التشغيل الصحيح بدلاً منه.
- ملف `railway_start.py` يقرأ المنفذ الذي توفره Railway من المتغير `PORT` ثم يشغّل `app:app` عبر Gunicorn.
- ملف `Procfile` يستخدم مشغّل Railway نفسه كخيار احتياطي.
- فحص الجاهزية مضبوط على `/login`.

**مهم عند رفع المشروع:** يجب أن تكون `app.py` و`requirements.txt` و`railway.json` في جذر المشروع الذي تنشره. هذه الحزمة موضوعة مباشرة في الجذر ولا تحتاج إلى اختيار مجلد فرعي.

## التخزين الدائم

- اربط Railway Volume على المسار `/data`.
- قاعدة البيانات الدائمة: `/data/db.json`.
- ملفات المستخدمين: `/data/USERS/`.
- ملفات PHP: `/data/php_files/`.
- لا تستخدم Wipe Volume ولا تحذف الـVolume عند تحديث الكود.
- إذا كانت `/data/db.json` موجودة، لها الأولوية ولا يستبدلها ملف المشروع.

## متغيرات Railway

ضع القيم السرية في Service → Variables، ولا تضعها داخل ملفات المشروع:

- `BOT_TOKEN` — رمز بوت تيليجرام عند استخدام البوت.
- `BOT_USERNAME` — اسم البوت (اختياري).
- `MAZAGI_DATA_DIR` — اختياري؛ اتركه `/data` عند ربط Volume بهذا المسار.

تمت إزالة رمز البوت الافتراضي من `telegram_bot.py`؛ لذلك يجب ضبط `BOT_TOKEN` في Variables لتشغيل بوت تيليجرام.

## ملاحظة حول أمر التشغيل القديم

إعداد `railpack.json` يحدد أمر التشغيل لخدمات Railpack الجديدة. أما `railway.json` فيساعد على تجاوز إعداد التشغيل القديم في خدمة Railway الحالية؛ Railway يقرأ هذا النوع من الإعدادات للخدمات القديمة حتى 2026-12-31، ثم يتوقف عنه في 2027-01-01. إذا أنشأت خدمة جديدة أو نقلت المشروع بعد ذلك، اجعل Start Command هو `python railway_start.py`. تأكد أيضاً أن Root Directory يشير إلى المجلد الذي يحتوي `railpack.json` و`railway.json` و`app.py` معاً.
