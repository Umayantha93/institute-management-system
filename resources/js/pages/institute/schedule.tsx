import { Head } from '@inertiajs/react';

export default function Schedule({
    today,
    sessions,
}: {
    today: string;
    sessions: {
        id: number;
        name: string;
        room: string | null;
        teacher: string | null;
        starts_at: string;
        ends_at: string;
        status: string;
    }[];
}) {
    return (
        <>
            <Head title="Schedule" />
            <h1 className="text-2xl font-semibold">Schedule</h1>
            <p className="mb-6 text-sm text-slate-500">{today}</p>
            <div className="space-y-3">
                {sessions.map((session) => (
                    <div
                        key={session.id}
                        className="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-4"
                    >
                        <div>
                            <div className="font-medium">{session.name}</div>
                            <div className="text-sm text-slate-500">
                                {session.starts_at} – {session.ends_at} ·{' '}
                                {session.room} · {session.teacher}
                            </div>
                        </div>
                        <span className="text-sm text-slate-600 capitalize">
                            {session.status}
                        </span>
                    </div>
                ))}
            </div>
        </>
    );
}
