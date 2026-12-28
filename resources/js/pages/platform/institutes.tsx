import { Head } from '@inertiajs/react';

export default function Institutes({
    institutes,
}: {
    institutes: {
        name: string;
        city: string | null;
        status: string;
        students: number;
    }[];
}) {
    return (
        <>
            <Head title="Institutes" />
            <h1 className="mb-6 text-2xl font-semibold">Institutes</h1>
            <div className="space-y-3">
                {institutes.map((institute) => (
                    <div
                        key={institute.name}
                        className="rounded-2xl border border-slate-200 bg-white p-4"
                    >
                        <div className="font-medium">{institute.name}</div>
                        <div className="text-sm text-slate-500">
                            {institute.city} · {institute.status} ·{' '}
                            {institute.students} students
                        </div>
                    </div>
                ))}
            </div>
        </>
    );
}
