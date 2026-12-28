import { Head } from '@inertiajs/react';

export default function Reports({
    month,
    rows,
}: {
    month: string;
    rows: {
        class: string;
        teacher: string | null;
        paid: string;
        teacher_share: string;
        institute_share: string;
    }[];
}) {
    return (
        <>
            <Head title="Reports" />
            <h1 className="text-2xl font-semibold">Earnings</h1>
            <p className="mb-6 text-sm text-slate-500">{month}</p>
            <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <table className="w-full text-left text-sm">
                    <thead className="bg-slate-50 text-slate-500">
                        <tr>
                            <th className="px-4 py-3">Class</th>
                            <th className="px-4 py-3">Teacher</th>
                            <th className="px-4 py-3">Paid</th>
                            <th className="px-4 py-3">Teacher share</th>
                            <th className="px-4 py-3">Institute</th>
                        </tr>
                    </thead>
                    <tbody>
                        {rows.map((row) => (
                            <tr
                                key={row.class}
                                className="border-t border-slate-100"
                            >
                                <td className="px-4 py-3">{row.class}</td>
                                <td className="px-4 py-3">{row.teacher}</td>
                                <td className="px-4 py-3">{row.paid}</td>
                                <td className="px-4 py-3">
                                    {row.teacher_share}
                                </td>
                                <td className="px-4 py-3">
                                    {row.institute_share}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </>
    );
}
