import { Head } from '@inertiajs/react';

export default function Payouts({
    rows,
}: {
    rows: { teacher: string; earned: string; classes: string[] }[];
}) {
    return (
        <>
            <Head title="Teacher payouts" />
            <h1 className="mb-6 text-2xl font-semibold">Teacher payouts</h1>
            <div className="space-y-3">
                {rows.map((row) => (
                    <div
                        key={row.teacher}
                        className="rounded-2xl border border-slate-200 bg-white p-5"
                    >
                        <div className="font-semibold">{row.teacher}</div>
                        <div className="text-sm text-slate-500">
                            {row.classes.join(', ')}
                        </div>
                        <div className="mt-2 text-lg">{row.earned}</div>
                    </div>
                ))}
            </div>
        </>
    );
}
