import { Head } from '@inertiajs/react';

export default function TeacherEarnings({
    rows,
}: {
    rows: { class: string; earned: string }[];
}) {
    return (
        <>
            <Head title="My earnings" />
            <h1 className="mb-6 text-2xl font-semibold">My earnings</h1>
            <div className="space-y-3">
                {rows.map((row) => (
                    <div
                        key={row.class}
                        className="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4"
                    >
                        <span>{row.class}</span>
                        <span className="font-medium">{row.earned}</span>
                    </div>
                ))}
            </div>
        </>
    );
}
