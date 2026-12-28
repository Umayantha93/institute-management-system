# Rosterly — tuition management system

Multi-tenant tuition operations for Sri Lankan institutes: student registration, QR class cards, attendance, fee collection, teacher shares, and platform billing.

## Documentation

- [Project plan](docs/PROJECT-PLAN.md) — includes the parent name and mobile requirement
- [Parent payment notices](docs/PARENT-PAYMENT-NOTICES.md)
- Original brief: [Tuition-Institute-Project-Plan.pdf](docs/Tuition-Institute-Project-Plan.pdf)
- UI templates: [docs/ui-templates](docs/ui-templates)

## Parent contact rule

Creating a student requires **parent name** and **parent mobile number**. After a payment is posted, the system prepares an SMS and a WhatsApp link for that parent. A missed notice does not roll back the payment.

## Local setup

The app is served by Flock at [http://tuition-management-system.test](http://tuition-management-system.test).

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Demo logins (password: `password`):

- Institute admin: `tharindu.w@apex.lk`
- Teacher: `kasun@apex.lk`
- Platform admin: `tharindu@rosterly.lk`
