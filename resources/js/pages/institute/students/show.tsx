import { Head, Link } from '@inertiajs/react';

type Props = {
    student: {
        id: number;
        full_name: string;
        admission_no: string;
        grade: string;
        parent_name: string;
        parent_mobile: string;
        parent_relationship: string;
        parent_locale: string;
        cards: {
            id: number;
            class: string;
            serial: string | null;
            token: string | null;
            qr: string | null;
            balance: string;
        }[];
    };
};

export default function StudentShow({ student }: Props) {
    return (
        <>
            <Head title={student.full_name} />
            <div className="mb-6 flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-semibold">
                        {student.full_name}
                    </h1>
                    <p className="text-sm text-slate-500">
                        {student.admission_no} · {student.grade}
                    </p>
                </div>
                <Link
                    href="/payments"
                    className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white"
                >
                    Record payment
                </Link>
            </div>
            <div className="mb-6 rounded-2xl border border-slate-200 bg-white p-5">
                <h2 className="font-semibold">Parent contact</h2>
                <p className="mt-2 text-sm">
                    {student.parent_name} · {student.parent_relationship} ·{' '}
                    {student.parent_mobile}
                </p>
                <p className="text-sm text-slate-500">
                    Language: {student.parent_locale}. Used for SMS or WhatsApp
                    after payment.
                </p>
            </div>
            <div className="grid gap-4 md:grid-cols-2">
                {student.cards.map((card) => (
                    <div
                        key={card.id}
                        className="rounded-2xl border border-slate-200 bg-white p-5"
                    >
                        <div className="text-sm text-slate-500">
                            {card.class}
                        </div>
                        <div className="font-semibold">{card.serial}</div>
                        <div
                            className="mt-3"
                            dangerouslySetInnerHTML={{ __html: card.qr ?? '' }}
                        />
                        <p className="mt-2 text-xs break-all text-slate-500">
                            Scan token: {card.token}
                        </p>
                        <p className="mt-2 text-sm">Balance {card.balance}</p>
                    </div>
                ))}
            </div>
        </>
    );
}
