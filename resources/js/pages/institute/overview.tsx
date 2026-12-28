import { Head, Link } from '@inertiajs/react';

type Props = {
    today: string;
    stats: {
        students: number;
        classes: number;
        attendance: number;
        collected: string;
    };
    sessions: {
        id: number;
        name: string;
        room: string | null;
        starts_at: string;
        ends_at: string;
        status: string;
    }[];
    payments: {
        id: number;
        student: string;
        initials: string;
        class: string | null;
        method: string;
        paid_at: string;
        amount: string;
        status: string;
    }[];
};

export default function Overview({ today, stats, sessions, payments }: Props) {
    return (
        <>
            <Head title="Overview" />
            <div className="mb-6 flex items-start justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-semibold">Overview</h1>
                    <p className="text-sm text-slate-500">{today}</p>
                </div>
                <div className="flex gap-2">
                    <Link
                        href="/attendance"
                        className="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm"
                    >
                        Scan card
                    </Link>
                    <Link
                        href="/students/create"
                        className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white"
                    >
                        Add student
                    </Link>
                </div>
            </div>
            <div className="grid gap-4 md:grid-cols-4">
                {[
                    ['Total students', stats.students],
                    ['Active classes', stats.classes],
                    ['Attendance today', `${stats.attendance}%`],
                    ['Fees collected', stats.collected],
                ].map(([label, value]) => (
                    <div
                        key={label}
                        className="rounded-2xl border border-slate-200 bg-white p-4"
                    >
                        <div className="text-sm text-slate-500">{label}</div>
                        <div className="mt-2 text-2xl font-semibold">
                            {value}
                        </div>
                    </div>
                ))}
            </div>
            <div className="mt-6 grid gap-4 lg:grid-cols-[1.4fr_0.8fr]">
                <div className="rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 className="font-semibold">Today's classes</h2>
                    <div className="mt-4 space-y-3">
                        {sessions.map((session) => (
                            <div
                                key={session.id}
                                className="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-3"
                            >
                                <div>
                                    <div className="font-medium">
                                        {session.name}
                                    </div>
                                    <div className="text-xs text-slate-500">
                                        {session.starts_at} – {session.ends_at}{' '}
                                        · {session.room}
                                    </div>
                                </div>
                                <span className="rounded-full bg-white px-2 py-1 text-xs text-slate-600 capitalize">
                                    {session.status}
                                </span>
                            </div>
                        ))}
                    </div>
                </div>
                <div className="rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 className="font-semibold">Recent payments</h2>
                    <div className="mt-4 space-y-3">
                        {payments.map((payment) => (
                            <div
                                key={payment.id}
                                className="flex items-center justify-between gap-3"
                            >
                                <div>
                                    <div className="text-sm font-medium">
                                        {payment.student}
                                    </div>
                                    <div className="text-xs text-slate-500">
                                        {payment.class}
                                    </div>
                                </div>
                                <div className="text-right">
                                    <div className="text-sm font-medium">
                                        {payment.amount}
                                    </div>
                                    <div className="text-xs text-emerald-600 capitalize">
                                        {payment.status}
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </>
    );
}
