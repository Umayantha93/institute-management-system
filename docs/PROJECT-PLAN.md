# Tuition management system — project plan

Version 1.1 · 26 December 2026

This document is the working plan for the Sri Lankan tuition institute platform. It follows `Tuition-Institute-Project-Plan.pdf` and adds the parent-contact rule required for payment notices.

UI screens follow the Rosterly mockups in `docs/ui-templates/`.

## Stack

- Laravel 13
- Inertia 3
- React 19
- TypeScript
- Tailwind CSS 4
- shadcn/ui

## Product rule added in v1.1

### Parent name and mobile number at student registration

When a student is created, the registrar **must** record:

1. **Parent / guardian name**
2. **Parent / guardian mobile number**

These fields are required. Registration cannot complete without them.

The mobile number is stored so that, **when a payment is posted**, the system can notify the parent by:

- **SMS**, using the stored mobile number, or
- a **WhatsApp link** (`https://wa.me/94XXXXXXXXX?text=...`) with a pre-filled receipt message.

A missed SMS or WhatsApp notice must never roll back the payment. The receipt stays posted even if the parent message is not sent.

Siblings may share the same parent mobile number. Search at registration still uses admission number, student name, or parent phone.

Adult students may record their own name and mobile as the contact, with relationship `Self`.

### Payment notice content

After a receipt is posted, the cashier sees:

- Parent name
- Parent mobile
- SMS text
- WhatsApp send link

The notice includes the student name, receipt number, amount paid, and remaining balance.

## First-release scope

An institute can run a full tuition month:

1. Register a student with parent name and mobile, enrol in one or more classes, and issue one QR card per enrolment.
2. Scan cards at the gate and keep a session register.
3. Collect fees, split teacher and institute shares, and notify the parent.
4. Show teachers their schedule, roster, and earnings.
5. Bill the platform LKR 50 per paying student per institute per month.

## Roles

| Action                          | Super admin   | Owner       | Employee | Teacher     |
| ------------------------------- | ------------- | ----------- | -------- | ----------- |
| Manage institutes and plans     | Yes           | Own profile | No       | No          |
| Manage students and classes     | No            | Yes         | Grant    | Roster view |
| Scan and record entrance        | No            | Yes         | Grant    | No          |
| Collect fees and issue receipts | No            | Yes         | Grant    | No          |
| Read financial reports          | Platform only | Yes         | Grant    | Own ledger  |

## Student registration

Registration is one transaction: student, parent contact, selected enrolments, first charges, and card records.

Required student fields:

- Full name
- Admission number
- Grade
- At least one class

Required parent fields:

- Parent / guardian name
- Mobile number
- Preferred language
- Relationship

## Money

- Monthly charges per enrolment.
- Cash posts immediately. Bank transfers stay pending until verified.
- Teacher share is calculated on confirmed collections. Default split is 75% teacher / 25% institute.
- Platform fee is LKR 50 per distinct paying student per institute per service month.

## UI templates

| Screen               | Template                                        |
| -------------------- | ----------------------------------------------- |
| Institute overview   | `docs/ui-templates/01-Dashboard.png`            |
| Student registration | `docs/ui-templates/02-Student-registration.png` |
| QR attendance        | `docs/ui-templates/03-QR-attendance.png`        |
| Payments             | `docs/ui-templates/04-Payments.png`             |
| Teacher schedule     | `docs/ui-templates/05-Teacher-schedule.png`     |
| Platform billing     | `docs/ui-templates/06-Platform-billing.png`     |

The registration template already shows guardian name and mobile. Version 1.1 makes those fields mandatory and connects them to the payment notice.
