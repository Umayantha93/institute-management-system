# Parent contact and payment notices

## Why this exists

Institutes need to tell a parent when a fee is paid. The parent is often not at the desk. The reliable contact is the parent name and mobile number captured at registration.

## Registration rule

Creating a student requires:

- Parent / guardian name
- Parent / guardian mobile number

Optional supporting fields:

- Relationship (Mother, Father, Guardian, Self)
- Preferred language (Sinhala, Tamil, English)

If the parent name or mobile is missing, the student is not created.

## After payment

When a receipt is posted:

1. The payment is saved first.
2. The system prepares an SMS body and a WhatsApp link for the stored parent mobile.
3. The cashier can open WhatsApp with the message already filled in, or copy the SMS text.
4. The notice is logged against the receipt.

If the parent cannot be reached, the payment is still valid.

## Message example

```
Apex Institute: Payment received for Nethmi Perera.
Receipt REC-0142. Paid LKR 2,000. Balance LKR 0.
Thank you.
```

WhatsApp link format:

```
https://wa.me/94775550182?text=<urlencoded message>
```

Sri Lankan numbers are stored in international form without spaces, starting with `94`.
