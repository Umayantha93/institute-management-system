import { Head } from '@inertiajs/react';

export default function InstituteSettings({
    tenant,
    arrears,
    students,
    collected,
}: {
    tenant: {
        name: string;
        city: string | null;
        timezone: string;
        platform_fee: string;
    };
    arrears: number;
    students: number;
    collected: string;
}) {
    return (
        <>
            <Head title="Settings" />
            <h1 className="mb-6 text-2xl font-semibold">Settings</h1>
            <div className="rounded-2xl border border-slate-200 bg-white p-5">
                <div className="font-medium">{tenant.name}</div>
                <p className="text-sm text-slate-500">
                    {tenant.city} · {tenant.timezone} · Platform fee{' '}
                    {tenant.platform_fee}
                </p>
                <p className="mt-4 text-sm">Students {students}</p>
                <p className="text-sm">Open charges {arrears}</p>
                <p className="text-sm">Collected {collected}</p>
            </div>
        </>
    );
}
