import { Head } from '@inertiajs/react';

type ClassRow = {
    id: number;
    name: string;
    mode: string;
    room: string | null;
    teacher: string | null;
    fee: string;
    enrolments: number;
    capacity: number;
    schedule: string;
};

export default function Classes({ classes }: { classes: ClassRow[] }) {
    return (
        <>
            <Head title="Classes" />
            <h1 className="mb-6 text-2xl font-semibold">Classes</h1>
            <div className="grid gap-4 md:grid-cols-2">
                {classes.map((item) => (
                    <div
                        key={item.id}
                        className="rounded-2xl border border-slate-200 bg-white p-5"
                    >
                        <div className="font-semibold">{item.name}</div>
                        <div className="text-sm text-slate-500">
                            {item.mode} · {item.room} · {item.schedule}
                        </div>
                        <div className="mt-3 text-sm">
                            Teacher: {item.teacher}
                        </div>
                        <div className="text-sm">
                            {item.enrolments} / {item.capacity} students ·{' '}
                            {item.fee}
                        </div>
                    </div>
                ))}
            </div>
        </>
    );
}
