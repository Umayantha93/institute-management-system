import { Head, router } from '@inertiajs/react';

type Session = {
    id: number;
    name: string;
    institute: string;
    room: string | null;
    starts_at: string;
    ends_at: string;
    status: string;
};

export default function TeacherSchedule({
    today,
    institutes,
    sessions,
    selected,
}: {
    today: string;
    institutes: { name: string; city: string | null }[];
    sessions: Session[];
    selected:
        | (Session & {
              checked_in: number;
              total: number;
              roster: {
                  name: string;
                  initials: string;
                  time: string | null;
                  result: string;
              }[];
          })
        | null;
}) {
    return (
        <>
            <Head title="My schedule" />
            <div className="mb-6 flex items-start justify-between">
                <div>
                    <h1 className="text-2xl font-semibold">My schedule</h1>
                    <p className="text-sm text-slate-500">{today}</p>
                </div>
                <div className="text-sm text-slate-500">
                    {institutes.length} institutes
                </div>
            </div>
            <div className="grid gap-4 lg:grid-cols-2">
                <div className="rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 className="mb-4 font-semibold">Today's classes</h2>
                    <div className="space-y-3">
                        {sessions.map((session) => (
                            <button
                                key={session.id}
                                className={`flex w-full items-center justify-between rounded-xl px-3 py-3 text-left ${selected?.id === session.id ? 'bg-blue-50' : 'bg-slate-50'}`}
                                onClick={() =>
                                    router.get('/teacher/schedule', {
                                        session: session.id,
                                    })
                                }
                            >
                                <div>
                                    <div className="text-sm font-medium">
                                        {session.starts_at} · {session.name}
                                    </div>
                                    <div className="text-xs text-slate-500">
                                        {session.institute} · {session.room}
                                    </div>
                                </div>
                                <span className="text-xs capitalize">
                                    {session.status}
                                </span>
                            </button>
                        ))}
                    </div>
                </div>
                {selected && (
                    <div className="rounded-2xl border border-slate-200 bg-white p-5">
                        <div className="flex items-start justify-between">
                            <div>
                                <h2 className="font-semibold">
                                    {selected.name}
                                </h2>
                                <p className="text-sm text-slate-500">
                                    {selected.institute} · {selected.room}
                                </p>
                            </div>
                            <span className="text-xs text-slate-500">
                                Read only
                            </span>
                        </div>
                        <p className="mt-4 text-sm">
                            {selected.checked_in} / {selected.total} checked in
                        </p>
                        <div className="mt-4 space-y-2">
                            {selected.roster.map((row) => (
                                <div
                                    key={row.name}
                                    className="flex items-center justify-between text-sm"
                                >
                                    <span>{row.name}</span>
                                    <span className="text-slate-500">
                                        {row.time ?? '—'}
                                    </span>
                                    <span className="capitalize">
                                        {row.result}
                                    </span>
                                </div>
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </>
    );
}
