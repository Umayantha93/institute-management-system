import { Head, router, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';

type Session = {
    id: number;
    name: string;
    room: string | null;
    teacher: string | null;
    starts_at: string;
    ends_at: string;
    status: string;
};

type Props = {
    today: string;
    sessions: Session[];
    session: Session | null;
    counts: { present: number; late: number; unmarked: number; total: number };
    recent: { name: string; initials: string; time: string; result: string }[];
    roster: {
        name: string;
        admission_no: string;
        result: string;
        time: string | null;
        token: string | null;
    }[];
    flashScan?: {
        ok: boolean;
        title: string;
        detail: string;
        time?: string;
    } | null;
};

export default function Attendance({
    today,
    sessions,
    session,
    counts,
    recent,
    roster,
    flashScan,
}: Props) {
    const form = useForm({
        session_id: session?.id ?? 0,
        token: '',
    });

    function scan(event: FormEvent) {
        event.preventDefault();
        form.post('/attendance/scan', { preserveScroll: true });
    }

    const marked = counts.present + counts.late;
    const pct = counts.total ? Math.round((marked / counts.total) * 100) : 0;

    return (
        <>
            <Head title="Attendance" />
            <div className="mb-6 flex items-start justify-between">
                <div>
                    <h1 className="text-2xl font-semibold">Attendance</h1>
                    <p className="text-sm text-slate-500">{today}</p>
                </div>
                {session && (
                    <button
                        className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white"
                        onClick={() =>
                            router.post('/attendance/close', {
                                session_id: session.id,
                            })
                        }
                    >
                        Close session
                    </button>
                )}
            </div>
            {session && (
                <div className="mb-4 flex flex-wrap items-center gap-4 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm">
                    <select
                        className="rounded-lg border border-slate-200 px-2 py-1"
                        value={session.id}
                        onChange={(event) =>
                            router.get('/attendance', {
                                session: event.target.value,
                            })
                        }
                    >
                        {sessions.map((item) => (
                            <option key={item.id} value={item.id}>
                                {item.name}
                            </option>
                        ))}
                    </select>
                    <span>{session.room}</span>
                    <span>
                        {session.starts_at} – {session.ends_at}
                    </span>
                    <span>{session.teacher}</span>
                    <span className="text-emerald-600 capitalize">
                        {session.status}
                    </span>
                </div>
            )}
            <div className="grid gap-4 lg:grid-cols-2">
                <div className="rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 className="font-semibold">Scan class card</h2>
                    <p className="mb-4 text-sm text-slate-500">
                        Paste a card token from the student profile, or use a
                        USB scanner.
                    </p>
                    <form onSubmit={scan} className="flex gap-2">
                        <input
                            className="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm"
                            placeholder="Card token"
                            value={form.data.token}
                            onChange={(event) =>
                                form.setData('token', event.target.value)
                            }
                        />
                        <button className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white">
                            Scan
                        </button>
                    </form>
                    {flashScan && (
                        <div
                            className={`mt-4 rounded-xl px-4 py-3 ${flashScan.ok ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800'}`}
                        >
                            <div className="font-semibold">
                                {flashScan.title}
                            </div>
                            <div className="text-sm">{flashScan.detail}</div>
                        </div>
                    )}
                    <div className="mt-4 space-y-2">
                        {roster.slice(0, 5).map((row) => (
                            <button
                                key={row.admission_no}
                                type="button"
                                className="block w-full rounded-lg bg-slate-50 px-3 py-2 text-left text-xs text-slate-600"
                                onClick={() =>
                                    row.token &&
                                    form.setData('token', row.token)
                                }
                            >
                                Use token for {row.name}
                            </button>
                        ))}
                    </div>
                </div>
                <div className="rounded-2xl border border-slate-200 bg-white p-5">
                    <div className="mb-2 flex items-center justify-between">
                        <h2 className="font-semibold">Session attendance</h2>
                        <span className="text-sm text-slate-500">
                            {marked} / {counts.total}
                        </span>
                    </div>
                    <div className="mb-3 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div
                            className="h-full bg-blue-600"
                            style={{ width: `${pct}%` }}
                        />
                    </div>
                    <div className="mb-4 flex gap-4 text-xs text-slate-500">
                        <span>{counts.present} Present</span>
                        <span>{counts.late} Late</span>
                        <span>{counts.unmarked} Unmarked</span>
                    </div>
                    <h3 className="mb-2 text-sm font-medium">Recent scans</h3>
                    <div className="space-y-2">
                        {recent.map((row) => (
                            <div
                                key={row.name + row.time}
                                className="flex items-center justify-between text-sm"
                            >
                                <span>{row.name}</span>
                                <span className="text-slate-500">
                                    {row.time}
                                </span>
                                <span className="capitalize">{row.result}</span>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </>
    );
}
