import { Head, router } from '@inertiajs/react';

type Invoice = {
    tenant_id: number;
    institute: string;
    paying_students: number;
    total: string;
    status: string;
};

export default function PlatformBilling({
    month,
    stats,
    invoices,
    selected,
}: {
    month: string;
    stats: { paying: number; fee: string; billed: string };
    invoices: Invoice[];
    selected: {
        institute: string;
        registered: number;
        unpaid: number;
        paying: number;
        total: string;
    } | null;
}) {
    return (
        <>
            <Head title="Platform billing" />
            <div className="mb-6 flex items-start justify-between">
                <div>
                    <h1 className="text-2xl font-semibold">Platform billing</h1>
                    <p className="text-sm text-slate-500">{month}</p>
                </div>
                <button
                    className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white"
                    onClick={() => router.post('/platform/billing/generate')}
                >
                    Generate invoices
                </button>
            </div>
            <div className="grid gap-4 md:grid-cols-3">
                <div className="rounded-2xl border border-slate-200 bg-white p-4">
                    <div className="text-sm text-slate-500">
                        Paying students
                    </div>
                    <div className="text-2xl font-semibold">{stats.paying}</div>
                </div>
                <div className="rounded-2xl border border-slate-200 bg-white p-4">
                    <div className="text-sm text-slate-500">Platform fee</div>
                    <div className="text-2xl font-semibold">{stats.fee}</div>
                    <div className="text-xs text-slate-500">
                        Per paying student
                    </div>
                </div>
                <div className="rounded-2xl border border-slate-200 bg-white p-4">
                    <div className="text-sm text-slate-500">Total billed</div>
                    <div className="text-2xl font-semibold">{stats.billed}</div>
                </div>
            </div>
            <div className="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <table className="w-full text-left text-sm">
                    <thead className="bg-slate-50 text-slate-500">
                        <tr>
                            <th className="px-4 py-3">Institute</th>
                            <th className="px-4 py-3">Paying students</th>
                            <th className="px-4 py-3">Invoice total</th>
                            <th className="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {invoices.map((invoice) => (
                            <tr
                                key={invoice.tenant_id}
                                className="cursor-pointer border-t border-slate-100"
                                onClick={() =>
                                    router.get('/platform/billing', {
                                        tenant: invoice.tenant_id,
                                    })
                                }
                            >
                                <td className="px-4 py-3">
                                    {invoice.institute}
                                </td>
                                <td className="px-4 py-3">
                                    {invoice.paying_students}
                                </td>
                                <td className="px-4 py-3">{invoice.total}</td>
                                <td className="px-4 py-3 capitalize">
                                    {invoice.status}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
            {selected && (
                <div className="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 className="font-semibold">
                        {selected.institute} · Invoice breakdown
                    </h2>
                    <div className="mt-4 grid gap-4 md:grid-cols-4">
                        <div>
                            <div className="text-2xl font-semibold">
                                {selected.registered}
                            </div>
                            <div className="text-sm text-slate-500">
                                Registered students
                            </div>
                        </div>
                        <div>
                            <div className="text-2xl font-semibold">
                                {selected.unpaid}
                            </div>
                            <div className="text-sm text-slate-500">
                                Unpaid students excluded
                            </div>
                        </div>
                        <div>
                            <div className="text-2xl font-semibold">
                                {selected.paying}
                            </div>
                            <div className="text-sm text-slate-500">
                                Paying students
                            </div>
                        </div>
                        <div className="rounded-xl bg-blue-50 p-3">
                            <div className="text-sm text-slate-500">
                                {selected.paying} × LKR 50
                            </div>
                            <div className="text-xl font-semibold">
                                {selected.total}
                            </div>
                        </div>
                    </div>
                    <p className="mt-4 text-sm text-slate-500">
                        Each paying student is counted once per institute per
                        month.
                    </p>
                </div>
            )}
        </>
    );
}
